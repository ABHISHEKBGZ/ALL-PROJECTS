from webbrowser import open as webopen
from pywhatkit import search, playonyt
from dotenv import dotenv_values
from bs4 import BeautifulSoup
from rich import print
from groq import Groq
import webbrowser
import subprocess
import requests
import asyncio
import os

env_vars = dotenv_values(".env")
GroqAPIKey = env_vars.get("GroqAPIKey")

useragent = 'Mozilla/5.0(windows NT 10.0;Win64;x64) AppleWebkit/537.36(KHTML,like Gecko) Chrome/100.0.4896.75 Safari/537.36'
client = Groq(api_key=GroqAPIKey)

messages = []
SystemChatBot = [
    {
        "role": "system",
        "content": f"Hello, I am {os.environ.get('Username', 'AI')}. You're a content writer. You have to write content like letters, code, applications, essays, notes, songs, poems, etc.",
    }
]


def GoogleSearch(topic):
    search(topic)
    return True


def Content(topic):
    def OpenTextEditor(File):
        subprocess.run(["open", "-a", "TextEdit", File])  # Open in TextEdit (macOS)

    def ContentWriterAI(prompt):
        messages.append({"role": "user", "content": f"{prompt}"})
        completion = client.chat.completions.create(
            model="mixtral-8x7b-37768",
            message=SystemChatBot + messages,
            max_tokens=2048,
            temperature=0.7,
            top_p=1,
            stream=True,
            stop=None,
        )
        Answer = ""

        for chunk in completion:
            if chunk.choices[0].delta.content:
                Answer += chunk.choices[0].delta.content

        Answer = Answer.replace("</sr>", "")
        messages.append({"role": "assistant", "content": Answer})
        return Answer

    topic = topic.replace("content", "").strip()
    content_by_ai = ContentWriterAI(topic)
    file_path = f"Data/{topic.lower().replace(' ', '_')}.txt"

    os.makedirs("Data", exist_ok=True)  # Ensure Data folder exists
    with open(file_path, "w", encoding="utf-8") as file:
        file.write(content_by_ai)

    OpenTextEditor(file_path)
    return True


def YoutubeSearch(topic):
    url = f"https://www.youtube.com/results?search_query={topic}"
    webbrowser.open(url)
    return True


def PlayYoutube(query):
    playonyt(query)
    return True


def OpenApp(app):
    """Opens an application using Spotlight Search on macOS."""
    try:
        subprocess.run(["open", "-a", app], check=True)
        return True
    except subprocess.CalledProcessError:
        print(f"[red]Error: Could not open {app}.[/red]")
        return False


def CloseApp(app):
    """Closes an application on macOS using `pkill`."""
    try:
        subprocess.run(["pkill", app], check=True)
        return True
    except subprocess.CalledProcessError:
        print(f"[red]Error: Could not close {app}.[/red]")
        return False


def System(command):
    """Handles system volume controls for macOS using AppleScript."""
    def run_osascript(script):
        subprocess.run(["osascript", "-e", script], check=True)

    if command == "mute":
        run_osascript("set volume output muted true")
    elif command == "unmute":
        run_osascript("set volume output muted false")
    elif command == "volume_up":
        run_osascript("set volume output volume ((output volume of (get volume settings)) + 10)")
    elif command == "volume_down":
        run_osascript("set volume output volume ((output volume of (get volume settings)) - 10)")

    return True


async def TranslateAndExecute(commands: list[str]):
    funcs = []

    for command in commands:
        command = command.lower()

        if command.startswith("open"):
            fun = asyncio.to_thread(OpenApp, command.removeprefix("open").strip())
            funcs.append(fun)
        elif command.startswith("close"):
            fun = asyncio.to_thread(CloseApp, command.removeprefix("close").strip())
            funcs.append(fun)
        elif command.startswith("play"):
            fun = asyncio.to_thread(PlayYoutube, command.removeprefix("play").strip())
            funcs.append(fun)
        elif command.startswith("content"):
            fun = asyncio.to_thread(Content, command.removeprefix("content").strip())
            funcs.append(fun)
        elif command.startswith("google search"):
            fun = asyncio.to_thread(GoogleSearch, command.removeprefix("google search").strip())
            funcs.append(fun)
        elif command.startswith("youtube search"):
            fun = asyncio.to_thread(YoutubeSearch, command.removeprefix("youtube search").strip())
            funcs.append(fun)
        elif command.startswith("system"):
            fun = asyncio.to_thread(System, command.removeprefix("system").strip())
            funcs.append(fun)
        else:
            print(f"[yellow]No function found for '{command}'[/yellow]")

    results = await asyncio.gather(*funcs)

    for result in results:
        if isinstance(result, str):
            yield result
        else:
            yield result


async def Automation(commands: list[str]):
    async for result in TranslateAndExecute(commands):
        pass
    return True
if __name__=="__main__":
    asyncio.run(Automation(["play fukra insaan song song"]))