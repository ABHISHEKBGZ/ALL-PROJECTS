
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

# ------------------- ADDITIONAL FUNCTIONS -------------------

def GetBatteryHealth():
    """Get detailed battery health information on macOS"""
    try:
        result = subprocess.run(["system_profiler", "SPPowerDataType"], capture_output=True, text=True, check=True)
        battery_info = []
        capture = False
        for line in result.stdout.splitlines():
            if "Battery Information:" in line:
                capture = True
            if capture:
                battery_info.append(line.strip())
                if line.strip() == "":
                    break
        return "\n".join(battery_info)
    except subprocess.CalledProcessError:
        return "Could not retrieve battery health information."

def ListInstalledApplications():
    """List installed applications on macOS"""
    try:
        apps = []
        applications_paths = ["/Applications", os.path.expanduser("~/Applications")]
        for path in applications_paths:
            if os.path.exists(path):
                for item in os.listdir(path):
                    if item.endswith(".app"):
                        apps.append(item[:-4])  # Remove .app extension
        return apps
    except Exception as e:
        return f"Error listing applications: {e}"

def GetDiskUsage(path="/"):
    """Get disk usage statistics"""
    try:
        result = subprocess.run(["df", "-h", path], capture_output=True, text=True, check=True)
        return result.stdout
    except subprocess.CalledProcessError:
        return "Could not get disk usage information."

def GetCPUUsage():
    """Get current CPU usage percentage"""
    try:
        import psutil
        return f"CPU Usage: {psutil.cpu_percent(interval=1)}%"
    except ImportError:
        return "psutil module not installed."

def GetMemoryUsage():
    """Get current memory usage"""
    try:
        import psutil
        mem = psutil.virtual_memory()
        return f"Memory Usage: {mem.percent}% ({mem.used // (1024**2)}MB used of {mem.total // (1024**2)}MB)"
    except ImportError:
        return "psutil module not installed."

def GetNetworkInterfaces():
    """Get list of network interfaces"""
    try:
        result = subprocess.run(["ifconfig", "-l"], capture_output=True, text=True, check=True)
        return f"Network Interfaces: {result.stdout.strip()}"
    except subprocess.CalledProcessError:
        return "Could not get network interfaces."

def PingHost(host: str, count: int = 4):
    """Ping a host to check connectivity"""
    try:
        result = subprocess.run(["ping", "-c", str(count), host], capture_output=True, text=True, check=True)
        return result.stdout
    except subprocess.CalledProcessError:
        return f"Could not ping host: {host}"

def GetPublicIP():
    """Get public IP address"""
    try:
        result = subprocess.run(["curl", "-s", "https://api.ipify.org"], capture_output=True, text=True, check=True)
        return f"Public IP Address: {result.stdout.strip()}"
    except subprocess.CalledProcessError:
        return "Could not retrieve public IP address."

def RestartService(service_name: str):
    """Restart a macOS service using launchctl"""
    try:
        subprocess.run(["launchctl", "stop", service_name], check=True)
        subprocess.run(["launchctl", "start", service_name], check=True)
        return f"Service '{service_name}' restarted successfully."
    except subprocess.CalledProcessError:
        return f"Failed to restart service '{service_name}'."

def FlushDNSCache():
    """Flush DNS cache on macOS"""
    try:
        subprocess.run(["sudo", "killall", "-HUP", "mDNSResponder"], check=True)
        return "DNS cache flushed successfully."
    except subprocess.CalledProcessError:
        return "Failed to flush DNS cache."

def GetLoggedInUsers():
    """Get list of currently logged in users"""
    try:
        result = subprocess.run(["who"], capture_output=True, text=True, check=True)
        return result.stdout.strip()
    except subprocess.CalledProcessError:
        return "Could not retrieve logged in users."

def GetSystemUptime():
    """Get system uptime"""
    try:
        result = subprocess.run(["uptime"], capture_output=True, text=True, check=True)
        return result.stdout.strip()
    except subprocess.CalledProcessError:
        return "Could not retrieve system uptime."

def GetStartupItems():
    """List startup items on macOS"""
    try:
        result = subprocess.run(["osascript", "-e", 'tell application "System Events" to get the name of every login item'], capture_output=True, text=True, check=True)
        items = result.stdout.strip().split(", ")
        return items
    except subprocess.CalledProcessError:
        return "Could not retrieve startup items."

def EnableFirewall():
    """Enable macOS firewall"""
    try:
        subprocess.run(["sudo", "/usr/libexec/ApplicationFirewall/socketfilterfw", "--setglobalstate", "on"], check=True)
        return "Firewall enabled."
    except subprocess.CalledProcessError:
        return "Failed to enable firewall."

def DisableFirewall():
    """Disable macOS firewall"""
    try:
        subprocess.run(["sudo", "/usr/libexec/ApplicationFirewall/socketfilterfw", "--setglobalstate", "off"], check=True)
        return "Firewall disabled."
    except subprocess.CalledProcessError:
        return "Failed to disable firewall."

def GetFirewallStatus():
    """Get macOS firewall status"""
    try:
        result = subprocess.run(["/usr/libexec/ApplicationFirewall/socketfilterfw", "--getglobalstate"], capture_output=True, text=True, check=True)
        return result.stdout.strip()
    except subprocess.CalledProcessError:
        return "Could not retrieve firewall status."

# ------------------- MAIN -------------------

if __name__ == "__main__":
    # Example test for automation
    asyncio.run(Automation([
        "open Safari",
        "google search AI Assistant",
        "play Despacito",
        "content Write a short poem about AI"
    ]))