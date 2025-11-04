# Backend/ImageGeneration.py
import asyncio
from random import randint
from PIL import Image
import requests
import os
from time import sleep
from dotenv import dotenv_values

# ---------------- CONFIG ----------------
env_vars = dotenv_values(".env")
API_KEY = env_vars.get("HuggingFaceAPIKey")
if not API_KEY:
    raise ValueError("Missing HuggingFaceAPIKey in .env file")

API_URL = "https://api-inference.huggingface.co/models/stabilityai/stable-diffusion-xl-base-1.0"
HEADERS = {"Authorization": f"Bearer {API_KEY}"}

DATA_DIR = os.path.join("Data", "Images")
os.makedirs(DATA_DIR, exist_ok=True)

FILES_DIR = os.path.join("Frontend", "Files")
os.makedirs(FILES_DIR, exist_ok=True)

# ---------------- IMAGE VIEWER ----------------
def open_images(prompt: str):
    """Open generated images in default viewer."""
    prompt_safe = prompt.replace(" ", "_")
    for i in range(1, 5):
        image_path = os.path.join(DATA_DIR, f"{prompt_safe}_{i}.jpg")
        try:
            img = Image.open(image_path)
            print(f"Opening image: {image_path}")
            img.show()
            sleep(1)  # Delay to prevent flooding Preview on macOS
        except IOError:
            print(f"[Warning] Unable to open {image_path}")

# ---------------- API CALL ----------------
async def query(payload: dict):
    """Send request to Hugging Face API asynchronously."""
    try:
        response = await asyncio.to_thread(requests.post, API_URL, headers=HEADERS, json=payload)
        if response.headers.get("content-type") == "application/json":
            print("[API Error]", response.json())
            return None
        return response.content
    except Exception as e:
        print(f"[Error] API request failed: {e}")
        return None

# ---------------- IMAGE GENERATOR ----------------
async def generate_images(prompt: str):
    """Generate 4 images for a given prompt."""
    tasks = []
    for _ in range(4):
        payload = {
            "inputs": f"{prompt}, 4K, ultra high detail, seed={randint(0, 1000000)}"
        }
        tasks.append(asyncio.create_task(query(payload)))

    results = await asyncio.gather(*tasks)

    saved_files = []
    for i, img_bytes in enumerate(results):
        if img_bytes:
            file_path = os.path.join(DATA_DIR, f"{prompt.replace(' ', '_')}_{i+1}.jpg")
            try:
                with open(file_path, "wb") as f:
                    f.write(img_bytes)
                saved_files.append(file_path)
            except IOError as e:
                print(f"[Error] Saving image failed: {e}")
    return saved_files

def GenerateImages(prompt: str):
    """Wrapper: generate + open images."""
    try:
        files = asyncio.run(generate_images(prompt))
        if files:
            open_images(prompt)
    except Exception as e:
        print(f"[Error] Generating images failed: {e}")

# ---------------- MAIN LOOP ----------------
def main_loop():
    """Continuously check ImageGeneration.data for new requests."""
    data_file = os.path.join(FILES_DIR, "ImageGeneration.data")
    os.makedirs(FILES_DIR, exist_ok=True)

    print("[Info] Image generation service started...")
    while True:
        try:
            if not os.path.exists(data_file):
                sleep(1)
                continue

            with open(data_file, "r") as f:
                Data = f.read().strip()

            if not Data or "," not in Data:
                sleep(1)
                continue  # Skip if empty or malformed

            Prompt, Status = Data.split(",", 1)

            if Status.strip().lower() == "true":
                print(f"[Info] Generating Images for prompt: {Prompt}")
                GenerateImages(prompt=Prompt.strip())

                # Reset status
                with open(data_file, "w") as f:
                    f.write("False,False")

        except Exception as e:
            print(f"[Error] Main loop exception: {e}")
            sleep(1)

if __name__ == "__main__":
    main_loop()
