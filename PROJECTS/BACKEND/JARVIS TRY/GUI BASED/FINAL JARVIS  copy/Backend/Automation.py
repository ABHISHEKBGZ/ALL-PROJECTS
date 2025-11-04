# Backend/Automation.py
import os
import platform
import subprocess
import webbrowser
import asyncio
from pywhatkit import search, playonyt
from dotenv import dotenv_values
from rich import print
from groq import Groq

# Load environment variables
env_vars = dotenv_values(".env")
GroqAPIKey = env_vars.get("GroqAPIKey")
GroqModel = env_vars.get("GroqModel", "llama-3.3-70b-versatile")

# Initialize Groq client
client = Groq(api_key=GroqAPIKey)

messages = []
SystemChatBot = [
    {
        "role": "system",
        "content": f"Hello, I am {env_vars.get('Username','AI')}. "
                   f"You're a content writer. Write content like letters, code, essays, notes, songs, poems, etc.",
    }
]

# ------------------- SEARCH & CONTENT -------------------

def GoogleSearch(topic: str):
    search(topic)
    return True

def YoutubeSearch(topic: str):
    url = f"https://www.youtube.com/results?search_query={topic}"
    webbrowser.open(url)
    return True

def PlayYoutube(query: str):
    playonyt(query)
    return True

def Content(topic: str):
    topic = topic.replace("content", "").strip()
    os.makedirs("Data", exist_ok=True)
    file_path = os.path.join("Data", f"{topic.lower().replace(' ', '_')}.txt")

    def OpenTextEditor(File):
        try:
            if platform.system() == "Darwin":  # macOS
                subprocess.run(["open", "-a", "TextEdit", File])
            elif platform.system() == "Windows":
                subprocess.run(["notepad", File])
            elif platform.system() == "Linux":
                subprocess.run(["xdg-open", File])
            return True
        except subprocess.CalledProcessError as e:
            print(f"[red]Error opening editor: {e}[/red]")
            return False

    def ContentWriterAI(prompt: str):
        messages.append({"role": "user", "content": prompt})
        try:
            completion = client.chat.completions.create(
                model=GroqModel,
                messages=SystemChatBot + messages,
                max_tokens=2048,
                temperature=0.7,
                top_p=1,
                stream=True,
            )
            Answer = ""
            for chunk in completion:
                if chunk.choices[0].delta.content:
                    Answer += chunk.choices[0].delta.content
            Answer = Answer.replace("</sr>", "").strip()
            messages.append({"role": "assistant", "content": Answer})
            return Answer
        except Exception as e:
            print(f"[red]Error in ContentWriterAI: {e}[/red]")
            return ""

    content_text = ContentWriterAI(topic)
    if not content_text:
        return False

    try:
        with open(file_path, "w", encoding="utf-8") as f:
            f.write(content_text)
        OpenTextEditor(file_path)
        return True
    except IOError as e:
        print(f"[red]Error writing file {file_path}: {e}[/red]")
        return False

# ------------------- APPS -------------------

def OpenApp(app: str):
    try:
        if platform.system() == "Darwin":
            subprocess.run(["open", "-a", app], check=True)
        elif platform.system() == "Windows":
            subprocess.run(["start", app], shell=True, check=True)
        elif platform.system() == "Linux":
            subprocess.run(["xdg-open", app], check=True)
        return True
    except subprocess.CalledProcessError:
        print(f"[red]Error opening {app}[/red]")
        return False

def CloseApp(app: str):
    try:
        if platform.system() == "Darwin":
            subprocess.run(["pkill", app], check=True)
        elif platform.system() == "Windows":
            subprocess.run(["taskkill", "/IM", f"{app}.exe", "/F"], check=True)
        elif platform.system() == "Linux":
            subprocess.run(["pkill", app], check=True)
        return True
    except subprocess.CalledProcessError:
        print(f"[red]Error closing {app}[/red]")
        return False

# ------------------- SYSTEM -------------------

def System(command: str):
    try:
        if platform.system() == "Darwin":
            import subprocess
            if command == "mute":
                subprocess.run(["osascript", "-e", "set volume output muted true"])
            elif command == "unmute":
                subprocess.run(["osascript", "-e", "set volume output muted false"])
            elif command == "volume_up":
                subprocess.run(["osascript", "-e",
                                "set volume output volume ((output volume of (get volume settings)) + 10)"])
            elif command == "volume_down":
                subprocess.run(["osascript", "-e",
                                "set volume output volume ((output volume of (get volume settings)) - 10)"])
        elif platform.system() == "Windows":
            print("[yellow]Use 'nircmd' for Windows volume control[/yellow]")
        elif platform.system() == "Linux":
            print("[yellow]Use 'amixer' for Linux volume control[/yellow]")
        return True
    except Exception as e:
        print(f"[red]System command error: {e}[/red]")
        return False

# ------------------- AUTOMATION -------------------

async def TranslateAndExecute(commands: list[str]):
    tasks = []
    for command in commands:
        cmd = command.lower().strip()
        if cmd.startswith("open"):
            tasks.append(asyncio.to_thread(OpenApp, cmd.replace("open", "").strip()))
        elif cmd.startswith("close"):
            tasks.append(asyncio.to_thread(CloseApp, cmd.replace("close", "").strip()))
        elif cmd.startswith("play"):
            tasks.append(asyncio.to_thread(PlayYoutube, cmd.replace("play", "").strip()))
        elif cmd.startswith("content"):
            tasks.append(asyncio.to_thread(Content, cmd.replace("content", "").strip()))
        elif cmd.startswith("google search"):
            tasks.append(asyncio.to_thread(GoogleSearch, cmd.replace("google search", "").strip()))
        elif cmd.startswith("youtube search"):
            tasks.append(asyncio.to_thread(YoutubeSearch, cmd.replace("youtube search", "").strip()))
        elif cmd.startswith("system"):
            tasks.append(asyncio.to_thread(System, cmd.replace("system", "").strip()))
        else:
            print(f"[yellow]No function found for '{cmd}'[/yellow]")

    results = await asyncio.gather(*tasks, return_exceptions=True)
    for res in results:
        if isinstance(res, Exception):
            print(f"[red]Task error: {res}[/red]")
        yield res

async def Automation(commands: list[str]):
    async for _ in TranslateAndExecute(commands):
        pass
    return True

# ------------------- MAIN -------------------

if __name__ == "__main__":
    # Example test for automation
    asyncio.run(Automation([
        "open Safari",
        "google search AI Assistant",
        "play Despacito",
        "content Write a short poem about AI"
    ]))
