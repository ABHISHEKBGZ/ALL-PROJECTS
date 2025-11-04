# Backend/Model.py
import cohere
from rich import print
from dotenv import dotenv_values

# ---------------- CONFIG ----------------
env_vars = dotenv_values(".env")
CohereAPIKey = env_vars.get("CohereAPIKey")
if not CohereAPIKey:
    raise ValueError("Missing CohereAPIKey in .env file")

# Initialize Cohere client
co = cohere.Client(api_key=CohereAPIKey)

# ---------------- FUNCTION CATEGORIES ----------------
FUNC_CATEGORIES = [
    "exit", "general", "realtime", "open", "close", "play", 
    "generate image", "system", "content", "google search", 
    "youtube search", "reminder"
]

# Preamble to guide the AI for classification
PREAMBLE = """
You are a Decision-Making Model (Layer 1) for Jarvis. Classify each user query into one or more tasks.
Rules:
- 'general (query)' → answerable without realtime info.
- 'realtime (query)' → requires up-to-date info.
- 'open (app)' → open an app/website.
- 'close (app)' → close an app/website.
- 'play (song)' → play a song.
- 'generate image (prompt)' → request image generation.
- 'reminder (datetime + message)' → set a reminder.
- 'system (task)' → system-level tasks like mute, volume.
- 'content (topic)' → request to generate content.
- 'google search (topic)' → Google search request.
- 'youtube search (topic)' → YouTube search request.
- If multiple tasks, separate by commas.
- If unclear → default to 'general (query)'.
- Goodbye → 'exit'.
"""

# ---------------- SAMPLE CHAT HISTORY ----------------
ChatHistory = [
    {"role": "user", "message": "How Are You?"},
    {"role": "assistant", "message": "general How Are You?"},
    {"role": "user", "message": "Do You Like Pizza?"},
    {"role": "assistant", "message": "general Do You Like Pizza?"},
    {"role": "user", "message": "open chrome and tell me about mahatma gandhi."},
    {"role": "assistant", "message": "open chrome, general tell me about mahatma gandhi."},
    {"role": "user", "message": "open chrome and firefox"},
    {"role": "assistant", "message": "open chrome, open firefox"},
    {"role": "user", "message": "what is today's date and remind me that i have an important topic study on 5th"},
    {"role": "assistant", "message": "general what is today's date, reminder 5th study"},
    {"role": "user", "message": "Chat with me"},
    {"role": "assistant", "message": "general Chat with me"}
]

# ---------------- DECISION-MAKING FUNCTION ----------------
def FirstLayerDMM(prompt: str):
    """
    Classifies a user query into one or more function categories.
    Returns a list of tasks like ['general query', 'open chrome'].
    """
    try:
        stream = co.chat_stream(
            model="command-r-plus",
            message=prompt,
            temperature=0.3,
            chat_history=ChatHistory,
            preamble=PREAMBLE
        )
    except Exception as e:
        print(f"[bold red]API call failed:[/bold red] {e}")
        return [f"general {prompt}"]  # Fallback

    response_text = ""
    for event in stream:
        if event.event_type == "text-generation":
            response_text += event.text

    # Clean and split response
    response_text = response_text.strip().replace("\n", "")
    tasks = [t.strip() for t in response_text.split(",") if t.strip()]

    # Filter only valid functions
    filtered_tasks = []
    for task in tasks:
        for func in FUNC_CATEGORIES:
            if task.lower().startswith(func):
                filtered_tasks.append(task)
                break

    if not filtered_tasks:
        return [f"general {prompt}"]  # fallback

    return filtered_tasks

# ---------------- TEST ----------------
if __name__ == "__main__":
    print("[bold green]Jarvis Decision-Making Model is ready![/bold green]")
    while True:
        user_input = input(">>> ").strip()
        if user_input.lower() in ["exit", "quit"]:
            print("[bold blue]Goodbye![/bold blue]")
            break
        result = FirstLayerDMM(user_input)
        print(f"[cyan]Classified tasks:[/cyan] {result}")
