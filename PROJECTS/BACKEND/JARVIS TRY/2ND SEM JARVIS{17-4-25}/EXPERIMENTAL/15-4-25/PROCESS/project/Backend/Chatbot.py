import asyncio
import json
import os
import logging
from rich.console import Console
from groq import Groq
from dotenv import dotenv_values

logging.basicConfig(filename="Data/Chatbot.log", level=logging.INFO, format="%(asctime)s - %(levelname)s - %(message)s")
console = Console()
env_vars = dotenv_values(".env")
Username = env_vars.get("Username", "User")
Assistantname = env_vars.get("Assistantname", "Jarvis")
GroqAPIKey = env_vars.get("GroqAPIKey")
os.makedirs("Data", exist_ok=True)
chatlog_path = os.path.join("Data", "ChatLog.json")

try:
    client = Groq(api_key=GroqAPIKey)
except Exception as e:
    console.print(f"[red]Error initializing Groq client: {e}[/red]")
    logging.error(f"Error initializing Groq client: {e}")
    exit(1)

messages = []
try:
    with open(chatlog_path, "r", encoding="utf-8") as f:
        messages = json.load(f)
except FileNotFoundError:
    with open(chatlog_path, "w", encoding="utf-8") as f:
        json.dump([], f)

SystemPrompt = f"You are {Assistantname}, a helpful AI for {Username}. Provide concise, accurate answers in English."

async def ChatBot(query):
    global messages
    try:
        messages.append({"role": "user", "content": query})
        messages = messages[-30:]  # Limit history

        completion = client.chat.completions.create(
            model="llama3-8b-8192",
            messages=[{"role": "system", "content": SystemPrompt}] + messages,
            max_tokens=512,
            temperature=0.7,
            stream=True
        )

        answer = ""
        for chunk in completion:
            if chunk.choices[0].delta.content:
                answer += chunk.choices[0].delta.content

        answer = answer.strip()
        messages.append({"role": "assistant", "content": answer})

        with open(chatlog_path, "w", encoding="utf-8") as f:
            json.dump(messages, f, indent=4)

        console.print(f"[green]{Assistantname}: {answer}[/green]")
        logging.info(f"Query: {query} | Response: {answer}")
        return answer
    except Exception as e:
        console.print(f"[red]Error in ChatBot: {e}[/red]")
        logging.error(f"Error in ChatBot: {e}")
        return "Sorry, I couldn't process that."