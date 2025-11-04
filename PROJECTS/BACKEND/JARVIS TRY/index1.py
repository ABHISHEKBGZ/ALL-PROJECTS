import os
import queue
import sounddevice as sd
import vosk
import json
import pyttsx3
import noisereduce as nr
import numpy as np

# ========== SETTINGS ==========
MODEL_PATH = "models/vosk-model-small-en-in-0.4"  # download Vosk model and put here
HOTWORDS = ["hello", "ok google"]

# ========== INITIALIZATION ==========
if not os.path.exists(MODEL_PATH):
    print("❌ Model not found! Download from https://alphacephei.com/vosk/models and unzip to 'models/'")
    exit()

engine = pyttsx3.init()
engine.setProperty("rate", 170)

model = vosk.Model(MODEL_PATH)
q = queue.Queue()

# ========== SPEAK ==========
def speak(text):
    print("🗣️ Assistant:", text)
    engine.say(text)
    engine.runAndWait()

# ========== CALLBACK ==========
def callback(indata, frames, time, status):
    if status:
        print(status)
    # Noise reduction
    audio_data = indata[:, 0]
    reduced = nr.reduce_noise(y=audio_data, sr=16000)
    q.put(reduced)

# ========== LISTEN FUNCTION ==========
def listen():
    with sd.RawInputStream(samplerate=16000, blocksize=8000, dtype="int16",
                           channels=1, callback=lambda indata, frames, time, status: q.put(bytes(indata))):
        rec = vosk.KaldiRecognizer(model, 16000)
        while True:
            data = q.get()
            if rec.AcceptWaveform(data):
                result = json.loads(rec.Result())
                if "text" in result:
                    return result["text"]

