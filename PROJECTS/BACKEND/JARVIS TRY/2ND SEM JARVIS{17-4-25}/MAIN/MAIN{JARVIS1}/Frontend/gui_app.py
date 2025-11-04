import sys
import os
import threading
import time
from PyQt5.QtWidgets import (
    QApplication, QMainWindow, QWidget, QVBoxLayout, QHBoxLayout, QLabel,
    QTextEdit, QLineEdit, QPushButton, QListWidget, QListWidgetItem, QFileDialog,
    QMessageBox
)
from PyQt5.QtGui import QMovie, QPixmap, QFont, QTextCursor
from PyQt5.QtCore import Qt, QTimer

# Ensure Backend folder is in path
sys.path.append(os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), "Backend"))

from Backend.utility import (
    ShowTextToScreen, TempDirectoryPath, SetAssistantStatus,
    SetMicrophoneStatus, GetAssistantStatus, GetMicrophoneStatus,
    AnswerModifier, QueryModifier, GraphicsDirectoryPath
)
from Backend.RealtimeSearchEngine import RealtimeSearchEngine
from Backend.Chatbot import ChatBot
from Backend.Model import FirstLayerDMM
from Backend.Automation import Automation
from Backend.ImageGeneration import GenerateImages
from Backend.SpeechToText import SpeechRecognition
from Backend.TextToSpeech import TextToSpeech

# Load assistant name
Assistantname = "Assistant"

# ---- Thread helper ----
def run_in_thread(fn, *args, daemon=True, callback=None):
    def worker():
        try:
            res = fn(*args)
            if callback:
                callback(res)
        except Exception as e:
            print("Background error:", e)
    t = threading.Thread(target=worker, daemon=daemon)
    t.start()
    return t

# ---- GUI class ----
class AssistantGUI(QMainWindow):
    def __init__(self):
        super().__init__()
        self.setWindowTitle("Assistant")
        self.setMinimumSize(900, 640)

        central = QWidget()
        root_layout = QHBoxLayout(central)
        self.setCentralWidget(central)

        # Left side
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

        # Input box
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

        # Right side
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

        # GIF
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

        self.last_assistant_reply = ""

        self.ui_timer = QTimer()
        self.ui_timer.timeout.connect(self.poll_status_and_responses)
        self.ui_timer.start(600)

        self.refresh_status()

    # ----- Helper functions -----
    def append_chat(self, who, text):
        ts = time.strftime("%H:%M:%S")
        if who == "user":
            self.history_list.addItem(f"[You | {ts}] {text}")
            self.chat_display.append(f"<p style='color:#7CFC00'><b>You:</b> {text}</p>")
        else:
            self.history_list.addItem(f"[Assistant | {ts}] {text}")
            self.chat_display.append(f"<p style='color:#ffffff'><b>{Assistantname}:</b> {text}</p>")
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

    # ----- Actions -----
    def on_send(self):
        text = self.input_line.text().strip()
        if not text:
            return
        self.append_chat("user", text)
        self.input_line.clear()

        def classify_and_handle(q):
            SetAssistantStatus("Thinking...")
            decision = FirstLayerDMM(q)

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
                query = " and ".join([" ".join(d.split()[1:]) for d in decision if d.startswith("realtime")])
                SetAssistantStatus("Searching...")
                answer = RealtimeSearchEngine(query)
            else:
                query = " and ".join([" ".join(d.split()[1:]) for d in decision if d.startswith("general")])
                answer = ChatBot(QueryModifier(query if query else q))

            ShowTextToScreen(f"{answer}")
            run_in_thread(TextToSpeech, answer)
            SetAssistantStatus("Available...")

        run_in_thread(classify_and_handle, text)

    def on_realtime(self):
        text = self.input_line.text().strip()
        if not text:
            return
        self.append_chat("user", text)
        self.input_line.clear()
        SetAssistantStatus("Searching...")
        def do_search(q):
            ans = RealtimeSearchEngine(q)
            ShowTextToScreen(ans)
            run_in_thread(TextToSpeech, ans)
            SetAssistantStatus("Available...")
        run_in_thread(do_search, text)

    def on_generate_image(self):
        prompt, ok = QFileDialog.getText(self, "Image Prompt", "Enter image prompt:")
        if not prompt:
            return
        self.append_chat("user", f"[Image] {prompt}")
        SetAssistantStatus("Generating images...")
        def gen_and_show(p):
            GenerateImages(p)
            first_img = os.path.join("Data", f"{p.replace(' ','_')}1.jpg")
            if os.path.exists(first_img):
                pix = QPixmap(first_img)
                scaled = pix.scaled(self.image_label.size(), Qt.KeepAspectRatio)
                self.image_label.setPixmap(scaled)
            ShowTextToScreen(f"Images generated for: {p}")
            run_in_thread(TextToSpeech, f"Images generated for {p}")
            SetAssistantStatus("Available...")
        run_in_thread(gen_and_show, prompt)

    def on_run_automation(self):
        tasks, ok = QFileDialog.getText(self, "Automation Tasks", "Enter tasks (comma separated):")
        if not tasks:
            return
        self.append_chat("user", f"[Automation] {tasks}")
        SetAssistantStatus("Executing automation...")
        run_in_thread(Automation, [t.strip() for t in tasks.split(",")])
        SetAssistantStatus("Available...")

    def on_speak_last(self):
        if not self.last_assistant_reply:
            return
        run_in_thread(TextToSpeech, self.last_assistant_reply)

    def toggle_mic(self):
        if self.mic_button.isChecked():
            self.mic_button.setText("Mic: ON")
            SetMicrophoneStatus("True")
            SetAssistantStatus("Listening...")
            def listen_and_fill():
                txt = SpeechRecognition()
                if txt:
                    self.input_line.setText(txt)
                SetMicrophoneStatus("False")
                SetAssistantStatus("Available...")
                self.ui_timer.singleShot(0, self.refresh_status)
            run_in_thread(listen_and_fill)
        else:
            self.mic_button.setText("Mic: OFF")
            SetMicrophoneStatus("False")
            SetAssistantStatus("Available...")
