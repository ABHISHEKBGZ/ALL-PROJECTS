# Frontend/AssistantGUI.py
import sys
import os
import threading
import time
import requests
from PyQt5.QtWidgets import (
    QApplication, QMainWindow, QWidget, QVBoxLayout, QHBoxLayout, QLabel,
    QTextEdit, QLineEdit, QPushButton, QListWidget, QMessageBox
)
from PyQt5.QtGui import QPixmap, QFont
from PyQt5.QtCore import Qt, QTimer, pyqtSignal, QObject

# ------------------- Config -------------------
AssistantName = "Jarvis"
UserName = "Abhishek"

GroqAPIKey = os.getenv("GroqAPIKey", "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")
CohereAPIKey = os.getenv("CohereAPIKey", "glYlIbUj8PzfBYI4ZZJxEptc9s4vuDwDgI2vfcyu")

# ------------------- Backend Placeholder -------------------
def RealtimeSearchEngine(query: str):
    return f"(Realtime Search Placeholder) Results for: {query}"

def Automation(tasks):
    time.sleep(1)
    return f"Executed: {', '.join(tasks)}"

def GenerateImages(prompt: str):
    time.sleep(1)
    return f"Generated image for: {prompt}"

def SpeechRecognition():
    return "Hello world"

def TextToSpeech(text: str):
    print("🔊 Speaking:", text)

# ------------------- ChatBot with Groq & Cohere -------------------
def ChatBot(query: str) -> str:
    try:
        # Try Groq
        url = "https://api.groq.com/openai/v1/chat/completions"
        headers = {"Authorization": f"Bearer {GroqAPIKey}", "Content-Type": "application/json"}
        payload = {
            "model": "llama-3.1-8b-instant",
            "messages": [
                {"role": "system", "content": f"You are {AssistantName}, an AI assistant."},
                {"role": "user", "content": query}
            ]
        }
        r = requests.post(url, headers=headers, json=payload, timeout=15)
        if r.status_code == 200:
            return r.json()["choices"][0]["message"]["content"].strip()
        else:
            print("Groq Error:", r.text)
    except Exception as e:
        print("Groq exception:", e)

    try:
        # Fallback → Cohere
        url = "https://api.cohere.ai/v1/chat"
        headers = {"Authorization": f"Bearer {CohereAPIKey}", "Content-Type": "application/json"}
        payload = {"model": "command-r-plus", "message": query}
        r = requests.post(url, headers=headers, json=payload, timeout=15)
        if r.status_code == 200:
            return r.json()["text"].strip()
        else:
            print("Cohere Error:", r.text)
    except Exception as e:
        print("Cohere exception:", e)

    return "(Error) Unable to fetch response."

# ------------------- Thread → Signal bridge -------------------
class WorkerSignals(QObject):
    result = pyqtSignal(str, str)  # who, message

signals = WorkerSignals()

def run_in_thread(fn, who, *args):
    def task():
        try:
            res = fn(*args)
            signals.result.emit(who, res if res else "(No response)")
        except Exception as e:
            signals.result.emit("assistant", f"[Error] {e}")
    threading.Thread(target=task, daemon=True).start()

# ------------------- GUI -------------------
class AssistantGUI(QMainWindow):
    def __init__(self):
        super().__init__()
        self.setWindowTitle("AI Assistant")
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

# ------------------- Entry -------------------
if __name__ == "__main__":
    app = QApplication(sys.argv)
    gui = AssistantGUI()
    gui.show()
    sys.exit(app.exec_())
