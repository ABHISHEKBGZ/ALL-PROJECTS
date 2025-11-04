# Frontend/AssistantGUI.py
import sys, os, threading, time
from PyQt5.QtWidgets import (
    QApplication, QMainWindow, QWidget, QVBoxLayout, QHBoxLayout, QLabel,
    QTextEdit, QLineEdit, QPushButton, QListWidget, QMessageBox
)
from PyQt5.QtGui import QFont
from PyQt5.QtCore import Qt, QTimer, pyqtSignal, QThread
from Backend.SpeechToText import SpeechRecognition
from Backend.RealtimeSearchEngine import RealtimeSearchEngine
from Backend.Chatbot import ChatBot
from Backend.Automation import Automation
from Backend.ImageGeneration import GenerateImages
# from Backend.SpeechToText import TextToSpeech
from Backend.TextToSpeech import TextToSpeech
from Backend.SpeechToText import SpeechRecognition
from PyQt5.QtGui import QPixmap
AssistantName = "Jarvis"
UserName = "Abhishek"

# ---------------- Thread → Signal bridge ----------------
class WorkerSignals(QThread):
    result = pyqtSignal(str, str)  # who, message

def run_in_thread(fn, who, *args):
    def task():
        try:
            res = fn(*args)
            signals.result.emit(who, res if res else "(No response)")
        except Exception as e:
            signals.result.emit("assistant", f"[Error] {e}")
    threading.Thread(target=task, daemon=True).start()

signals = WorkerSignals()

# ---------------- Speech Thread ----------------
class SpeechThread(QThread):
    textCaptured = pyqtSignal(str)
    running = True

    def run(self):
        while self.running:
            try:
                text = SpeechRecognition()
                if text:
                    self.textCaptured.emit(text)
            except Exception as e:
                print("[SpeechThread Error]", e)

    def stop(self):
        self.running = False

# ---------------- GUI ----------------
class AssistantGUI(QMainWindow):
    def __init__(self):
        super().__init__()
        self.setWindowTitle("AI Assistant")
        self.setMinimumSize(900, 640)
        self.last_assistant_reply = ""

        self.init_ui()
        signals.result.connect(self.display_result)

        # Speech thread
        self.speechThread = SpeechThread()
        self.speechThread.textCaptured.connect(self.on_voice_input)
        self.speech_active = False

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

        # Mic toggle button
        self.mic_btn = QPushButton("🎤 Start Mic")
        self.mic_btn.setCheckable(True)
        self.mic_btn.clicked.connect(self.toggle_mic)
        left.addWidget(self.mic_btn)

        # Buttons
        btns = QHBoxLayout()
        self.btn_realtime = QPushButton("Realtime Search")
        self.btn_realtime.clicked.connect(self.on_realtime)
        self.btn_image = QPushButton("Generate Image")
        self.btn_image.clicked.connect(self.on_generate_image)
        self.btn_auto = QPushButton("Run Automation")
        self.btn_auto.clicked.connect(self.on_run_automation)
        btns.addWidget(self.btn_realtime)
        btns.addWidget(self.btn_image)
        btns.addWidget(self.btn_auto)
        left.addLayout(btns)

        # Right panel → chat display
        right = QVBoxLayout()
        root_layout.addLayout(right, 5)
        self.chat_display = QTextEdit()
        self.chat_display.setReadOnly(True)
        self.chat_display.setStyleSheet("background:#111; color:#eee; padding:10px;")
        right.addWidget(self.chat_display)

    # ---------------- Chat Functions ----------------
    def append_chat(self, who, text):
        ts = time.strftime("%H:%M:%S")
        if who == "user":
            self.history_list.addItem(f"[You | {ts}] {text}")
            self.chat_display.append(f"<p style='color:#7CFC00'><b>You:</b> {text}</p>")
        elif who == "voice":
            self.history_list.addItem(f"[🎙️ You | {ts}] {text}")
            self.chat_display.append(f"<p style='color:#ADFF2F'><b>🎙️ You:</b> {text}</p>")
        else:
            self.history_list.addItem(f"[{AssistantName} | {ts}] {text}")
            self.chat_display.append(f"<p style='color:#00BFFF'><b>{AssistantName}:</b> {text}</p>")
        self.chat_display.moveCursor(self.chat_display.textCursor().End)
        if who in ["assistant"]:
            self.last_assistant_reply = text

    def display_result(self, who, text):
        self.append_chat(who, text)
        if who == "assistant":
            TextToSpeech(text)

    # ---------------- Input Handling ----------------
    def on_send(self):
        text = self.input_line.text().strip()
        if not text:
            return
        self.input_line.clear()
        self.append_chat("user", text)
        run_in_thread(ChatBot, "assistant", text)

    def on_realtime(self):
        text = self.input_line.text().strip()
        if not text:
            return
        self.input_line.clear()
        self.append_chat("user", f"[Realtime] {text}")
        run_in_thread(RealtimeSearchEngine, "assistant", text)

    def on_generate_image(self):
        text = self.input_line.text().strip()
        if not text:
            QMessageBox.warning(self, "Error", "Enter a prompt first!")
            return
        self.append_chat("user", f"[Image] {text}")
        run_in_thread(GenerateImages, "assistant", text)

    def on_run_automation(self):
        text = self.input_line.text().strip()
        if not text:
            QMessageBox.warning(self, "Error", "Enter tasks (comma separated)")
            return
        tasks = [t.strip() for t in text.split(",")]
        self.append_chat("user", f"[Automation] {tasks}")
        run_in_thread(Automation, "assistant", tasks)

    # ---------------- Voice Input ----------------
    def toggle_mic(self):
        if self.mic_btn.isChecked():
            self.mic_btn.setText("🎤 Stop Mic")
            if not self.speech_active:
                self.speechThread.start()
                self.speech_active = True
        else:
            self.mic_btn.setText("🎤 Start Mic")
            self.speechThread.stop()
            self.speech_active = False

    def on_voice_input(self, text):
        self.append_chat("voice", text)
        run_in_thread(ChatBot, "assistant", text)
        #----------------- Image Generation ----------------
    def on_generate_image(self):
        text = self.input_line.text().strip()
        if not text:
         QMessageBox.warning(self, "Error", "Enter a prompt first!")
         return

        self.append_chat("user", f"[Image] {text}")
        self.input_line.clear()

    # Run image generation in a background thread
    def generate_and_show_image(self, prompt):
        # Generate images
        res = GenerateImages(prompt)
        signals.result.emit("assistant", res)
    
        # Display first image if exists
        img_path = os.path.join("Data", "Images", f"{prompt.replace(' ','_')}_1.jpg")
        if os.path.exists(img_path):
            pix = QPixmap(img_path)
            pix_scaled = pix.scaled(self.image_label.size(), Qt.KeepAspectRatio)
            self.image_label.setPixmap(pix_scaled)
        else:
            print(f"[Warning] Unable to open {img_path}")

# ---------------- Entry ----------------
if __name__ == "__main__":
    app = QApplication(sys.argv)
    gui = AssistantGUI()
    gui.show()
    sys.exit(app.exec_())
