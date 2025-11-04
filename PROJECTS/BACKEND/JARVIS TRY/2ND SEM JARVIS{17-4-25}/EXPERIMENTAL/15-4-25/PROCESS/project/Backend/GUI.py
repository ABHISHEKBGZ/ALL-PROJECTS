from PyQt5.QtWidgets import QApplication, QMainWindow, QTextEdit, QWidget, QLineEdit, QVBoxLayout, QPushButton, QLabel
from PyQt5.QtGui import QFont, QPixmap, QColor, QTextCharFormat
from PyQt5.QtCore import Qt, QTimer
import sys
import os
import asyncio
from dotenv import dotenv_values
from Backend.Chatbot import ChatBot
from Backend.Automation import Automation
from Backend.Model import FirstLayerDMM
from Backend.SpeechToText import SpeechRecognition
from Backend.TextToSpeech import TextToSpeech

env_vars = dotenv_values(".env")
Assistantname = env_vars.get("Assistantname", "Jarvis")
Username = env_vars.get("Username", "User")
current_dir = os.getcwd()
TempDirPath = os.path.join(current_dir, "Frontend", "Files")
os.makedirs(TempDirPath, exist_ok=True)
os.makedirs("Data", exist_ok=True)

def SetAssistantStatus(status):
    try:
        with open(os.path.join(TempDirPath, "Status.data"), "w", encoding="utf-8") as file:
            file.write(status)
    except IOError as e:
        print(f"Error setting status: {e}")

def GetAssistantStatus():
    try:
        with open(os.path.join(TempDirPath, "Status.data"), "r", encoding="utf-8") as file:
            return file.read()
    except FileNotFoundError:
        return "Available..."

def ShowTextToScreen(text):
    try:
        with open(os.path.join(TempDirPath, "Responses.data"), "w", encoding="utf-8") as file:
            file.write(text)
    except IOError as e:
        print(f"Error writing to Responses.data: {e}")

def QueryModifier(query):
    new_query = query.lower().strip()
    query_words = new_query.split()
    question_words = ["how", "what", "who", "where", "when", "why", "which"]
    if any(word in new_query for word in question_words):
        if query_words and query_words[-1][-1] not in [".", "?", "!"]:
            new_query += "?"
    else:
        if query_words and query_words[-1][-1] not in [".", "?", "!"]:
            new_query += "."
    return new_query.capitalize()

