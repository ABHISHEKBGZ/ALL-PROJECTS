# Backend/GUI.py
import platform
import subprocess
import os
import sys
import threading
import time
from PyQt5.QtWidgets import QApplication, QWidget, QLabel, QPushButton, QVBoxLayout, QTextEdit
from PyQt5.QtGui import QFont
from PyQt5.QtCore import Qt

# --- Backend modules ---
from Backend.Chatbot import ChatBot
from Backend.Automation import Automation
from Backend.RealtimeSearchEngine import RealtimeSearchEngine
from Backend.SpeechToText import SpeechRecognition
from Backend.TextToSpeech import TextToSpeech
from Backend.utility import (
    ShowTextToScreen,
    TempDirectoryPath,
    SetAssistantStatus,
    SetMicrophoneStatus,
    GetAssistantStatus,
    GetMicrophoneStatus,
    AnswerModifier,
    QueryModifier
)

# --- Global Variables ---
AssistantName = "Jarvis"
UserName = "Abhishek"


# async def generate_image(self, prompt):
#     """Generate image placeholder and open in default image viewer."""
#     # Simulate generation
#     time.sleep(1)
#     # Save dummy image (replace with actual image generation code)
#     images_dir = os.path.join("Data", "Images")
#     os.makedirs(images_dir, exist_ok=True)
#     filename = os.path.join(images_dir, f"{prompt.replace(' ','_')}_1.jpg")
    
#     # Create a blank file if not exists (for testing)
#     if not os.path.exists(filename):
#         from PIL import Image
#         img = Image.new("RGB", (512, 512), color=(73, 109, 137))
#         img.save(filename)

#     # Open in system default viewer
#     try:
#         if platform.system() == "Darwin":       # macOS
#             subprocess.run(["open", filename])
#         elif platform.system() == "Windows":    # Windows
#             os.startfile(filename)
#         else:                                   # Linux
#             subprocess.run(["xdg-open", filename])
#     except Exception as e:
#         return f"[Error opening image] {e}"

#     return f"Generated and opened image: {filename}"

# ------------------- Thread Helper -------------------
def run_in_thread(fn, *args, daemon=True, callback=None):
    """Run any function in a daemon thread."""
    def worker():
        try:
            res = fn(*args)
            if callback:
                callback(res)
        except Exception as e:
            print(f"Background error: {e}")
    t = threading.Thread(target=worker, daemon=daemon)
    t.start()
    return t

# ------------------- Background Example -------------------
def FirstThread():
    """Background task for logging or monitoring"""
    while True:
        print("🔍 Background thread running...")
        time.sleep(5)

# ------------------- GUI Class -------------------
class AssistantGUI(QWidget):
    def __init__(self):
        super().__init__()
        self.setWindowTitle(f"{AssistantName} AI Assistant")
        self.setGeometry(300, 200, 600, 400)
        self.initUI()

    def initUI(self):
        self.layout = QVBoxLayout()

        # Display label
        self.label = QLabel(f"Hello {UserName}! I am {AssistantName} 🤖", self)
        self.label.setFont(QFont("Arial", 14))
        self.label.setAlignment(Qt.AlignCenter)
        self.layout.addWidget(self.label)

        # Chat display
        self.chat_display = QTextEdit(self)
        self.chat_display.setReadOnly(True)
        self.chat_display.setFont(QFont("Arial", 12))
        self.layout.addWidget(self.chat_display)

        # User input
        self.user_input = QTextEdit(self)
        self.user_input.setFixedHeight(50)
        self.user_input.setFont(QFont("Arial", 12))
        self.layout.addWidget(self.user_input)

        # Send button
        self.send_btn = QPushButton("Send", self)
        self.send_btn.clicked.connect(self.handle_query)
        self.layout.addWidget(self.send_btn)

        self.setLayout(self.layout)

    def handle_query(self):
        query = self.user_input.toPlainText().strip()
        if not query:
            return
        self.chat_display.append(f"{UserName}: {query}")
        self.user_input.clear()
        SetAssistantStatus("Thinking...")
        # Run the assistant in a background thread
        run_in_thread(self.process_query, query)

    def process_query(self, query):
        """Main processing of queries: chatbot, realtime, or automation"""
        try:
            if query.lower().startswith("realtime"):
                answer = RealtimeSearchEngine(QueryModifier(query))
            elif query.lower().startswith(("open", "close", "play", "system", "content")):
                import asyncio
                asyncio.run(Automation([query]))
                answer = f"Executed command: {query}"
            else:
                answer = ChatBot(QueryModifier(query))

            answer = AnswerModifier(answer)
            self.chat_display.append(f"{AssistantName}: {answer}")
            TextToSpeech(answer)
            SetAssistantStatus("Available...")
        except Exception as e:
            self.chat_display.append(f"[Error] {e}")
            SetAssistantStatus("Error...")

# ------------------- GUI Thread -------------------
def SecondThread():
    app = QApplication(sys.argv)
    gui = AssistantGUI()
    gui.show()
    sys.exit(app.exec_())

# ------------------- Entry Point -------------------
if __name__ == "__main__":
    run_in_thread(FirstThread)
    SecondThread()
