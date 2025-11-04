import os
import requests

GROQ_API_KEY = os.getenv("GroqAPIKey", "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")
COHERE_API_KEY = os.getenv("CohereAPIKey", "glYlIbUj8PzfBYI4ZZJxEptc9s4vuDwDgI2vfcyu")

# ---------------- Groq Chatbot ----------------
def ChatBot(query: str):
    responses = {
        "hello": "Hello! How can I assist you?",
        "who are you": "I am your Jarvis AI Assistant.",
        "what is ai": "AI means Artificial Intelligence, the ability of machines to mimic human intelligence."
    }
    for key in responses:
        if key in query.lower():
            return responses[key]
    return "Sorry, I don’t know that yet."

def groq_chat(query, chat_history=None):
    try:
        headers = {"Authorization": f"Bearer {GROQ_API_KEY}"}
        data = {
            "messages": [
                {"role": "user", "content": query}
            ],
            "model": "mixtral-8x7b-32768"  # free Groq model
        }
        r = requests.post("https://api.groq.com/openai/v1/chat/completions", 
                          headers=headers, json=data, timeout=30)
        r.raise_for_status()
        return r.json()["choices"][0]["message"]["content"]
    except Exception as e:
        print("[Groq Error]", e)
        return None

# ---------------- Cohere Chatbot ----------------
def cohere_chat(query, chat_history=None):
    try:
        headers = {"Authorization": f"Bearer {COHERE_API_KEY}", "Content-Type": "application/json"}
        data = {
            "model": "command-r-plus", 
            "messages": [{"role": "user", "content": query}]
        }
        r = requests.post("https://api.cohere.ai/v1/chat", 
                          headers=headers, json=data, timeout=30)
        r.raise_for_status()
        return r.json()["message"]["content"][0]["text"]
    except Exception as e:
        print("[Cohere Error]", e)
        return None

# ---------------- Main ChatBot ----------------
def ChatBot(query: str, chat_history: list = None):
    """
    Unified Chatbot – tries Groq → Cohere → Dummy response
    """
    if not query:
        return "Please ask me something."

    # Try Groq first
    reply = groq_chat(query, chat_history)
    if reply:
        return reply.strip()

    # Then Cohere
    reply = cohere_chat(query, chat_history)
    if reply:
        return reply.strip()

    # Offline fallback
    return f"(Offline mode) You said: {query}"
