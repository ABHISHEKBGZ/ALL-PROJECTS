from Backend.Automation import Automation
from Backend.Chatbot import ChatBot
from Backend.ImageGeneration import GenerateImages
from Backend.Model import FirstLayerDMM
from Backend.SpeechToText import SpeechRecognition
from Backend.TextToSpeech import TextToSpeech
from Backend.GUI import (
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
import threading
import subprocess
import json
import os
import asyncio
from time import sleep

env_vars = dotenv_values(".env")
Username = env_vars.get("Username", "User")
Assistantname = env_vars.get("Assistantname", "Assistant")
DefaultMessage = f'''{Username}: Hello {Assistantname}, How Are you?
{Assistantname}: Welcome {Username}. I am doing well. How may I help you?'''
subprocesses = []

def ShowDefaultChatIfNoChats():
    chatlog_path = os.path.join("Data", "ChatLog.json")
    os.makedirs("Data", exist_ok=True)
    try:
        with open(chatlog_path, "r", encoding='utf-8') as file:
            if len(file.read()) < 5:
                with open(TempDirectoryPath('Database.data'), "w", encoding='utf-8') as file:
                    file.write("")
                with open(TempDirectoryPath('Responses.data'), "w", encoding='utf-8') as file:
                    file.write(DefaultMessage)
    except FileNotFoundError:
        with open(chatlog_path, "w", encoding='utf-8') as file:
            json.dump([], file)

def ReadChatLogJson():
    try:
        with open(os.path.join("Data", "ChatLog.json"), "r", encoding='utf-8') as file:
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
        with open(TempDirectoryPath('Database.data'), "w", encoding='utf-8') as file:
            file.write(AnswerModifier(formatted_chatlog))
    except IOError as e:
        print(f"[red]Error writing chat log: {e}[/red]")

def ShowChatOnGUI():
    try:
        with open(TempDirectoryPath('Database.data'), "r", encoding='utf-8') as file:
            data = file.read()
        if len(data) > 0:
            with open(TempDirectoryPath('Responses.data'), "w", encoding='utf-8') as file:
                file.write(data)
    except IOError as e:
        print(f"[red]Error updating GUI chat: {e}[/red]")

def InitialExecution():
    SetMicrophoneStatus("False")
    ShowTextToScreen("")
    ShowDefaultChatIfNoChats()
    ChatLogIntegration()
    ShowChatOnGUI()

def RealtimeSearchEngine(query):
    # Placeholder for real-time search (e.g., Google Search API or web scraping)
    return f"Search results for {query}"

async def MainExecution(loop):
    TaskExecution = False
    ImageExecution = False
    ImageGenerationQuery = ""

    SetAssistantStatus("Listening...")
    Query = SpeechRecognition()
    ShowTextToScreen(f"{Username}: {Query}")
    SetAssistantStatus("Thinking...")
    Decision = FirstLayerDMM(Query)

    print(f"Decision: {Decision}")

    G = any(i.startswith("general") for i in Decision)
    R = any(i.startswith("realtime") for i in Decision)

    Merged_Query = " and ".join(
        [" ".join(i.split()[1:]) for i in Decision if i.startswith("general") or i.startswith("realtime")]
    )

    for query in Decision:
        if query.startswith("generate image"):
            ImageGenerationQuery = " ".join(query.split()[2:])
            ImageExecution = True

    if ImageExecution:
        image_data_path = os.path.join("Frontend", "Files", "ImageGeneration.data")
        try:
            with open(image_data_path, "w", encoding='utf-8') as file:
                file.write(f"{ImageGenerationQuery},True")
            p1 = subprocess.Popen(
                ['python', os.path.join('Backend', 'ImageGeneration.py')],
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

    if G or R:
        SetAssistantStatus("Searching...")
        Answer = RealtimeSearchEngine(QueryModifier(Merged_Query)) if R else ChatBot(QueryModifier(Merged_Query))
        ShowTextToScreen(f"{Assistantname}: {Answer}")
        SetAssistantStatus("Answering...")
        TextToSpeech(Answer)
        return True

    for query in Decision:
        if query.startswith("general"):
            SetAssistantStatus("Thinking...")
            QueryFinal = " ".join(query.split()[1:])
            Answer = ChatBot(QueryModifier(QueryFinal))
            ShowTextToScreen(f"{Assistantname}: {Answer}")
            SetAssistantStatus("Answering...")
            TextToSpeech(Answer)
            return True

        elif query.startswith("realtime"):
            SetAssistantStatus("Searching...")
            QueryFinal = " ".join(query.split()[1:])
            Answer = RealtimeSearchEngine(QueryModifier(QueryFinal))
            ShowTextToScreen(f"{Assistantname}: {Answer}")
            SetAssistantStatus("Answering...")
            TextToSpeech(Answer)
            return True

        elif query.startswith("exit"):
            QueryFinal = "Okay, Bye!"
            Answer = ChatBot(QueryModifier(QueryFinal))
            ShowTextToScreen(f"{Assistantname}: {Answer}")
            SetAssistantStatus("Answering...")
            TextToSpeech(Answer)
            os._exit(1)

        elif any(query.startswith(func) for func in ["open", "close", "play", "system", "content", "google search", "youtube search"]):
            TaskExecution = True

    if TaskExecution:
        await Automation(Decision)  # Run async function directly
        return True

def FirstThread():
    loop = asyncio.new_event_loop()
    asyncio.set_event_loop(loop)
    InitialExecution()
    while True:
        CurrentStatus = GetMicrophoneStatus()
        if CurrentStatus == "True":
            loop.run_until_complete(MainExecution(loop))
        else:
            AIStatus = GetAssistantStatus()
            if "Available..." not in AIStatus:
                SetAssistantStatus("Available...")
            sleep(0.1)

def SecondThread():
    GraphicalUserInterface()

if __name__ == "__main__":
    thread1 = threading.Thread(target=FirstThread, daemon=True)
    thread1.start()
    SecondThread()