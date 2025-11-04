from groq import Groq
from json import load, dump
import datetime
from dotenv import dotenv_values

# Load environment variables
env_vars = dotenv_values(".env")
Username = env_vars.get("Username")
Assistantname = env_vars.get("Assistantname")
GroqAPIKey = env_vars.get("GroqAPIKey")

# Initialize Groq client
client = Groq(api_key=GroqAPIKey)

# Initialize system variables and chat history
messages = []
System = f"""Hello, I am {Username}, You are a very accurate and advanced AI chatbot named {Assistantname} which also has real-time up-to-date information from the internet.
*** Do not tell time until I ask, do not talk too much, just answer the question.***
*** Reply in only English, even if the question is in Hindi, reply in English.***
*** Do not provide notes in the output, just answer the question and never mention your training data. ***
"""

SystemChatbot = [
    {"role": "system", "content": System}
]

# Load chat history from file
try:
    with open(r"Data/Chatlog.json", "r") as f:
        messages = load(f)
except FileNotFoundError:
    with open(r"Data/Chatlog.json", "w") as f:
        dump([], f)

# Function to get real-time information
def RealtimeInformation():
    current_date_time = datetime.datetime.now()
    data = f"""Please use this real-time information if needed:
Day: {current_date_time.strftime('%A')}
Date: {current_date_time.strftime('%d')}
Month: {current_date_time.strftime('%B')}
Year: {current_date_time.strftime('%Y')}
Time: {current_date_time.strftime('%H:%M:%S')}."""
    return data

     
     #data += f"day:{day}\n date:{date}\n month:{month}\n year:{year}\n"
     #data += f"Time:{hour} hours:{minute} minutes:{second} seconds.\n "
     #eturn data

# Function to modify the answer formatting
def AnswerModifier(Answer):
    lines = Answer.split("\n")
    non_empty_lines = [line for line in lines if line.strip()]
    modified_answer = "\n".join(non_empty_lines)
    return modified_answer

# ChatBot function
def ChatBot(Query):
    try:
        global messages
        messages.append({"role": "user", "content": f"{Query}"})

        # Create chat completion
        completion = client.chat.completions.create(
            model="llama3-70b-8192",
            messages=SystemChatbot + [{"role": "system", "content": RealtimeInformation()}] + messages,
            max_tokens=1024,
            temperature=0.7,
            top_p=1,
            stream=True,
            stop=None
        )

        Answer = ""
        for chunk in completion:
          if chunk.choices[0].delta.content:
            Answer += chunk.choices[0].delta.content
            Answer=Answer.replace("<sr>","")
        
        messages.append({"role": "assistant", "content": Answer})

        # Save chat history to file
        with open(r"Data/Chatlog.json", "w") as f:
            dump(messages, f, indent=4)

        return AnswerModifier(Answer=Answer)

    except Exception as e:
        print(f"Error: {e}")
        with open(r"Data/Chatlog.json", "w") as f:
            dump(messages, f, indent=4)
        return ChatBot(Query)

# Main execution
if __name__ == "__main__":
    while True:
        user_input = input("Enter Your Question: ")
        print(ChatBot(user_input))