class ChatSection(QWidget):
    def __init__(self):
        super().__init__()
        layout = QVBoxLayout()
        layout.setContentsMargins(10, 10, 10, 10)
        self.chat_text_edit = QTextEdit()
        self.chat_text_edit.setReadOnly(True)
        self.chat_text_edit.setStyleSheet("background: #1C2526; color: #00FFFF; border: none; font-size: 14px;")
        layout.addWidget(self.chat_text_edit)
        self.input_line = QLineEdit()
        self.input_line.setPlaceholderText("Type or speak your command...")
        self.input_line.setStyleSheet("background: #1C2526; color: #00FFFF; border: 1px solid #00FFFF; padding: 5px;")
        self.input_line.returnPressed.connect(self.process_text_input)
        layout.addWidget(self.input_line)
        self.mic_button = QPushButton("🎙️ Start Listening")
        self.mic_button.setStyleSheet("background: #00FFFF; color: black; padding: 5px;")
        self.mic_button.clicked.connect(self.toggle_mic)
        layout.addWidget(self.mic_button)
        self.image_label = QLabel()
        self.image_label.setAlignment(Qt.AlignCenter)
        layout.addWidget(self.image_label)
        self.status_label = QLabel("Available...")
        self.status_label.setStyleSheet("color: #00FFFF; font-size: 12px;")
        layout.addWidget(self.status_label)
        self.setLayout(layout)
        self.listening = False
        self.timer = QTimer(self)
        self.timer.timeout.connect(self.load_messages)
        self.timer.timeout.connect(self.update_status)
        self.timer.timeout.connect(self.load_image)
        self.timer.start(100)

    async def process_text_input(self):
        query = self.input_line.text().strip()
        if not query:
            return
        modified_query = QueryModifier(query)
        self.add_message(f"{Username}: {modified_query}", "#00FFFF")
        ShowTextToScreen(f"{Username}: {modified_query}")
        self.input_line.clear()
        await self.process_query(modified_query)

    async def toggle_mic(self):
        self.listening = not self.listening
        if self.listening:
            self.mic_button.setText("🎙️ Stop Listening")
            self.mic_button.setStyleSheet("background: #FF4444; color: white; padding: 5px;")
            try:
                query = await SpeechRecognition()
                if query:
                    self.add_message(f"{Username}: {query}", "#00FFFF")
                    ShowTextToScreen(f"{Username}: {query}")
                    await self.process_query(query)
            except Exception as e:
                self.add_message(f"{Assistantname}: Error processing voice: {e}", "#FF4444")
                ShowTextToScreen(f"{Assistantname}: Error processing voice: {e}")
            finally:
                self.listening = False
                self.mic_button.setText("🎙️ Start Listening")
                self.mic_button.setStyleSheet("background: #00FFFF; color: black; padding: 5px;")

    async def process_query(self, query):
        decisions = await FirstLayerDMM(query)
        for decision in decisions:
            if decision.startswith(("open", "close", "system")):
                await Automation([decision])
                response = f"{Assistantname}: Task completed"
                self.add_message(response, "#FFFFFF")
                ShowTextToScreen(response)
                await TextToSpeech("Task completed")
            elif decision.startswith("generate image"):
                from Backend.ImageGeneration import GenerateImages
                prompt = " ".join(decision.split()[3:])
                await asyncio.to_thread(GenerateImages, prompt)
                response = f"{Assistantname}: Generated image for '{prompt}'"
                self.add_message(response, "#FFFFFF")
                ShowTextToScreen(response)
                await TextToSpeech(f"Generated image for {prompt}")
            elif decision.startswith("exit"):
                response = f"{Assistantname}: Goodbye!"
                self.add_message(response, "#FFFFFF")
                ShowTextToScreen(response)
                await TextToSpeech("Goodbye")
                QApplication.quit()
            else:
                response = await ChatBot(query)
                self.add_message(f"{Assistantname}: {response}", "#FFFFFF")
                ShowTextToScreen(f"{Assistantname}: {response}")
                await TextToSpeech(response)

    def load_messages(self):
        try:
            with open(os.path.join(TempDirPath, "Responses.data"), "r", encoding="utf-8") as file:
                messages = file.read().strip()
                if messages and not self.chat_text_edit.toPlainText().endswith(messages + "\n"):
                    self.add_message(messages, "#FFFFFF")
        except FileNotFoundError:
            pass

    def update_status(self):
        self.status_label.setText(GetAssistantStatus())

    def load_image(self):
        try:
            with open(os.path.join(TempDirPath, "ImageDisplay.data"), "r") as f:
                image_path = f.read().strip()
            if image_path and os.path.exists(os.path.join("Data", image_path)):
                pixmap = QPixmap(os.path.join("Data", image_path)).scaled(300, 300, Qt.KeepAspectRatio)
                self.image_label.setPixmap(pixmap)
        except FileNotFoundError:
            pass

    def add_message(self, message, color):
        cursor = self.chat_text_edit.textCursor()
        format = QTextCharFormat()
        format.setForeground(QColor(color))
        cursor.setCharFormat(format)
        cursor.insertText(message + "\n")
        self.chat_text_edit.setTextCursor(cursor)
        self.chat_text_edit.ensureCursorVisible()

class MainWindow(QMainWindow):
    def __init__(self):
        super().__init__()
        self.setStyleSheet("background: #1C2526;")
        self.setGeometry(100, 100, 800, 600)
        chat_section = ChatSection()
        self.setCentralWidget(chat_section)

def GraphicalUserInterface():
    app = QApplication(sys.argv)
    window = MainWindow()
    window.show()
    app.exec_()