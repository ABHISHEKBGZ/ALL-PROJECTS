import requests
import os

# Replace with your actual keys or read from environment
GROQ_API_KEY = os.getenv("GroqAPIKey", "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")
COHERE_API_KEY = os.getenv("CohereAPIKey", "glYlIbUj8PzfBYI4ZZJxEptc9s4vuDwDgI2vfcyu")


AssistantName = "Jarvis"

def ChatBot(query: str) -> str:
    """
    Sends a query to Groq first, then Cohere as fallback.
    Returns the assistant's response as a string.
    """
    # --- Groq API Call ---
    try:
        url = "https://api.groq.com/openai/v1/chat/completions"
        headers = {
            "Authorization": f"Bearer {GROQ_API_KEY}",
            "Content-Type": "application/json"
        }
        payload = {
            "model": "llama-3.1-8b-instant",
            "messages": [
                {"role": "system", "content": f"You are {AssistantName}, an AI assistant."},
                {"role": "user", "content": query}
            ]
        }
        r = requests.post(url, headers=headers, json=payload, timeout=20)
        r.raise_for_status()  # raise exception if status code >= 400
        response = r.json()
        answer = response["choices"][0]["message"]["content"].strip()
        return answer
    except requests.exceptions.RequestException as e:
        print("[Groq Error]", e)
    except Exception as e:
        print("[Groq Exception]", e)

    # --- Cohere API Call (Fallback) ---
    try:
        url = "https://api.cohere.ai/v1/chat"
        headers = {
            "Authorization": f"Bearer {COHERE_API_KEY}",
            "Content-Type": "application/json"
        }
        payload = {
            "model": "command-r-plus",
            "messages": [
                {"role": "user", "content": query}
            ]
        }
        r = requests.post(url, headers=headers, json=payload, timeout=20)
        r.raise_for_status()
        response = r.json()
        answer = response.get("text") or response.get("message") or "(No response)"
        return answer.strip()
    except requests.exceptions.RequestException as e:
        print("[Cohere Error]", e)
    except Exception as e:
        print("[Cohere Exception]", e)

    # --- If both fail ---
    return "(Error) Unable to fetch response."
