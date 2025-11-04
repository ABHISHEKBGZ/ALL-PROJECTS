import threading
import asyncio
import os
import logging
import queue
from Backend.RealtimeSearchEngine import FirstThread, SecondThread
from Backend.utility import ensure_directories, get_env_vars
from Backend.SpeechToText import cleanup_webdriver

# Configure logging
logging.basicConfig(
    filename='jarvis.log',
    level=logging.INFO,
    format='%(asctime)s - %(levelname)s - %(message)s'
)

class JarvisApp:
    def __init__(self):
        self.stop_event = threading.Event()
        self.task_queue = queue.Queue()
        self.config = None
        self.backend_thread = None

    def setup(self):
        """Initialize directories and environment variables."""
        ensure_directories()
        try:
            self.config = get_env_vars()
            logging.info(f"Starting {self.config['Assistantname']} AI Assistant...")
        except ValueError as e:
            logging.error(f"Configuration Error: {e}")
            raise

    def start_backend(self):
        """Start the backend thread with task queue and stop event."""
        self.backend_thread = threading.Thread(
            target=FirstThread,
            args=(self.stop_event, self.task_queue),
            daemon=True
        )
        self.backend_thread.start()

    def start_gui(self):
        """Run the GUI in the main thread."""
        SecondThread(self.stop_event, self.task_queue)

    def cleanup(self):
        """Perform cleanup operations."""
        self.stop_event.set()
        if self.backend_thread:
            self.backend_thread.join(timeout=2.0)
        try:
            cleanup_webdriver()
            logging.info("Webdriver cleaned up successfully.")
        except Exception as e:
            logging.error(f"Error during webdriver cleanup: {e}")
        logging.info("Jarvis application terminated.")

    def run(self):
        """Main entry point to run the application."""
        try:
            self.setup()
            self.start_backend()
            self.start_gui()
        except Exception as e:
            logging.error(f"Application Error: {e}")
            self.cleanup()
        finally:
            self.cleanup()

def main():
    app = JarvisApp()
    app.run()

if __name__ == "__main__":
    main()