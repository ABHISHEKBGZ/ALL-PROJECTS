from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.chrome.service import Service
from selenium.webdriver.chrome.options import Options
from webdriver_manager.chrome import ChromeDriverManager
from dotenv import dotenv_values
import os
import mtranslate as mt
import time
import atexit

# ---------------- CONFIG ----------------
env_vars = dotenv_values(".env")
InputLanguage = env_vars.get("InputLanguage", "en-US")

# Paths
current_dir = os.getcwd()
DATA_DIR = os.path.join(current_dir, "Data")
FILES_DIR = os.path.join(current_dir, "Frontend", "Files")
os.makedirs(DATA_DIR, exist_ok=True)
os.makedirs(FILES_DIR, exist_ok=True)

VOICE_HTML_FILE = os.path.join(DATA_DIR, "Voice.html")

# ---------------- HTML SETUP ----------------
HtmlCode = f'''<!DOCTYPE html>
<html lang="en">
<head>
    <title>Speech Recognition</title>
</head>
<body>
    <button id="start" onclick="startRecognition()">Start Recognition</button>
    <button id="end" onclick="stopRecognition()">Stop Recognition</button>
    <p id="output"></p>
    <script>
        const output = document.getElementById('output');
        let recognition = null;

        function startRecognition() {{
            if (recognition) {{
                recognition.stop();
                recognition = null;
            }}
            recognition = new (window.SpeechRecognition || window.webkitSpeechRecognition)();
            recognition.lang = '{InputLanguage}';
            recognition.continuous = true;

            recognition.onresult = function(event) {{
                const transcript = event.results[event.results.length - 1][0].transcript;
                output.textContent = transcript;
            }};

            recognition.onend = function() {{
                console.log("Recognition ended.");
            }};
            recognition.start();
        }}

        function stopRecognition() {{
            if (recognition) {{
                recognition.stop();
                recognition = null;
            }}
        }}
    </script>
</body>
</html>'''

with open(VOICE_HTML_FILE, "w", encoding="utf-8") as f:
    f.write(HtmlCode)

# ---------------- SELENIUM SETUP ----------------
chrome_options = Options()
chrome_options.add_argument("--use-fake-ui-for-media-stream")
chrome_options.add_argument("--use-fake-device-for-media-stream")
# chrome_options.add_argument("--headless=new")  # Uncomment to enable headless mode
chrome_options.add_argument("--disable-gpu")
chrome_options.add_argument("--no-sandbox")
chrome_options.add_argument(f"user-agent=Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/89.0.4389.82 Safari/537.36")

service = Service(ChromeDriverManager().install())
driver = webdriver.Chrome(service=service, options=chrome_options)

atexit.register(driver.quit)  # Ensure driver quits on exit

# ---------------- HELPER FUNCTIONS ----------------
def SetAssistantStatus(Status: str):
    """Update assistant status file."""
    status_file = os.path.join(FILES_DIR, "Status.data")
    with open(status_file, "w", encoding="utf-8") as file:
        file.write(Status)

def QueryModifier(query: str) -> str:
    """Format query with proper punctuation and capitalization."""
    query = query.strip()
    question_words = ["how", "what", "who", "where", "when", "why", "which", "whose", "whom",
                      "can you", "what's", "where's", "how's"]

    if any(word in query.lower() for word in question_words):
        if not query.endswith("?"):
            query = query.rstrip(".!?") + "?"
    else:
        if not query.endswith("."):
            query = query.rstrip(".!?") + "."

    return query[0].upper() + query[1:]

def UniversalTranslator(Text: str) -> str:
    """Translate text to English."""
    try:
        translated = mt.translate(Text, "en", "auto")
        return translated[0].upper() + translated[1:]
    except Exception as e:
        print(f"[Translation Error] {e}")
        return Text

# ---------------- SPEECH RECOGNITION ----------------
def SpeechRecognition(timeout=15) -> str:
    """
    Capture speech input via Selenium-controlled HTML page.
    Waits up to `timeout` seconds for speech input.
    """
    driver.get(f"file://{VOICE_HTML_FILE}")
    driver.find_element(By.ID, "start").click()

    start_time = time.time()
    while True:
        try:
            text = driver.find_element(By.ID, "output").text.strip()
            if text:
                driver.find_element(By.ID, "end").click()
                if InputLanguage.lower().startswith("en"):
                    return QueryModifier(text)
                else:
                    SetAssistantStatus("Translating ...")
                    return QueryModifier(UniversalTranslator(text))
        except Exception as e:
            print(f"[Error] {e}")
        if time.time() - start_time > timeout:
            print("[Warning] Speech recognition timed out.")
            try:
                driver.find_element(By.ID, "end").click()
            except Exception:
                pass
            return ""
        time.sleep(0.3)

# ---------------- MAIN EXECUTION ----------------
if __name__ == "__main__":
    print("[Info] Starting Speech Recognition...")
    try:
        while True:
            recognized_text = SpeechRecognition()
            if recognized_text:
                print(f"Recognized: {recognized_text}")
            else:
                print("No speech recognized.")
    except KeyboardInterrupt:
        print("[Info] Exiting Speech Recognition...")
        driver.quit()
