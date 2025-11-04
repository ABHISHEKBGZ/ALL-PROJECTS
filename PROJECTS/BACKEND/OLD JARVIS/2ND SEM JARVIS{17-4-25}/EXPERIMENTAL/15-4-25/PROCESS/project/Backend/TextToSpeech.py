import asyncio
import os
import logging
import pyttsx3
from rich.console import Console
from dotenv import dotenv_values

logging.basicConfig(filename="Data/TextToSpeech.log", level=logging.INFO, format="%(asctime)s - %(levelname)s - %(message)s")
console = Console()
env_vars = dotenv_values(".env")
AssistantVoice = env_vars.get("AssistantVoice", "com.apple.speech.synthesis.voice.samantha")
SpeechRate = int(env_vars.get("SpeechRate", 180))
Assistantname = env_vars.get("Assistantname", "Jarvis")
TempDirPath = os.path.join(os.getcwd(), "Frontend", "Files")
os.makedirs(TempDirPath, exist_ok=True)
os.makedirs("Data", exist_ok=True)

def SetAssistantStatus(status):
    try:
        with open(os.path.join(TempDirPath, "Status.data"), "w", encoding="utf-8") as file:
            file.write(status)
    except IOError as e:
        console.print(f"[red]Error setting status: {e}[/red]")
        logging.error(f"Error setting status: {e}")

engine = None
def initialize_tts():
    global engine
    try:
        engine = pyttsx3.init()
        engine.setProperty("voice", AssistantVoice)
        engine.setProperty("rate", SpeechRate)
    except Exception as e:
        console.print(f"[red]Error initializing TTS: {e}[/red]")
        logging.error(f"Error initializing TTS: {e}")
        raise

async def TextToSpeech(text):
    if not text.strip():
        return False
    if not engine:
        initialize_tts()
    try:
        SetAssistantStatus("Speaking...")
        console.print(f"[green]{Assistantname} speaking...[/green]")
        def speak_sync():
            engine.say(text)
            engine.runAndWait()
        await asyncio.to_thread(speak_sync)
        logging.info(f"Spoke: {text[:50]}...")
        return True
    except Exception as e:
        console.print(f"[red]Error in TTS: {e}[/red]")
        logging.error(f"Error in TTS: {e}")
        return False
    finally:
        SetAssistantStatus("Available...")