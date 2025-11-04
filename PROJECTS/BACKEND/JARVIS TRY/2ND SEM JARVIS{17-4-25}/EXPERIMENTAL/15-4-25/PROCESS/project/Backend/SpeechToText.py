import speech_recognition as sr
import os
import logging
import asyncio
from rich.console import Console
from dotenv import dotenv_values

logging.basicConfig(filename="Data/SpeechToText.log", level=logging.INFO, format="%(asctime)s - %(levelname)s - %(message)s")
console = Console()
env_vars = dotenv_values(".env")
InputLanguage = env_vars.get("InputLanguage", "en-US")
RecognitionTimeout = float(env_vars.get("RecognitionTimeout", 5.0))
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

async def SpeechRecognition():
    recognizer = sr.Recognizer()
    with sr.Microphone() as source:
        try:
            SetAssistantStatus("Listening...")
            recognizer.adjust_for_ambient_noise(source, duration=0.5)
            audio = await asyncio.to_thread(recognizer.listen, source, timeout=RecognitionTimeout)
            SetAssistantStatus("Processing...")
            text = await asyncio.to_thread(recognizer.recognize_google, audio, language=InputLanguage)
            console.print(f"[green]Recognized: {text}[/green]")
            logging.info(f"Recognized: {text}")
            return text.capitalize()
        except sr.WaitTimeoutError:
            console.print("[yellow]No speech detected[/yellow]")
            SetAssistantStatus("Available...")
            return ""
        except Exception as e:
            console.print(f"[red]Error: {e}[/red]")
            logging.error(f"Error: {e}")
            SetAssistantStatus("Available...")
            return ""