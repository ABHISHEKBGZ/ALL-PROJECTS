# Backend/Chatbot.py
import os
import datetime
from dotenv import dotenv_values

try:
    from groq import Groq
except ImportError:
    Groq = None

from json import load, dump

# Load environment variables
env_vars = dotenv_values(".env")
Username = env_vars.get("Username", "User")
Assistantname = env_vars.get("Assistantname", "AI Assistant")
GroqAPIKey = env_vars.get("GroqAPIKey")
GroqModel = env_vars.get("GroqModel", "llama-3.3-70b-versatile")

# Initialize Groq client if available
client = Groq(api_key=GroqAPIKey) if GroqAPIKey and Groq else None

# Create Data folder if missing
os.makedirs("Data", exist_ok=True)
chatlog_path = os.path.join("Data", "Chatlog.json")

# Load chat history
try:
    with open(chatlog_path, "r", encoding="utf-8") as f:
        messages = load(f)
except (FileNotFoundError, ValueError):
    messages = []
    with open(chatlog_path, "w", encoding="utf-8") as f:
        dump(messages, f)

# System prompt
SystemPrompt = f"""
Hello, I am {Username}. You are an accurate AI chatbot named {Assistantname}.
- Do not talk too much, only answer the question.
- Reply in English, even if the question is in Hindi.
- Do not provide notes, just answer the question.
"""
SystemChatbot = [{"role": "system", "content": SystemPrompt}]

# ------------------- Helper functions -------------------

def RealtimeInformation():
    now = datetime.datetime.now()
    return f"""Please use this real-time information if needed:
Day: {now.strftime('%A')}
Date: {now.strftime('%d')}
Month: {now.strftime('%B')}
Year: {now.strftime('%Y')}
Time: {now.strftime('%H:%M:%S')}."""

def AnswerModifier(answer: str):
    return "\n".join([line for line in answer.split("\n") if line.strip()])

# ------------------- ChatBot function -------------------

def ChatBot(query: str) -> str:
    global messages
    if not client:
        # fallback placeholder
        return f"(ChatBot placeholder) Answer for: {query}"

    try:
        messages.append({"role": "user", "content": query})

        completion = client.chat.completions.create(
            model=GroqModel,
            messages=SystemChatbot + [{"role": "system", "content": RealtimeInformation()}] + messages,
            max_tokens=1024,
            temperature=0.7,
            top_p=1,
            stream=True,
        )

        answer = ""
        for chunk in completion:
            if chunk.choices[0].delta.content:
                answer += chunk.choices[0].delta.content.replace("<sr>", "")

        messages.append({"role": "assistant", "content": answer})

        # Save chat history
        with open(chatlog_path, "w", encoding="utf-8") as f:
            dump(messages, f, indent=4)

        return AnswerModifier(answer)

    except Exception as e:
        print(f"[red]Error in ChatBot: {e}[/red]")
        return "⚠️ Something went wrong. Please try again."

# ------------------- Test run -------------------

if __name__ == "__main__":
    while True:
        user_input = input("You: ")
        if user_input.lower() in ["exit", "quit"]:
            print("Goodbye 👋")
            break
        print(f"{Assistantname}: {ChatBot(user_input)}")
