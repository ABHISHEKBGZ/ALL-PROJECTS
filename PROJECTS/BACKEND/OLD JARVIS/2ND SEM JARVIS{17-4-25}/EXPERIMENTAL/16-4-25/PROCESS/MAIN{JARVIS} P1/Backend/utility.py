# Backend/utils.py
import os
from dotenv import dotenv_values

# Load environment variables
env_vars = dotenv_values(".env")

# Required environment variables
REQUIRED_ENV_VARS = {
    "Username": "ABHISHEK SINGH",
    "Assistantname": "Jarvis",
    "GroqAPIKey":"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",
    "CohereAPIKey":"6hFIBqUG6sjZsrLnbWIU2jgg1hvrciBfu9OyHWpR",
    "HuggingFaceAPIKey":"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",
    "InputLanguage": "en-US",
    "AssistantVoice": "en-US-JennyNeural",
    "GroqModel": "llama3-70b-8192"
}

# Validate and get environment variables
def get_env_vars():
    config = {}
    for key, default in REQUIRED_ENV_VARS.items():
        value = env_vars.get(key, default)
        if value is None and default is None:
            raise ValueError(f"Missing required environment variable: {key}")
        config[key] = value
    return config

# Directory paths
BASE_DIR = os.getcwd()
TEMP_DIR = os.path.join(BASE_DIR, "Frontend", "Files")
GRAPHICS_DIR = os.path.join(BASE_DIR, "Frontend", "Graphics")
DATA_DIR = os.path.join(BASE_DIR, "Data")

# Ensure directories exist
def ensure_directories():
    os.makedirs(TEMP_DIR, exist_ok=True)
    os.makedirs(GRAPHICS_DIR, exist_ok=True)
    os.makedirs(DATA_DIR, exist_ok=True)

# File path utilities
def graphics_path(filename):
    path = os.path.join(GRAPHICS_DIR, filename)
    if not os.path.exists(path):
        raise FileNotFoundError(f"Graphics file not found: {path}")
    return path

def temp_path(filename):
    path = os.path.join(TEMP_DIR, filename)
    return path

def data_path(filename):
    path = os.path.join(DATA_DIR, filename)
    return path

# Text formatting utilities
def answer_modifier(answer):
    lines = answer.split('\n')
    non_empty_lines = [line for line in lines if line.strip()]
    return "\n".join(non_empty_lines)

def query_modifier(query):
    new_query = query.lower().strip()
    query_words = new_query.split()
    question_words = ["how", "what", "who", "where", "when", "why", "which", "whose", "whom", "can you", "what's", "where's", "how's"]
    
    if any(word in new_query for word in question_words):
        if query_words and query_words[-1][-1] in ['.', '?', '!']:
            new_query = new_query[:-1] + "?"
        else:
            new_query += "?"
    else:
        if query_words and query_words[-1][-1] in ['.', '?', '!']:
            new_query = new_query[:-1] + "."
        else:
            new_query += "."
    
    return new_query.capitalize()

# File I/O utilities
def set_file_content(filepath, content):
    try:
        with open(filepath, "w", encoding='utf-8') as file:
            file.write(content)
    except IOError as e:
        print(f"Error writing to {filepath}: {e}")

def get_file_content(filepath, default=""):
    try:
        with open(filepath, "r", encoding='utf-8') as file:
            return file.read()
    except FileNotFoundError:
        return default