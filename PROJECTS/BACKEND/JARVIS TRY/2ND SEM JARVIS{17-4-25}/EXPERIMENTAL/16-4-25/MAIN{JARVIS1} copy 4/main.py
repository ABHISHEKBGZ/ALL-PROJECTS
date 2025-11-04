import threading
import asyncio
import os
from Backend.RealtimeSearchEngine import FirstThread, SecondThread
from Backend.utility import ensure_directories, get_env_vars

def main():
    # Ensure all required directories exist
    ensure_directories()
    
    # Validate environment variables
    try:
        config = get_env_vars()
        print(f"Starting {config['Assistantname']} AI Assistant...")
    except ValueError as e:
        print(f"Configuration Error: {e}")
        return
    
    # Start the two main threads
    thread1 = threading.Thread(target=FirstThread, daemon=True)
    thread1.start()
    
    # Run the GUI in the main thread
    SecondThread()

if __name__ == "__main__":
    main()
