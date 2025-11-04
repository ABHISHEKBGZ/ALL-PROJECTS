# Frontend/AssistantGUI.py
import sys
import os
import threading
import time
from PyQt5.QtWidgets import (
    QApplication, QMainWindow, QWidget, QVBoxLayout, QHBoxLayout, QLabel,
    QTextEdit, QLineEdit, QPushButton, QListWidget, QFileDialog
)
from PyQt5.QtGui import QMovie, QPixmap, QFont, QTextCursor
from PyQt5.QtCore import Qt, QTimer

# Add Backend to path
sys.path.append(os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), "Backend"))

from Backend.utility import (
    ShowTextToScreen,
    TempDirectoryPath,
    GraphicsDirectoryPath,
    SetAssistantStatus,
    GetAssistantStatus,
    SetMicrophoneStatus,
    GetMicrophoneStatus,
    AnswerModifier,
    QueryModifier,
    run_in_thread
)
from Backend.RealtimeSearchEngine import RealtimeSearchEngine
from Backend.Chatbot import ChatBot
from Backend.Model import FirstLayerDMM
from Backend.Automation import Automation
from Backend.ImageGeneration import GenerateImages
from Backend.SpeechToText import SpeechRecognition
from Backend.TextToSpeech import TextToSpeech

Assistantname = "Assistant"

# ---------------- Thread helper ----------------
# Already imported from utility, can reuse run_in_thread