# ========== MAIN ==========
def main():
    speak("Voice Assistant is ready.")
    while True:
        print("👂 Waiting for hotword...")
        text = listen()

        if any(hw in text.lower() for hw in HOTWORDS):
            speak("Yes, I am listening...")
            while True:
                command = listen()
                print("🎤 Command Heard:", command)

                if "hello" in command:
                    speak("Hello Abhishek, how are you?")
                    known = True
                elif "open youtube" in command or "youtube" in command:
                    speak("Opening YouTube...")
                    os.system("open https://youtube.com")
                    known = True
                elif "shutdown laptop" in command:
                    speak("Shutting down your laptop.")
                    os.system("shutdown -h now")
                    known = True
                elif "restart" in command:
                    speak("Restarting system.")
                    os.system("shutdown -r now")
                    known = True
                elif "wifi off" in command:
                    speak("Turning off WiFi.")
                    os.system("networksetup -setairportpower en0 off")
                    known = True
                elif "wifi on" in command:
                    speak("Turning on WiFi.")
                    os.system("networksetup -setairportpower en0 on")
                    known = True
                elif "increase volume" in command:
                    speak("Increasing volume.")
                    os.system("osascript -e 'set volume output volume (output volume of (get volume settings) + 10)'")
                    known = True
                elif "decrease volume" in command:
                    speak("Decreasing volume.")
                    os.system("osascript -e 'set volume output volume (output volume of (get volume settings) - 10)'")
                    known = True
                elif "play music" in command:
                    speak("Playing music.")
                    os.system("osascript -e 'tell application \"Music\" to play'")
                    known = True
                elif "pause music" in command:
                    speak("Pausing music.")
                    os.system("osascript -e 'tell application \"Music\" to pause'")
                    known = True
                elif "open safari" in command:
                    speak("Opening Safari.")
                    os.system("open -a Safari")
                    known = True
                elif "open finder" in command:
                    speak("Opening Finder.")
                    os.system("open -a Finder")
                    known = True
                elif "lock screen" in command:
                    speak("Locking the screen.")
                    os.system("pmset displaysleepnow")
                    known = True
                elif "show desktop" in command:
                    speak("Showing desktop.")
                    os.system("osascript -e 'tell application \"System Events\" to keystroke \"f11\"'")
                    known = True
                elif "create new folder" in command:
                    speak("Creating a new folder.")
                    os.system("mkdir ~/Desktop/NewFolder")  # Change path as needed
                    known = True
                elif "open terminal" in command:
                    speak("Opening Terminal.")
                    os.system("open -a Terminal")
                    known = True
                elif "take a screenshot" in command:
                    speak("Taking a screenshot.")
                    os.system("screencapture -x ~/Desktop/screenshot.png")  # Saves screenshot to Desktop
                    known = True
                elif "battery status" in command:
                    battery_info = os.popen("pmset -g batt").read()
                    speak(f"Current battery status: {battery_info}")
                    known = True
                elif "current date and time" in command:
                    now = datetime.datetime.now()
                    current_time = now.strftime("%Y-%m-%d %H:%M:%S")
                    speak(f"The current date and time is {current_time}.")
                    known = True
                elif "open notes" in command:
                    speak("Opening Notes.")
                    os.system("open -a Notes")
                    known = True
                elif "open calendar" in command:
                    speak("Opening Calendar.")
                    os.system("open -a Calendar")
                    known = True
                elif "open mail" in command:
                    speak("Opening Mail.")
                    os.system("open -a Mail")
                    known = True
                elif "open photos" in command:
                    speak("Opening Photos.")
                    os.system("open -a Photos")
                    known = True
                elif "open music" in command:
                    speak("Opening Music.")
                    os.system("open -a Music")
                    known = True
                elif "open messages" in command:
                    speak("Opening Messages.")
                    os.system("open -a Messages")
                    known = True
                elif "open system preferences" in command:
                    speak("Opening System Preferences.")
                    os.system("open -a 'System Preferences'")
                    known = True
                elif "empty trash" in command:
                    speak("Emptying the trash.")
                    os.system("osascript -e 'tell app \"Finder\" to empty trash'")
                    known = True
                elif "search for files" in command:
                    speak("What file are you looking for?")
                    # Here you can implement a follow-up command to search for files
                    known = True
                elif "open spotlight" in command:
                    speak("Opening Spotlight.")
                    os.system("osascript -e 'tell application \"System Events\" to keystroke \"space\" using command down'")
                    known = True
                elif "turn on do not disturb" in command:
                    speak("Turning on Do Not Disturb.")
                    os.system("osascript -e 'tell application \"System Events\" to tell process \"SystemUIServer\" to click menu bar item 1 of menu bar 1'")
                    known = True
                elif "turn off do not disturb" in command:
                    speak("Turning off Do Not Disturb.")
                    os.system("osascript -e 'tell application \"System Events\" to tell process \"SystemUIServer\" to click menu bar item 1 of menu bar 1'")
                    known = True
                elif "open dictionary" in command:
                    speak("Opening Dictionary.")
                    os.system("open -a Dictionary")
                    known = True
                elif "open calculator" in command:
                    speak("Opening Calculator.")
                    os.system("open -a Calculator")
                    known = True
                elif "open reminders" in command:
                    speak("Opening Reminders.")
                    os.system("open -a Reminders")
                    known = True
                elif "open activity monitor" in command:
                    speak("Opening Activity Monitor.")
                    os.system("open -a 'Activity Monitor'")
                    known = True
                elif "open system information" in command:
                    speak("Opening System Information.")
                    os.system("open -a 'System Information'")
                    known = True
                elif "open disk utility" in command:
                    speak("Opening Disk Utility.")
                    os.system("open -a 'Disk Utility'")
                    known = True
                elif "open network utility" in command:
                    speak("Opening Network Utility.")
                    os.system("open -a 'Network Utility'")
                    known = True
                elif "open font book" in command:
                    speak("Opening Font Book.")
                    os.system("open -a 'Font Book'")
                    known = True
                elif "open quicktime player" in command:
                    speak("Opening QuickTime Player.")
                    os.system("open -a 'QuickTime Player'")
                    known = True
                elif "open garageband" in command:
                    speak("Opening GarageBand.")
                    os.system("open -a 'GarageBand'")
                    known = True
                elif "open final cut pro" in command:
                    speak("Opening Final Cut Pro.")
                    os.system("open -a 'Final Cut Pro'")
                    known = True
                elif "open xcode" in command:
                    speak("Opening Xcode.")
                    os.system("open -a Xcode")
                    known = True
                elif "open visual studio code" in command:
                    speak("Opening Visual Studio Code.")
                    os.system("open -a 'Visual Studio Code'")
                    known = True
                elif "open slack" in command:
                    speak("Opening Slack.")
                    os.system("open -a Slack")
                    known = True
                elif "open zoom" in command:
                    speak("Opening Zoom.")
                    os.system("open -a Zoom")
                    known = True
                elif "open skype" in command:
                    speak("Opening Skype.")
                    os.system("open -a Skype")
                    known = True
                elif "open discord" in command:
                    speak("Opening Discord.")
                    os.system("open -a Discord")
                    known = True
                elif "open teams" in command:
                    speak("Opening Microsoft Teams.")
                    os.system("open -a 'Microsoft Teams'")
                    known = True
                elif "open adobe reader" in command:
                    speak("Opening Adobe Reader.")
                    os.system("open -a 'Adobe Acrobat Reader DC'")
                    known = True
                elif "open pdf expert" in command:
                    speak("Opening PDF Expert.")
                    os.system("open -a 'PDF Expert'")
                    known = True
                elif "open evernote" in command:
                    speak("Opening Evernote.")
                    os.system("open -a Evernote")
                    known = True
                elif "open trello" in command:
                    speak("Opening Trello.")
                    os.system("open -a Trello")
                    known = True
                elif "open notion" in command:
                    speak("Opening Notion.")
                    os.system("open -a Notion")
                    known = True
                elif "open spotify" in command:
                    speak("Opening Spotify.")
                    os.system("open -a Spotify")
                    known = True
                elif "open apple tv" in command:
                    speak("Opening Apple TV.")
                    os.system("open -a 'Apple TV'")
                    known = True
                elif "open itunes" in command:
                    speak("Opening iTunes.")
                    os.system("open -a iTunes")
                    known = True
                elif "open apple music" in command:
                    speak("Opening Apple Music.")
                    os.system("open -a 'Music'")
                    known = True
                elif "open apple books" in command:
                    speak("Opening Apple Books.")
                    os.system("open -a 'Books'")
                    known = True
                elif "open maps" in command:
                    speak("Opening Maps.")
                    os.system("open -a Maps")
                    known = True
                elif "open weather" in command:
                    speak("Opening Weather.")
                    os.system("open -a Weather")
                    known = True
                elif "open stocks" in command:
                    speak("Opening Stocks.")
                    os.system("open -a Stocks")
                    known = True
                elif "open news" in command:
                    speak("Opening News.")
                    os.system("open -a News")
                    known = True
                elif "open podcasts" in command:
                    speak("Opening Podcasts.")
                    os.system("open -a Podcasts")
                    known = True
                elif "open voice memos" in command:
                    speak("Opening Voice Memos.")
                    os.system("open -a 'Voice Memos'")
                    known = True
                elif "open home" in command:
                    speak("Opening Home.")
                    os.system("open -a Home")
                    known = True
                elif "open shortcuts" in command:
                    speak("Opening Shortcuts.")
                    os.system("open -a Shortcuts")
                    known = True
                elif "open accessibility" in command:
                    speak("Opening Accessibility.")
                    os.system("open -a Accessibility")
                    known = True
                elif "open parental controls" in command:
                    speak("Opening Parental Controls.")
                    os.system("open -a 'Parental Controls'")
                    known = True
                elif "open screen time" in command:
                    speak("Opening Screen Time.")
                    os.system("open -a 'Screen Time'")
                    known = True
                elif "open security and privacy" in command:
                    speak("Opening Security and Privacy.")
                    os.system("open -a 'Security and Privacy'")
                    known = True
                elif "open sharing" in command:
                    speak("Opening Sharing.")
                    os.system("open -a Sharing")
                    known = True
                elif "open network" in command:
                    speak("Opening Network.")
                    os.system("open -a Network")
                    known = True
                elif "open bluetooth" in command:
                    speak("Opening Bluetooth.")
                    os.system("open -a Bluetooth")
                    known = True
                elif "open sound" in command:
                    speak("Opening Sound.")
                    os.system("open -a Sound")
                    known = True
                elif "open displays" in command:
                    speak("Opening Displays.")
                    os.system("open -a Displays")
                    known = True
                elif "open battery" in command:
                    speak("Opening Battery.")
                    os.system("open -a Battery")
                    known = True
                elif "open energy saver" in command:
                    speak("Opening Energy Saver.")
                    os.system("open -a 'Energy Saver'")
                    known = True
                elif "open keyboard" in command:
                    speak("Opening Keyboard.")
                    os.system("open -a Keyboard")
                    known = True
                elif "open trackpad" in command:
                    speak("Opening Trackpad.")
                    os.system("open -a Trackpad")
                    known = True
                elif "open mouse" in command:
                    speak("Opening Mouse.")
                    os.system("open -a Mouse")
                    known = True
                elif "open printers and scanners" in command:
                    speak("Opening Printers and Scanners.")
                    os.system("open -a 'Printers & Scanners'")
                    known = True
                elif "open sound effects" in command:
                    speak("Opening Sound Effects.")
                    os.system("open -a 'Sound Effects'")
                    known = True
                elif "open speech" in command:
                    speak("Opening Speech.")
                    os.system("open -a Speech")
                    known = True
                elif "open dictation" in command:
                    speak("Opening Dictation.")
                    os.system("open -a Dictation")
                    known = True
                elif "open accessibility options" in command:
                    speak("Opening Accessibility Options.")
                    os.system("open -a 'Accessibility Options'")
                    known = True
                elif "open color filters" in command:
                    speak("Opening Color Filters.")
                    os.system("open -a 'Color Filters'")
                    known = True
                elif "open voiceover" in command:
                    speak("Opening VoiceOver.")
                    os.system("open -a VoiceOver")
                    known = True
                elif "open contrast" in command:
                    speak("Opening Contrast.")
                    os.system("open -a Contrast")
                    known = True
                elif "open display settings" in command:
                    speak("Opening Display Settings.")
                    os.system("open -a 'Display Settings'")
                    known = True
                elif "open night shift" in command:
                    speak("Opening Night Shift.")
                    os.system("open -a 'Night Shift'")
                    known = True
                elif "open dark mode" in command:
                    speak("Opening Dark Mode.")
                    os.system("open -a 'Dark Mode'")
                    known = True
                elif "open light mode" in command:
                    speak("Opening Light Mode.")
                    os.system("open -a 'Light Mode'")
                    known = True
                elif "open display mirroring" in command:
                    speak("Opening Display Mirroring.")
                    os.system("open -a 'Display Mirroring'")
                    known = True
                elif "open display arrangement" in command:
                    speak("Opening Display Arrangement.")
                    os.system("open -a 'Display Arrangement'")
                    known = True
                elif "open display resolution" in command:
                    speak("Opening Display Resolution.")
                    os.system("open -a 'Display Resolution'")
                    known = True
                elif "open display rotation" in command:
                    speak("Opening Display Rotation.")
                    os.system("open -a 'Display Rotation'")
                    known = True
                elif "open display brightness" in command:
                    speak("Opening Display Brightness.")
                    os.system("open -a 'Display Brightness'")
                    known = True
                elif "open display color" in command:
                    speak("Opening Display Color.")
                    os.system("open -a 'Display Color'")
                    known = True
                if "stop" in command or "exit" in command:
                    speak("Goodbye! 👋")
                    return
                elif "time" in command:
                    import datetime
                    now = datetime.datetime.now().strftime("%H:%M:%S")
                    speak(f"The current time is {now}")
                elif "your name" in command:
                    speak("I am your Python voice assistant.")
                elif "weather" in command:
                    speak("Sorry, I cannot fetch live weather right now.")
                elif command.strip() == "":
                    continue
                else:
                    speak("You said: " + command)

if __name__ == "__main__":
    main()
