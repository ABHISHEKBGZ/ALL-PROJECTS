import os
import threading
from dotenv import dotenv_values


# ---------------------------
# Directory Management
# ---------------------------
def ensure_directories():
    """Ensure essential project directories exist."""
    folders = [
        "logs",
        "cache",
        "output",
        "Data",
        "Frontend/Files",
        "Frontend/Graphics"
    ]
    for folder in folders:
        os.makedirs(folder, exist_ok=True)

def TempDirectoryPath(filename: str) -> str:
    """Return path inside Frontend/Files, ensuring directories exist."""
    ensure_directories()
    return os.path.join("Frontend", "Files", filename)

def GraphicsDirectoryPath(filename: str) -> str:
    """Return path inside Frontend/Graphics, ensuring directories exist."""
    ensure_directories()
    return os.path.join("Frontend", "Graphics", filename)

# ---------------------------
# Status Management
# ---------------------------
_ASSISTANT_STATUS: str = "Available..."
_MIC_STATUS: str = "False"

def SetAssistantStatus(status: str) -> None:
    global _ASSISTANT_STATUS
    _ASSISTANT_STATUS = status

def GetAssistantStatus() -> str:
    return _ASSISTANT_STATUS

def SetMicrophoneStatus(status: str) -> None:
    global _MIC_STATUS
    _MIC_STATUS = status

def GetMicrophoneStatus() -> str:
    return _MIC_STATUS

# ---------------------------
# Screen & Text Helpers
# ---------------------------
def ShowTextToScreen(text: str) -> None:
    """Write text to temporary response file for GUI or logging."""
    path = TempDirectoryPath("Responses.data")
    with open(path, "w", encoding="utf-8") as f:
        f.write(text)

def AnswerModifier(text: str) -> str:
    """Modify or format assistant answers (placeholder)."""
    return text

def QueryModifier(text: str) -> str:
    """Preprocess or modify user query (placeholder)."""
    return text

# ---------------------------
# Threaded Execution Helper
# ---------------------------
def run_in_thread(fn, *args, daemon: bool = True, callback=None) -> threading.Thread:
    """Run a function in a background thread with optional callback."""
    def worker():
        try:
            result = fn(*args)
            if callback:
                callback(result)
        except Exception as e:
            print("[Background error]:", e)

    t = threading.Thread(target=worker, daemon=daemon)
    t.start()
    return t

# ---------------------------
# GUI Launcher
# ---------------------------
def GraphicalUserInterface():
    import sys
    from PyQt5.QtWidgets import QApplication
    from Frontend.AssistantGUI import AssistantGUI  # Ensure this file exists

    app = QApplication(sys.argv)
    gui = AssistantGUI()
    gui.show()
    sys.exit(app.exec())
# ---------------------------
# Environment Variable Loader
# ---------------------------
def get_env_vars():
    env = dotenv_values(".env")
    required_keys = [
        "Username", "Assistantname",
        "GroqAPIKey", "CohereAPIKey", "HuggingFaceAPIKey",
        "AssistantVoice", "InputLanguage"
    ]
    missing = [key for key in required_keys if key not in env]
    if missing:
        raise ValueError(f"Missing required environment variables: {', '.join(missing)}")
    return env


