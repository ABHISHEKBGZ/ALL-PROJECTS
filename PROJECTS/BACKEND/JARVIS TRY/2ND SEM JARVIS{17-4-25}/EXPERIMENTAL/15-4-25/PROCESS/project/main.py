from Backend.GUI import GraphicalUserInterface
import logging

logging.basicConfig(filename="Data/main.log", level=logging.INFO, format="%(asctime)s - %(levelname)s - %(message)s")

if __name__ == "__main__":
    logging.info("Starting Jarvis AI assistant")
    GraphicalUserInterface()
    logging.info("Jarvis AI assistant terminated")