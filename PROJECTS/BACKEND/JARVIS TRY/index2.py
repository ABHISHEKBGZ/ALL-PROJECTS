import os
import queue
import sounddevice as sd
import json
import pyttsx3
import webrtcvad
import numpy as np
from vosk import Model, KaldiRecognizer
# -------------------
# Text To Speech (TTS)
# -------------------
engine = pyttsx3.init()
engine.setProperty("rate", 170)
engine.setProperty("volume", 1.0)

def speak(text):
    print(f"🗣️ Speaking: {text}")
    engine.say(text)
    engine.runAndWait()

# -------------------
# Load Vosk Model
# -------------------
MODEL_PATH = "/Users/mac/Desktop/desktop/2025{IT SKILL}/PRACTICE {2ND SEM}/PYTHON/PROJECTS/models/vosk-model-small-en-in-0.4"

if not os.path.exists(MODEL_PATH):
    print(f"❌ Model not found at {MODEL_PATH}")
    exit()

model = Model(MODEL_PATH)
recognizer = KaldiRecognizer(model, 16000)
audio_queue = queue.Queue()

# -------------------
# Noise Filter (VAD)
# -------------------
vad = webrtcvad.Vad(2)  # 0 = less aggressive, 3 = more aggressive

# -------------------
# Microphone Callback
# -------------------
def callback(indata, frames, time, status):
    if status:
        print("⚠️", status)

    # Convert float32 → int16 PCM
    pcm_data = (indata[:, 0] * 32768).astype(np.int16).tobytes()

    # Only keep if voice detected
    if vad.is_speech(pcm_data, 16000):
        audio_queue.put(pcm_data)

# -------------------
# Main Assistant
# -------------------
def listen():
    with sd.InputStream(samplerate=16000, blocksize=160, dtype="float32",
                        channels=1, callback=callback):
        print("🎤 Say 'okay' to activate me...")
        listening = False

        while True:
            data = audio_queue.get()
            if recognizer.AcceptWaveform(data):
                result = json.loads(recognizer.Result())
                if "text" in result:
                    command = result["text"].lower().strip()
                    if not command:
                        continue

                    print(f"🎤 Command Heard: {command}")

                    # Wake word
                    if not listening and "okay" in command:
                        listening = True
                        speak("Yes, I am listening.")
                        continue

                    # Stop word
                    if listening and "stop" in command:
                        listening = False
                        speak("Okay, going to sleep.")
                        continue

                    # Process only if active
                    if listening:
                        process_command(command)

# -------------------
# Command Processor
# -------------------
def process_command(command):
    known = False

    if "hello" in command:
        speak("Hello Abhishek, how are you?")
        known = True
    elif "open youtube" in command or "youtube" in command:
        speak("Opening YouTube...")
        os.system("open https://youtube.com")
        known = True
    elif "shutdown laptop" in command:
        speak("Shutting down your laptop.")
        os.system("shutdown -h now")
        known = True
    elif "restart" in command:
        speak("Restarting system.")
        os.system("shutdown -r now")
        known = True
    elif "wifi off" in command:
        speak("Turning off WiFi.")
        os.system("networksetup -setairportpower en0 off")
        known = True
    elif "wifi on" in command:
        speak("Turning on WiFi.")
        os.system("networksetup -setairportpower en0 on")
        known = True

    if not known:
        print("⚠️ Ignored unclear command.")

# -------------------
# Run
# -------------------
if __name__ == "__main__":
    listen()
