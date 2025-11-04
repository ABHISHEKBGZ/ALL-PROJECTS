# Backend/TextToSpeech.py
import os
import asyncio
import random
import pygame
import edge_tts
from dotenv import dotenv_values

# ---------------- CONFIG ----------------
env_vars = dotenv_values(".env")
AssistantVoice = env_vars.get("AssistantVoice", "en-US-AriaNeural")

DATA_DIR = os.path.join("Data")
os.makedirs(DATA_DIR, exist_ok=True)
SPEECH_FILE = os.path.join(DATA_DIR, "speech.mp3")

# ---------------- ASYNC TTS ----------------
async def TextToAudioFile(text: str) -> None:
    """Convert text to speech asynchronously and save as mp3."""
    if os.path.exists(SPEECH_FILE):
        os.remove(SPEECH_FILE)

    communicate = edge_tts.Communicate(text, AssistantVoice, pitch="+5Hz", rate="+13%")
    await communicate.save(SPEECH_FILE)

# ---------------- SYNCHRONOUS TTS ----------------
def TTS(text: str, func=lambda r=None: True):
    """Play TTS audio using pygame."""
    try:
        # Generate speech
        asyncio.run(TextToAudioFile(text))

        # Initialize pygame mixer
        pygame.mixer.init()
        pygame.mixer.music.load(SPEECH_FILE)
        pygame.mixer.music.play()

        # Wait until finished
        while pygame.mixer.music.get_busy():
            if func() is False:
                break
            pygame.time.Clock().tick(10)

        return True

    except Exception as e:
        print(f"[Error in TTS]: {e}")
        return False

    finally:
        try:
            func(False)
            if pygame.mixer.get_init():
                pygame.mixer.music.stop()
                pygame.mixer.quit()
        except Exception as e:
            print(f"[Error in cleanup]: {e}")

# ---------------- LONG TEXT HANDLING ----------------
def TextToSpeech(text: str, func=lambda r=None: True):
    """Handle long text by summarizing and adding chat prompts."""
    sentences = [s.strip() for s in text.split(".") if s.strip()]
    chat_responses = [
        "The rest of the result has been printed to the chat screen, kindly check it out sir.",
        "The remaining part of the text is now on the chat screen, sir.",
        "Sir, you'll find more text on the chat screen for you to see.",
        "The next part of the text is on the chat screen, sir.",
        "You'll find the complete answer on the chat screen, sir.",
        "Sir, please check the chat screen for more information.",
        "Please review the chat screen for the rest of the text, sir."
    ]

    # If text is long, read first 2 sentences + prompt
    if len(sentences) > 4 or len(text) > 250:
        short_text = ". ".join(sentences[:2]) + ". " + random.choice(chat_responses)
        TTS(short_text, func)
    else:
        TTS(text, func)

# ---------------- MAIN EXECUTION ----------------
if __name__ == "__main__":
    print("[Info] Text-to-Speech ready. Type 'exit' to quit.")
    while True:
        user_input = input("Enter text to speak: ").strip()
        if user_input.lower() in ["exit", "quit", "bye"]:
            print("Exiting TTS...")
            break
        TextToSpeech(user_input)
