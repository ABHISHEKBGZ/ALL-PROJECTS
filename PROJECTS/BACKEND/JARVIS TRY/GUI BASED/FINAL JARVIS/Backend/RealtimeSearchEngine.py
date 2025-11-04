import threading
import asyncio
import os
from time import sleep
from Backend.utility import (
    GetAssistantStatus,
    SetAssistantStatus,
    GetMicrophoneStatus,
    TempDirectoryPath,
    ShowTextToScreen,
    QueryModifier,
    GraphicalUserInterface  # ← Add this
)

from Backend.Chatbot import ChatBot
from Backend.Model import FirstLayerDMM
from Backend.SpeechToText import SpeechRecognition
from Backend.TextToSpeech import TextToSpeech
from Backend.Automation import Automation
from Backend.ImageGeneration import GenerateImages



# -------------------------------
# Simple placeholder for realtime search
# -------------------------------
def RealtimeSearchEngine(query: str):
    # TODO: Replace with real API call (Google/Bing etc.)
    return f"(Realtime search placeholder) Results for: {query}"

# -------------------------------
# Core assistant loop for background thread
# -------------------------------
async def MainExecution():
    """Executes a single voice query."""
    SetAssistantStatus("Listening...")
    query = SpeechRecognition()
    ShowTextToScreen(f"User: {query}")

    SetAssistantStatus("Thinking...")
    decision = FirstLayerDMM(query)

    # Image task
    image_tasks = [d for d in decision if d.startswith("generate image")]
    for task in image_tasks:
        prompt = " ".join(task.split()[2:])
        ShowTextToScreen(f"Generating images: {prompt}")
        GenerateImages(prompt)

    # Automation task
    automation_tasks = [d for d in decision if d.split()[0] in ["open","close","play","system","content","google","youtube"]]
    if automation_tasks:
        await Automation(automation_tasks)

    # Realtime queries
    realtime_queries = [d for d in decision if d.startswith("realtime")]
    general_queries = [d for d in decision if d.startswith("general")]

    merged_query = " and ".join([ " ".join(d.split()[1:]) for d in general_queries + realtime_queries])
    if merged_query:
        if realtime_queries:
            SetAssistantStatus("Searching...")
            answer = RealtimeSearchEngine(QueryModifier(merged_query))
        else:
            SetAssistantStatus("Thinking...")
            answer = ChatBot(QueryModifier(merged_query))
        ShowTextToScreen(f"Assistant: {answer}")
        SetAssistantStatus("Answering...")
        TextToSpeech(answer)

# -------------------------------
# Background thread launcher
# -------------------------------
def FirstThread():
    loop = asyncio.new_event_loop()
    asyncio.set_event_loop(loop)
    while True:
        if GetMicrophoneStatus() == "True":
            try:
                loop.run_until_complete(MainExecution())
            except RuntimeError as e:
                print(f"Async loop error: {e}")
        else:
            if "Available" not in GetAssistantStatus():
                SetAssistantStatus("Available...")
            sleep(0.1)

# -------------------------------
# GUI launcher (blocking)
# -------------------------------
def SecondThread():
    GraphicalUserInterface()

