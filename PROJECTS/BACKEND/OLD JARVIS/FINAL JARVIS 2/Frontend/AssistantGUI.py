
import platform
import subprocess
import sys
import os
import threading
import time
import asyncio
from PyQt5.QtWidgets import (
    QApplication, QMainWindow, QWidget, QVBoxLayout, QHBoxLayout, QLabel,
    QTextEdit, QLineEdit, QPushButton, QListWidget, QMessageBox
)
from PyQt5.QtGui import QFont
from PyQt5.QtCore import Qt, pyqtSignal, QObject

# ------------------- Backend modules -------------------
from Backend.Chatbot import ChatBot
from Backend.Automation import Automation
from Backend.RealtimeSearchEngine import RealtimeSearchEngine
from Backend.SpeechToText import SpeechRecognition
from Backend.TextToSpeech import TextToSpeech
from Backend.utility import QueryModifier, AnswerModifier, SetAssistantStatus

# ------------------- Config -------------------
AssistantName = "Jarvis"
UserName = "Abhishek"


# ------------------- Thread → Signal bridge -------------------
class WorkerSignals(QObject):
    result = pyqtSignal(str, str)  # who, message

signals = WorkerSignals()

# ------------------- Async-safe Thread Runner -------------------
def run_async_in_thread(fn, who, *args):
    def task():
        try:
            if asyncio.iscoroutinefunction(fn):
                res = asyncio.run(fn(*args))
            else:
                res = fn(*args)
            signals.result.emit(who, res if res else "(No response)")
        except Exception as e:
            signals.result.emit("assistant", f"[Error] {e}")
    threading.Thread(target=task, daemon=True).start()

