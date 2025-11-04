import os
import platform
import subprocess
import webbrowser
import asyncio
from typing import List, AsyncGenerator, Union, Optional
from pywhatkit import playonyt
from dotenv import dotenv_values
from groq import Groq

# Load environment variables
env_vars = dotenv_values(".env")
GroqAPIKey: Optional[str] = env_vars.get("GroqAPIKey")
GroqModel: str = env_vars.get("GroqModel", "llama-3.3-70b-versatile")

# Initialize Groq client
client = Groq(api_key=GroqAPIKey)

messages: List[dict] = []
SystemChatBot = [
    {
        "role": "system",
        "content": f"Hello, I am {env_vars.get('Username', 'AI')}. "
                   "You're a content writer. Write content like letters, code, essays, notes, songs, poems, etc.",
    }
]

# ------------------- SEARCH & CONTENT -------------------

def GoogleSearch(topic: str) -> bool:
    """Open Google search in default browser."""
    try:
        url = f"https://www.google.com/search?q={topic.replace(' ', '+')}"
        webbrowser.open(url)
        return True
    except Exception as e:
        print(f"GoogleSearch error: {e}")
        return False


def YoutubeSearch(topic: str) -> bool:
    """Open YouTube search in default browser."""
    try:
        url = f"https://www.youtube.com/results?search_query={topic.replace(' ', '+')}"
        webbrowser.open(url)
        return True
    except Exception as e:
        print(f"YoutubeSearch error: {e}")
        return False


def PlayYoutube(query: str) -> bool:
    """Play YouTube video using pywhatkit."""
    try:
        playonyt(query)
        return True
    except Exception as e:
        print(f"PlayYoutube error: {e}")
        return False


def Content(topic: str) -> bool:
    """Generate content using Groq AI and save to a file, then open in text editor."""
    topic = topic.replace("content", "").strip()
    os.makedirs("Data", exist_ok=True)
    file_path = os.path.join("Data", f"{topic.lower().replace(' ', '_')}.txt")

    def OpenTextEditor(file: str) -> bool:
        try:
            system = platform.system()
            if system == "Darwin":
                subprocess.run(["open", "-a", "TextEdit", file])
            elif system == "Windows":
                subprocess.run(["notepad", file])
            elif system == "Linux":
                subprocess.run(["xdg-open", file])
            return True
        except subprocess.CalledProcessError as e:
            print(f"Error opening editor: {e}")
            return False

    def ContentWriterAI(prompt: str) -> str:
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
            answer = ""
            for chunk in completion:
                if chunk.choices[0].delta.content:
                    answer += chunk.choices[0].delta.content
            answer = answer.replace("</sr>", "").strip()
            messages.append({"role": "assistant", "content": answer})
            return answer
        except Exception as e:
            print(f"Error in ContentWriterAI: {e}")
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
        print(f"Error writing file {file_path}: {e}")
        return False

# ------------------- APPS -------------------

def OpenApp(app: str) -> bool:
    """Open app by name or bundle id on macOS or executable on other OS."""
    try:
        system = platform.system()
        if system == "Darwin":
            if app.endswith(".app"):
                subprocess.run(["open", "-a", app], check=True)
            else:
                subprocess.run(["open", "-b", app], check=True)
            return True
        elif system == "Windows":
            subprocess.run(["start", app], shell=True, check=True)
            return True
        elif system == "Linux":
            subprocess.run(["xdg-open", app], check=True)
            return True
    except subprocess.CalledProcessError:
        print(f"Error opening {app}")
        return False

def CloseApp(app: str) -> bool:
    """Close app by name or bundle id on macOS or executable on other OS."""
    try:
        system = platform.system()
        if system == "Darwin":
            subprocess.run(["pkill", "-f", app], check=True)
            return True
        elif system == "Windows":
            subprocess.run(["taskkill", "/IM", f"{app}.exe", "/F"], check=True)
            return True
        elif system == "Linux":
            subprocess.run(["pkill", app], check=True)
            return True
    except subprocess.CalledProcessError:
        print(f"Error closing {app}")
        return False

# ------------------- SYSTEM -------------------

# def System(command: str) -> bool:
#     """Execute system commands like volume control, sleep, lock, screenshot on macOS."""
#     try:
#         system = platform.system()
#         if system == "Darwin":
#             if command == "mute":
#                 subprocess.run(["osascript", "-e", "set volume output muted true"])
#             elif command == "unmute":
#                 subprocess.run(["osascript", "-e", "set volume output muted false"])
#             elif command == "volume_up":
#                 subprocess.run(["osascript", "-e",
#                                 "set volume output volume (min((output volume of (get volume settings)) + 10, 100))"])
#             elif command == "volume_down":
#                 subprocess.run(["osascript", "-e",
#                                 "set volume output volume (max((output volume of (get volume settings)) - 10, 0))"])
#             elif command == "sleep":
#                 subprocess.run(["pmset", "sleepnow"])
#             elif command == "lock":
#                 subprocess.run(["/System/Library/CoreServices/Menu Extras/User.menu/Contents/Resources/CGSession", "-suspend"])
#             elif command == "screenshot":
#                 import datetime
#                 filename = f"Screenshot_{datetime.datetime.now().strftime('%Y%m%d_%H%M%S')}.png"
#                 filepath = os.path.expanduser(f"~/Desktop/{filename}")
#                 subprocess.run(["screencapture", "-x", filepath])
#                 print(f"Screenshot saved to {filepath}")
#             else:
#                 print(f"Unknown system command: {command}")
#         elif system == "Windows":
#             print("System commands not implemented for Windows yet.")
#         elif system == "Linux":
#             print("System commands not implemented for Linux yet.")
#         return True
#     except Exception as e:
#         print(f"System command error: {e}")
#         return False
# import asyncio
# import platform

