# Backend/MainExecution.py
import sys
import os
import threading
import asyncio
from time import sleep
import subprocess
import json

# Ensure project root is in sys.path
project_root = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
if project_root not in sys.path:
    sys.path.insert(0, project_root)

# Absolute imports
from Backend.Automation import Automation
from Backend.Chatbot import ChatBot
from Backend.ImageGeneration import GenerateImages
from Backend.Model import FirstLayerDMM
from Backend.SpeechToText import SpeechRecognition
from Backend.TextToSpeech import TextToSpeech
from Backend.RealtimeSearchEngine import RealtimeSearchEngine
from Backend.utility import (
    GraphicalUserInterface,
    SetAssistantStatus,
    ShowTextToScreen,
    TempDirectoryPath,
    SetMicrophoneStatus,
    AnswerModifier,
    QueryModifier,
    GetMicrophoneStatus,
    GetAssistantStatus
)

from dotenv import dotenv_values

# Load environment variables
env_vars = dotenv_values(".env")
Username = env_vars.get("Username", "User")
Assistantname = env_vars.get("Assistantname", "Assistant")

# Default startup message
DefaultMessage = f"""{Username}: Hello {Assistantname}, How Are you?
{Assistantname}: Welcome {Username}. I am doing well. How may I help you?"""

subprocesses = []


# -------------------------------
# Chat Log Management
# -------------------------------
def ShowDefaultChatIfNoChats():
    chatlog_path = os.path.join("Data", "ChatLog.json")
    os.makedirs("Data", exist_ok=True)
    try:
        with open(chatlog_path, "r", encoding="utf-8") as file:
            if len(file.read()) < 5:
                with open(TempDirectoryPath("Database.data"), "w", encoding="utf-8") as dbfile:
                    dbfile.write("")
                with open(TempDirectoryPath("Responses.data"), "w", encoding="utf-8") as respfile:
                    respfile.write(DefaultMessage)
    except FileNotFoundError:
        with open(chatlog_path, "w", encoding="utf-8") as file:
            json.dump([], file)


def ReadChatLogJson():
    try:
        with open(os.path.join("Data", "ChatLog.json"), "r", encoding="utf-8") as file:
            return json.load(file)
    except FileNotFoundError:
        return []


def ChatLogIntegration():
    json_data = ReadChatLogJson()
    formatted_chatlog = ""
    for entry in json_data:
        if entry["role"] == "user":
            formatted_chatlog += f"User: {entry['content']}\n"
        elif entry["role"] == "assistant":
            formatted_chatlog += f"Assistant: {entry['content']}\n"

    formatted_chatlog = formatted_chatlog.replace("User", Username).replace("Assistant", Assistantname)
    try:
        with open(TempDirectoryPath("Database.data"), "w", encoding="utf-8") as file:
            file.write(AnswerModifier(formatted_chatlog))
    except IOError as e:
        print(f"[red]Error writing chat log: {e}[/red]")


def ShowChatOnGUI():
    try:
        with open(TempDirectoryPath("Database.data"), "r", encoding="utf-8") as file:
            data = file.read()
        if len(data) > 0:
            with open(TempDirectoryPath("Responses.data"), "w", encoding="utf-8") as file:
                file.write(data)
    except IOError as e:
        print(f"[red]Error updating GUI chat: {e}[/red]")


# -------------------------------
# Initialization
# -------------------------------
def InitialExecution():
    SetMicrophoneStatus("False")
    ShowTextToScreen("")
    ShowDefaultChatIfNoChats()
    ChatLogIntegration()
    ShowChatOnGUI()


# -------------------------------
# Core Assistant Execution
# -------------------------------
async def MainExecution(loop):
    SetAssistantStatus("Listening...")
    Query = SpeechRecognition()
    ShowTextToScreen(f"{Username}: {Query}")

    SetAssistantStatus("Thinking...")
    Decision = FirstLayerDMM(Query)
    print(f"Decision: {Decision}")

    # Priorities
    ImageExecution = any(i.startswith("generate image") for i in Decision)
    ExitExecution = any(i.startswith("exit") for i in Decision)
    TaskExecution = any(
        i.startswith(func) for func in ["open", "close", "play", "system", "content", "google search", "youtube search"]
        for i in Decision
    )
    GeneralQueries = [i for i in Decision if i.startswith("general")]
    RealtimeQueries = [i for i in Decision if i.startswith("realtime")]

    # -------------------------------
    # Image Generation
    # -------------------------------
    if ImageExecution:
        ImageQuery = " ".join([q.split(" ", 2)[-1] for q in Decision if q.startswith("generate image")])
        image_data_path = os.path.join("Frontend", "Files", "ImageGeneration.data")
        try:
            with open(image_data_path, "w", encoding="utf-8") as file:
                file.write(f"{ImageQuery},True")

            p1 = subprocess.Popen(
                ["python", os.path.join("Backend", "ImageGeneration.py")],
                stdout=subprocess.PIPE, stderr=subprocess.PIPE, stdin=subprocess.PIPE
            )
            subprocesses.append(p1)
            p1.wait()
        except Exception as e:
            print(f"[red]Error starting ImageGeneration.py: {e}[/red]")
        finally:
            for p in subprocesses:
                p.terminate()
            subprocesses.clear()
        return True

    # -------------------------------
    # Exit Handling
    # -------------------------------
    if ExitExecution:
        farewell = "Okay, Bye!"
        ShowTextToScreen(f"{Assistantname}: {farewell}")
        SetAssistantStatus("Answering...")
        TextToSpeech(farewell)
        os._exit(1)

    # -------------------------------
    # General / Realtime Queries
# -------------------------------
    if GeneralQueries or RealtimeQueries:
        Merged_Query = " and ".join(
            [" ".join(i.split()[1:]) for i in GeneralQueries + RealtimeQueries]
        )
        if RealtimeQueries:
            SetAssistantStatus("Searching...")
            Answer = RealtimeSearchEngine(QueryModifier(Merged_Query))
        else:
            SetAssistantStatus("Thinking...")
            Answer = ChatBot(QueryModifier(Merged_Query))

        ShowTextToScreen(f"{Assistantname}: {Answer}")
        SetAssistantStatus("Answering...")
        TextToSpeech(Answer)
        return True

    # -------------------------------
    # Automation (open/close/play/system/etc.)
    # -------------------------------
    if TaskExecution:
        await Automation(Decision)
        return True

    return False


# -------------------------------
# Thread Handlers
# -------------------------------
def FirstThread():
    loop = asyncio.new_event_loop()
    asyncio.set_event_loop(loop)
    InitialExecution()
    while True:
        if GetMicrophoneStatus() == "True":
            try:
                loop.run_until_complete(MainExecution(loop))
            except RuntimeError as e:
                print(f"[red]Loop error: {e}[/red]")
        else:
            if "Available..." not in GetAssistantStatus():
                SetAssistantStatus("Available...")
            sleep(0.1)


def SecondThread():
    GraphicalUserInterface()


# -------------------------------
# Entry Point
# -------------------------------
if __name__ == "__main__":
    import threading
    thread1 = threading.Thread(target=FirstThread, daemon=True)
    thread1.start()
    SecondThread()


