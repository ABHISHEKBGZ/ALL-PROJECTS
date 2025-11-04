import threading
import sys
import os
from Backend.RealtimeSearchEngine import FirstThread, SecondThread
# from Backend.utility import ensure_directories, get_env_vars
from Backend.utility import (
    ensure_directories,
    TempDirectoryPath,
    GraphicsDirectoryPath,  # <- this is correct now
    SetAssistantStatus,
    GetAssistantStatus,
    SetMicrophoneStatus,
    GetMicrophoneStatus,
    ShowTextToScreen,
    AnswerModifier,
    QueryModifier,
    run_in_thread,
    get_env_vars,
    GraphicalUserInterface
)



# config = get_env_vars()
# print(config["Username"], config["Assistantname"])

def main():
    # -------------------------------
    # 1️⃣ Ensure required directories exist
    # -------------------------------
    ensure_directories()
    print("✅ All required directories are present.")

    # -------------------------------
    # 2️⃣ Load and validate environment variables
    # -------------------------------
    try:
        config = get_env_vars()
        assistant_name = config.get("Assistantname", "Assistant")
        username = config.get("Username", "User")
        print(f"🚀 Starting {assistant_name} AI Assistant for {username}...")
    except ValueError as e:
        print(f"❌ Configuration Error: {e}")
        sys.exit(1)

    # -------------------------------
    # 3️⃣ Start background thread (Realtime Search / Listener)
    # -------------------------------
    thread1 = threading.Thread(target=FirstThread, daemon=True, name="RealtimeThread")
    thread1.start()
    print("🎤 FirstThread started successfully: listening for input...")

    # -------------------------------
    # 4️⃣ Start GUI in main thread
    # -------------------------------
    print("⚡ Launching GUI / SecondThread ...")
    try:
        SecondThread()  # GUI must run in main thread
    except Exception as e:
        print(f"❌ GUI Error: {e}")
        sys.exit(1)

if __name__ == "__main__":
    main()