# ---------------- GUI Class ----------------
class AssistantGUI(QMainWindow):
    def __init__(self):
        super().__init__()
        self.setWindowTitle("Assistant")
        self.setMinimumSize(900, 640)
        self.last_assistant_reply = ""

        self.init_ui()
        self.ui_timer = QTimer()
        self.ui_timer.timeout.connect(self.poll_status_and_responses)
        self.ui_timer.start(600)  # update every 0.6 sec

    def init_ui(self):
        central = QWidget()
        self.setCentralWidget(central)
        root_layout = QHBoxLayout(central)

        # Left panel
        left = QVBoxLayout()
        root_layout.addLayout(left, 2)

        title = QLabel("🔵 Assistant")
        title.setFont(QFont("Arial", 18, QFont.Bold))
        left.addWidget(title)

        # Status bar
        status_layout = QHBoxLayout()
        self.status_label = QLabel("Status: Available...")
        self.status_label.setStyleSheet("color: green;")
        status_layout.addWidget(self.status_label)

        self.mic_button = QPushButton("Mic: OFF")
        self.mic_button.setCheckable(True)
        self.mic_button.clicked.connect(self.toggle_mic)
        status_layout.addWidget(self.mic_button)
        left.addLayout(status_layout)

        # Chat history
        self.history_list = QListWidget()
        left.addWidget(self.history_list, 6)

        # Quick actions
        quick_layout = QHBoxLayout()
        self.btn_realtime = QPushButton("Realtime Search")
        self.btn_realtime.clicked.connect(self.on_realtime)
        self.btn_image = QPushButton("Generate Image")
        self.btn_image.clicked.connect(self.on_generate_image)
        self.btn_automation = QPushButton("Run Automation")
        self.btn_automation.clicked.connect(self.on_run_automation)
        quick_layout.addWidget(self.btn_realtime)
        quick_layout.addWidget(self.btn_image)
        quick_layout.addWidget(self.btn_automation)
        left.addLayout(quick_layout)

        # Input line
        input_layout = QHBoxLayout()
        self.input_line = QLineEdit()
        self.input_line.setPlaceholderText("Type or press mic to speak...")
        self.send_btn = QPushButton("Send")
        self.send_btn.clicked.connect(self.on_send)
        input_layout.addWidget(self.input_line, 3)
        input_layout.addWidget(self.send_btn, 1)
        left.addLayout(input_layout)

        # Clear chat
        self.clear_btn = QPushButton("Clear Chat")
        self.clear_btn.clicked.connect(self.clear_chat)
        left.addWidget(self.clear_btn)

        # Right panel
        right = QVBoxLayout()
        root_layout.addLayout(right, 5)

        self.chat_display = QTextEdit()
        self.chat_display.setReadOnly(True)
        self.chat_display.setStyleSheet("background: #0b0b0b; color: #fff; padding: 10px;")
        right.addWidget(self.chat_display, 6)

        bottom_row = QHBoxLayout()
        self.image_label = QLabel()
        self.image_label.setFixedSize(480, 270)
        self.image_label.setAlignment(Qt.AlignCenter)
        self.image_label.setStyleSheet("background: #222; border: 1px solid #444;")
        bottom_row.addWidget(self.image_label, 3)

        # GIF and TTS button
        side_col = QVBoxLayout()
        self.gif_label = QLabel()
        gif_path = GraphicsDirectoryPath("Jarvis.gif")
        if os.path.exists(gif_path):
            movie = QMovie(gif_path)
            movie.setScaledSize(self.gif_label.size())
            self.gif_label.setMovie(movie)
            movie.start()
        side_col.addWidget(self.gif_label)

        self.tts_btn = QPushButton("🔊 Speak Last")
        self.tts_btn.clicked.connect(self.on_speak_last)
        side_col.addWidget(self.tts_btn)

        bottom_row.addLayout(side_col, 1)
        right.addLayout(bottom_row, 3)

    # ---------------- Chat Helpers ----------------
    def append_chat(self, who, text):
        ts = time.strftime("%H:%M:%S")
        color = "#7CFC00" if who == "user" else "#ffffff"
        self.history_list.addItem(f"[{who.capitalize()} | {ts}] {text}")
        self.chat_display.append(f"<p style='color:{color}'><b>{who.capitalize()}:</b> {text}</p>")
        self.chat_display.moveCursor(QTextCursor.End)

    def clear_chat(self):
        self.history_list.clear()
        self.chat_display.clear()
        ShowTextToScreen("")

    def refresh_status(self):
        status = GetAssistantStatus()
        mic = GetMicrophoneStatus()
        self.status_label.setText(f"Status: {status}")
        if "listening" in status.lower() or mic == "True":
            self.status_label.setStyleSheet("color: orange;")
            self.mic_button.setChecked(True)
            self.mic_button.setText("Mic: ON")
        else:
            self.status_label.setStyleSheet("color: green;")
            self.mic_button.setChecked(False)
            self.mic_button.setText("Mic: OFF")

    def poll_status_and_responses(self):
        self.refresh_status()
        try:
            reply = ""
            try:
                reply = open(TempDirectoryPath("AssistantLatest.data"), "r", encoding="utf-8").read().strip()
            except:
                reply = open(TempDirectoryPath("Responses.data"), "r", encoding="utf-8").read().strip()
            if reply and reply != self.last_assistant_reply:
                self.last_assistant_reply = reply
                self.append_chat("assistant", AnswerModifier(reply))
        except Exception as e:
            print("Poll error:", e)

    # ---------------- Actions ----------------
    def on_send(self):
        text = self.input_line.text().strip()
        if not text:
            return
        self.append_chat("user", text)
        self.input_line.clear()
        run_in_thread(self.process_query, text)

    def process_query(self, query):
        SetAssistantStatus("Thinking...")
        decision = FirstLayerDMM(query)

        # Image
        if any(d.startswith("generate image") for d in decision):
            prompts = [d.split(" ", 2)[-1] for d in decision if d.startswith("generate image")]
            for p in prompts:
                ShowTextToScreen(f"Generating images for: {p}")
                run_in_thread(GenerateImages, p)
            SetAssistantStatus("Available...")
            return

        # Automation
        if any(d.split()[0] in ["open", "close", "play", "system", "content", "google", "youtube"] for d in decision):
            SetAssistantStatus("Running automation...")
            run_in_thread(Automation, decision)
            SetAssistantStatus("Available...")
            return

        # General or realtime
        if any(d.startswith("realtime") for d in decision):
            query_text = " and ".join([" ".join(d.split()[1:]) for d in decision if d.startswith("realtime")])
            SetAssistantStatus("Searching...")
            answer = RealtimeSearchEngine(query_text)
        else:
            query_text = " and ".join([" ".join(d.split()[1:]) for d in decision if d.startswith("general")])
            answer = ChatBot(QueryModifier(query_text if query_text else query))

        ShowTextToScreen(f"{answer}")
        run_in_thread(TextToSpeech, answer)
        SetAssistantStatus("Available...")

    def on_realtime(self):
        text = self.input_line.text().strip()
        if not text:
            return
        self.append_chat("user", text)
        self.input_line.clear()
        SetAssistantStatus("Searching...")
        run_in_thread(lambda q=text: self.handle_realtime(q))

    def handle_realtime(self, query):
        ans = RealtimeSearchEngine(query)
        ShowTextToScreen(ans)
        run_in_thread(TextToSpeech, ans)
        SetAssistantStatus("Available...")

    def on_generate_image(self):
        prompt, ok = QFileDialog.getText(self, "Image Prompt", "Enter image prompt:")
        if not prompt:
            return
        self.append_chat("user", f"[Image] {prompt}")
        SetAssistantStatus("Generating images...")
        run_in_thread(lambda p=prompt: self.generate_and_show_image(p))

    def generate_and_show_image(self, prompt):
        GenerateImages(prompt)
        first_img = os.path.join("Data", f"{prompt.replace(' ','_')}1.jpg")
        if os.path.exists(first_img):
            pix = QPixmap(first_img)
            scaled = pix.scaled(self.image_label.size(), Qt.KeepAspectRatio)
            self.image_label.setPixmap(scaled)
        ShowTextToScreen(f"Images generated for: {prompt}")
        run_in_thread(TextToSpeech, f"Images generated for {prompt}")
        SetAssistantStatus("Available...")

    def on_run_automation(self):
        tasks, ok = QFileDialog.getText(self, "Automation Tasks", "Enter tasks (comma separated):")
        if not tasks:
            return
        self.append_chat("user", f"[Automation] {tasks}")
        SetAssistantStatus("Executing automation...")
        run_in_thread(Automation, [t.strip() for t in tasks.split(",")])
        SetAssistantStatus("Available...")

    def on_speak_last(self):
        if self.last_assistant_reply:
            run_in_thread(TextToSpeech, self.last_assistant_reply)

    def toggle_mic(self):
        if self.mic_button.isChecked():
            self.mic_button.setText("Mic: ON")
            SetMicrophoneStatus("True")
            SetAssistantStatus("Listening...")
            run_in_thread(self.listen_and_fill)
        else:
            self.mic_button.setText("Mic: OFF")
            SetMicrophoneStatus("False")
            SetAssistantStatus("Available...")

    def listen_and_fill(self):
        txt = SpeechRecognition()
        if txt:
            self.input_line.setText(txt)
        SetMicrophoneStatus("False")
        SetAssistantStatus("Available...")
        QTimer.singleShot(0, self.refresh_status)