async def System(command: str) -> bool:
    """Execute system commands like volume control, sleep, lock, screenshot on macOS asynchronously,
    returning success/failure status and printing result."""
    try:
        system = platform.system()
        if system == "Darwin":
            if command == "mute":
                proc = await asyncio.create_subprocess_exec('osascript', '-e', 'set volume output muted true')
            elif command == "unmute":
                proc = await asyncio.create_subprocess_exec('osascript', '-e', 'set volume output muted false')
            elif command == "volume_up":
                proc = await asyncio.create_subprocess_exec('osascript', '-e',
                    'set volume output volume (min((output volume of (get volume settings)) + 10, 100))')
            elif command == "volume_down":
                proc = await asyncio.create_subprocess_exec('osascript', '-e',
                    'set volume output volume (max((output volume of (get volume settings)) - 10, 0))')
            elif command == "sleep":
                proc = await asyncio.create_subprocess_exec('pmset', 'sleepnow')
            elif command == "lock":
                proc = await asyncio.create_subprocess_exec(
                    '/System/Library/CoreServices/Menu Extras/User.menu/Contents/Resources/CGSession', '-suspend')
            elif command == "screenshot":
                import datetime, os
                filename = f"Screenshot_{datetime.datetime.now().strftime('%Y%m%d_%H%M%S')}.png"
                filepath = os.path.expanduser(f"~/Desktop/{filename}")
                proc = await asyncio.create_subprocess_exec('screencapture', '-x', filepath)
            else:
                print(f"Unknown system command: {command}")
                return False

            # Wait for process to finish
            await proc.wait()

            # Check exit status
            if proc.returncode == 0:
                if command == "screenshot":
                    print(f"Screenshot saved to {filepath}")
                return True
            else:
                print(f"System command '{command}' failed with exit code {proc.returncode}")
                return False

        elif system == "Windows":
            print("System commands not implemented for Windows yet.")
            return False
        elif system == "Linux":
            print("System commands not implemented for Linux yet.")
            return False

    except Exception as e:
        print(f"System command error: {e}")
        return False

# ------------------- CLIPBOARD -------------------

def Clipboard(action: str, text: str = "") -> Union[bool, str]:
    """Copy to or paste from clipboard on macOS."""
    try:
        system = platform.system()
        if system == "Darwin":
            if action == "copy":
                p = subprocess.Popen(['pbcopy'], stdin=subprocess.PIPE)
                p.communicate(input=text.encode())
                return True
            elif action == "paste":
                p = subprocess.Popen(['pbpaste'], stdout=subprocess.PIPE)
                out, _ = p.communicate()
                return out.decode()
        else:
            print("Clipboard operations only implemented for macOS.")
            return False
    except Exception as e:
        print(f"Clipboard error: {e}")
        return False

# ------------------- FILE EXPLORER -------------------

def OpenFileExplorer(path: str = None) -> bool:
    """Open Finder on macOS or File Explorer on other OS."""
    try:
        system = platform.system()
        if system == "Darwin":
            if path:
                subprocess.run(["open", path])
            else:
                subprocess.run(["open", "."])
        elif system == "Windows":
            subprocess.run(["explorer", path or "."])
        elif system == "Linux":
            subprocess.run(["xdg-open", path or "."])
        return True
    except Exception as e:
        print(f"OpenFileExplorer error: {e}")
        return False

# ------------------- AUTOMATION -------------------

