import asyncio
import webbrowser
import subprocess
import os
import logging
from rich.console import Console
from dotenv import dotenv_values

logging.basicConfig(filename="Data/Automation.log", level=logging.INFO, format="%(asctime)s - %(levelname)s - %(message)s")
console = Console()
env_vars = dotenv_values(".env")
DefaultBrowser = env_vars.get("DefaultBrowser", "safari")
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

async def OpenApplication(app_name):
    try:
        app_name = app_name.lower().strip()
        if app_name in ["facebook", "telegram", "youtube"]:
            url = f"https://www.{app_name}.com"
            webbrowser.get(DefaultBrowser).open(url)
        else:
            subprocess.run(["open", "-a", app_name], check=True)
        console.print(f"[green]Opened {app_name}[/green]")
        logging.info(f"Opened {app_name}")
        return True
    except Exception as e:
        console.print(f"[red]Error opening {app_name}: {e}[/red]")
        logging.error(f"Error opening {app_name}: {e}")
        return False

async def CloseApplication(app_name):
    try:
        subprocess.run(["pkill", "-f", app_name], check=True)
        console.print(f"[green]Closed {app_name}[/green]")
        logging.info(f"Closed {app_name}")
        return True
    except Exception as e:
        console.print(f"[red]Error closing {app_name}: {e}[/red]")
        logging.error(f"Error closing {app_name}: {e}")
        return False

async def SystemTask(task):
    try:
        if task == "mute":
            subprocess.run(["osascript", "-e", "set volume output muted true"], check=True)
        elif task == "unmute":
            subprocess.run(["osascript", "-e", "set volume output muted false"], check=True)
        elif task == "volume up":
            subprocess.run(["osascript", "-e", "set volume output volume (output volume of (get volume settings) + 10)"], check=True)
        elif task == "volume down":
            subprocess.run(["osascript", "-e", "set volume output volume (output volume of (get volume settings) - 10)"], check=True)
        console.print(f"[green]Executed system task: {task}[/green]")
        logging.info(f"Executed system task: {task}")
        return True
    except Exception as e:
        console.print(f"[red]Error executing {task}: {e}[/red]")
        logging.error(f"Error executing {task}: {e}")
        return False

async def Automation(decision_list):
    SetAssistantStatus("Executing Tasks...")
    for decision in decision_list:
        try:
            if decision.startswith("open"):
                await OpenApplication(" ".join(decision.split()[1:]))
            elif decision.startswith("close"):
                await CloseApplication(" ".join(decision.split()[1:]))
            elif decision.startswith("system"):
                await SystemTask(" ".join(decision.split()[1:]))
        except Exception as e:
            console.print(f"[red]Error processing {decision}: {e}[/red]")
            logging.error(f"Error processing {decision}: {e}")
    SetAssistantStatus("Available...")