# ------------------- GUI -------------------
class AssistantGUI(QMainWindow):
    def __init__(self):
        super().__init__()
        self.setWindowTitle(f"{AssistantName} AI Assistant")
        self.setMinimumSize(900, 640)
        self.last_assistant_reply = ""
        self.init_ui()
        signals.result.connect(self.display_result)

    def init_ui(self):
        central = QWidget()
        self.setCentralWidget(central)
        root_layout = QHBoxLayout(central)

        # Left panel
        left = QVBoxLayout()
        root_layout.addLayout(left, 2)

        title = QLabel(f"🤖 {AssistantName}")
        title.setFont(QFont("Arial", 18, QFont.Bold))
        left.addWidget(title)

        self.history_list = QListWidget()
        left.addWidget(self.history_list, 6)

        # Input row
        input_row = QHBoxLayout()
        self.input_line = QLineEdit()
        self.input_line.setPlaceholderText("Type a command or question...")
        self.send_btn = QPushButton("Send")
        self.send_btn.clicked.connect(self.on_send)
        input_row.addWidget(self.input_line, 4)
        input_row.addWidget(self.send_btn, 1)
        left.addLayout(input_row)

        # Buttons
        btns = QHBoxLayout()
        self.btn_realtime = QPushButton("Realtime Search")
        self.btn_realtime.clicked.connect(self.on_realtime)
        self.btn_image = QPushButton("Generate Image")
        self.btn_image.clicked.connect(self.on_generate_image)
        self.btn_auto = QPushButton("Run Automation")
        self.btn_auto.clicked.connect(self.on_run_automation)
        self.btn_voice = QPushButton("Voice Input")
        self.btn_voice.clicked.connect(self.on_voice_input)
        self.btn_help = QPushButton("Help")
        self.btn_help.clicked.connect(self.on_help)
        btns.addWidget(self.btn_realtime)
        btns.addWidget(self.btn_image)
        btns.addWidget(self.btn_auto)
        btns.addWidget(self.btn_voice)
        btns.addWidget(self.btn_help)
        left.addLayout(btns)

        # Right panel → chat display
        right = QVBoxLayout()
        root_layout.addLayout(right, 5)

        self.chat_display = QTextEdit()
        self.chat_display.setReadOnly(True)
        self.chat_display.setStyleSheet("background:#111; color:#eee; padding:10px;")
        right.addWidget(self.chat_display)

    # ----------- Chat Functions -----------
    def append_chat(self, who, text):
        ts = time.strftime("%H:%M:%S")
        if who == "user":
            self.history_list.addItem(f"[You | {ts}] {text}")
            self.chat_display.append(f"<p style='color:#7CFC00'><b>You:</b> {text}</p>")
        else:
            self.history_list.addItem(f"[{AssistantName} | {ts}] {text}")
            self.chat_display.append(f"<p style='color:#00BFFF'><b>{AssistantName}:</b> {text}</p>")
        self.chat_display.moveCursor(self.chat_display.textCursor().End)
        if who == "assistant":
            self.last_assistant_reply = text

    def display_result(self, who, text):
        self.append_chat(who, text)
        if who == "assistant":
            TextToSpeech(text)

    # ----------- Button Handlers -----------
    def on_send(self):
        text = self.input_line.text().strip()
        if not text:
            return
        self.input_line.clear()
        self.append_chat("user", text)
        SetAssistantStatus("Thinking...")
        run_async_in_thread(self.process_query, "assistant", text)

    def on_realtime(self):
        text = self.input_line.text().strip()
        if not text:
            return
        self.input_line.clear()
        self.append_chat("user", f"[Realtime] {text}")
        run_async_in_thread(RealtimeSearchEngine, "assistant", text)

    def on_generate_image(self):
        text = self.input_line.text().strip()
        if not text:
            QMessageBox.warning(self, "Error", "Enter a prompt first!")
            return
        self.append_chat("user", f"[Image] {text}")
        run_async_in_thread(self.generate_image, "assistant", text)

    def on_run_automation(self):
        text = self.input_line.text().strip()
        if not text:
            QMessageBox.warning(self, "Error", "Enter tasks (comma separated)")
            return
        tasks = [t.strip() for t in text.split(",") if t.strip()]
        if not tasks:
            QMessageBox.warning(self, "Error", "Enter valid tasks (comma separated)")
            return
        self.append_chat("user", f"[Automation] {tasks}")
        run_async_in_thread(Automation, "assistant", tasks)

    def on_voice_input(self):
        self.append_chat("user", "[Voice] Listening...")
        run_async_in_thread(SpeechRecognition, "user")  # recognized text will appear in chat
        # Once speech is captured, you can pass it to ChatBot via run_async_in_thread(ChatBot,...)

    def on_help(self):
        help_text = (
            "Available Commands and Syntax:\n\n"
            "1. Audio Controls:\n"
            "   - volume up\n"
            "   - volume down\n"
            "   - mute\n"
            "   - unmute\n"
            "   - set volume to X% (e.g., set volume to 50%)\n\n"
            "2. Media Controls:\n"
            "   - play music\n"
            "   - pause music\n"
            "   - next track\n"
            "   - previous track\n\n"
            "3. System Controls:\n"
            "   - shutdown\n"
            "   - restart\n"
            "   - lock screen\n"
            "   - sleep\n"
            "   - log out\n\n"
            "4. File Operations:\n"
            "   - show desktop\n"
            "   - show documents\n"
            "   - show downloads\n\n"
            "5. Network Controls:\n"
            "   - wifi on\n"
            "   - wifi off\n"
            "   - bluetooth on\n"
            "   - bluetooth off\n"
            "   - show ip address\n"
            "   - show network info\n\n"
            "6. Information:\n"
            "   - system info\n"
            "   - battery status\n"
            "   - storage info\n"
            "   - memory info\n"
            "   - show processes\n\n"
            "7. Web Commands:\n"
            "   - search google [query]\n"
            "   - search youtube [query]\n"
            "   - open gmail\n"
            "   - open youtube\n\n"
            "8. Workflow Commands:\n"
            "   - start work\n"
            "   - start presentation\n"
            "   - start coding\n"
            "   - start design\n\n"
            "9. Application Commands:\n"
            "   - open [app name]\n"
            "   - close [app name]\n\n"
            "10. Analysis:\n"
            "    - analyze conversation\n\n"
            "11. Fun Commands:\n"
            "    - tell joke\n"
            "    - tell fact\n"
            "    - motivational quote\n"
            "    - weather forecast\n\n"
            "12. Alarms:\n"
            "    - set alarm [time]\n\n"
            "13. Automation:\n"
            "    - Run multiple commands separated by commas, e.g.,\n"
            "      open Safari, search google AI assistant, play Despacito\n\n"
            "Type your command and press Send or use the buttons for quick actions."
        )
        self.append_chat("assistant", help_text)

    # ----------- Query Processing -----------
    async def process_query(self, query):
        query_mod = QueryModifier(query)
        lowered = query.lower()
        if lowered.startswith("realtime"):
            return RealtimeSearchEngine(query_mod)
        elif lowered.startswith(("open", "close", "play", "system", "content")):
            res = await Automation([query])
            return f"Executed command: {query}"
        else:
            res = ChatBot(query_mod)
            return AnswerModifier(res)

    async def generate_image(self, prompt):
        """Generate image placeholder and open in default image viewer."""
        # Simulate generation
        time.sleep(1)
        # Save dummy image (replace with actual image generation code)
        images_dir = os.path.join("Data", "Images")
        os.makedirs(images_dir, exist_ok=True)
        filename = os.path.join(images_dir, f"{prompt.replace(' ','_')}_1.jpg")

        # Create a blank file if not exists (for testing)
        if not os.path.exists(filename):
            from PIL import Image
            img = Image.new("RGB", (512, 512), color=(73, 109, 137))
            img.save(filename)

        # Open in system default viewer
        try:
            if platform.system() == "Darwin":       # macOS
                subprocess.run(["open", filename])
            elif platform.system() == "Windows":    # Windows
                os.startfile(filename)
            else:                                   # Linux
                subprocess.run(["xdg-open", filename])
        except Exception as e:
            return f"[Error opening image] {e}"

        return f"Generated and opened image: {filename}"


# ------------------- Entry -------------------
if __name__ == "__main__":
    app = QApplication(sys.argv)
    gui = AssistantGUI()
    gui.show()
    sys.exit(app.exec_())