# async def TranslateAndExecute(commands: List[str]) -> AsyncGenerator[Union[bool, str, None], None]:
#     tasks = []
#     for command in commands:
#         cmd = command.lower().strip()
#         if cmd.startswith("open"):
#             tasks.append(asyncio.to_thread(OpenApp, cmd.replace("open", "").strip()))
#         elif cmd.startswith("close"):
#             tasks.append(asyncio.to_thread(CloseApp, cmd.replace("close", "").strip()))
#         elif cmd.startswith("play"):
#             tasks.append(asyncio.to_thread(PlayYoutube, cmd.replace("play", "").strip()))
#         elif cmd.startswith("content"):
#             tasks.append(asyncio.to_thread(Content, cmd.replace("content", "").strip()))
#         elif cmd.startswith("google search"):
#             tasks.append(asyncio.to_thread(GoogleSearch, cmd.replace("google search", "").strip()))
#         elif cmd.startswith("youtube search"):
#             tasks.append(asyncio.to_thread(YoutubeSearch, cmd.replace("youtube search", "").strip()))
#         elif cmd.startswith("system"):
#             tasks.append(asyncio.to_thread(System, cmd.replace("system", "").strip()))
#         elif cmd.startswith("clipboard copy"):
#             text = cmd.replace("clipboard copy", "").strip()
#             tasks.append(asyncio.to_thread(Clipboard, "copy", text))
#         elif cmd.startswith("clipboard paste"):
#             tasks.append(asyncio.to_thread(Clipboard, "paste"))
#         elif cmd.startswith("open explorer"):
#             path = cmd.replace("open explorer", "").strip()
#             path = path if path else None
#             tasks.append(asyncio.to_thread(OpenFileExplorer, path))
#         else:
#             print(f"No function found for '{cmd}'")
#     results = await asyncio.gather(*tasks, return_exceptions=True)
#     for res in results:
#         if isinstance(res, Exception):
#             print(f"Task error: {res}")
#         yield res

async def TranslateAndExecute(commands: List[str]) -> AsyncGenerator[Union[str, None], None]:
        tasks = []
        task_names = []
        for command in commands:
            cmd = command.lower().strip()
            friendly_name = cmd  # You can customize display name here if needed
            
            if cmd.startswith("open"):
                tasks.append(asyncio.to_thread(OpenApp, cmd.replace("open", "").strip()))
                task_names.append(f"Open {cmd.replace('open', '').strip()}")
            elif cmd.startswith("close"):
                tasks.append(asyncio.to_thread(CloseApp, cmd.replace("close", "").strip()))
                task_names.append(f"Close {cmd.replace('close', '').strip()}")
            elif cmd.startswith("play"):
                tasks.append(asyncio.to_thread(PlayYoutube, cmd.replace("play", "").strip()))
                task_names.append(f"Play {cmd.replace('play', '').strip()}")
            elif cmd.startswith("content"):
                tasks.append(asyncio.to_thread(Content, cmd.replace("content", "").strip()))
                task_names.append(f"Generate Content for {cmd.replace('content', '').strip()}")
            elif cmd.startswith("google search"):
                tasks.append(asyncio.to_thread(GoogleSearch, cmd.replace("google search", "").strip()))
                task_names.append(f"Google Search {cmd.replace('google search', '').strip()}")
            elif cmd.startswith("youtube search"):
                tasks.append(asyncio.to_thread(YoutubeSearch, cmd.replace("youtube search", "").strip()))
                task_names.append(f"YouTube Search {cmd.replace('youtube search', '').strip()}")
            elif cmd.startswith("system"):
                tasks.append(asyncio.to_thread(System, cmd.replace("system", "").strip()))
                task_names.append(f"System Command {cmd.replace('system', '').strip()}")
            elif cmd.startswith("clipboard copy"):
                text = cmd.replace("clipboard copy", "").strip()
                tasks.append(asyncio.to_thread(Clipboard, "copy", text))
                task_names.append(f"Clipboard Copy")
            elif cmd.startswith("clipboard paste"):
                tasks.append(asyncio.to_thread(Clipboard, "paste"))
                task_names.append(f"Clipboard Paste")
            elif cmd.startswith("open explorer"):
                path = cmd.replace("open explorer", "").strip() or None
                tasks.append(asyncio.to_thread(OpenFileExplorer, path))
                task_names.append(f"Open File Explorer {path or ''}")
            else:
                print(f"No function found for '{cmd}'")
                continue
        
        results = await asyncio.gather(*tasks, return_exceptions=True)
        
        for name, res in zip(task_names, results):
            if isinstance(res, Exception):
                print(f"Task '{name}' failed with Exception: {res}")
                yield f"{name}: Failed with error."
            else:
                status_msg = "Succeeded" if res else "Failed"
                yield f"{name}: {status_msg}"

async def Automation(commands: List[str]) -> bool:
    async for status in TranslateAndExecute(commands):
        print(status)  # or handle status as needed (emit signal or log)
    return True

# async def Automation(commands: List[str]) -> bool:
#     async for _ in TranslateAndExecute(commands):
#         pass
#     return True
# async def Automation(commands: List[str]) -> bool:
#     # Collect all coroutine tasks from TranslateAndExecute generator
#     tasks = []
#     async for result in TranslateAndExecute(commands):
#         tasks.append(result)
#     # Wait for all tasks (already awaited inside TranslateAndExecute as to_thread)
#     # So we just return True here after completion
#     return True
# # ------------------- MAIN -------------------

if __name__ == "__main__":
    import asyncio
    # For testing purposes only
    asyncio.run(Automation([
        "open Safari",
        "google search AI Assistant",
        "play Despacito",
        "content Write a short poem about AI",
        "system volume_up",
        "system screenshot",
        "clipboard copy Hello from Jarvis!",
        "clipboard paste",
        "open explorer ~/Documents"
    ]))
