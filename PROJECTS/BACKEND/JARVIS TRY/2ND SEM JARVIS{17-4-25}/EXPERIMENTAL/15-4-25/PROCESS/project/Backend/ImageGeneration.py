import asyncio
import os
import logging
import requests
from rich.console import Console
from dotenv import dotenv_values

logging.basicConfig(filename="Data/ImageGeneration.log", level=logging.INFO, format="%(asctime)s - %(levelname)s - %(message)s")
console = Console()
env_vars = dotenv_values(".env")
HuggingFaceAPIKey = env_vars.get("HuggingFaceAPIKey")
API_URL = "https://api-inference.huggingface.co/models/stabilityai/stable-diffusion-xl-base-1.0"
headers = {"Authorization": f"Bearer {HuggingFaceAPIKey}"}
DataDir = "Data"
TempDirPath = os.path.join(os.getcwd(), "Frontend", "Files")
os.makedirs(DataDir, exist_ok=True)
os.makedirs(TempDirPath, exist_ok=True)

async def query(payload):
    try:
        response = await asyncio.to_thread(requests.post, API_URL, headers=headers, json=payload)
        if response.status_code == 200:
            return response.content
        raise Exception(f"API failed: Status {response.status_code}")
    except Exception as e:
        console.print(f"[red]Error querying API: {e}[/red]")
        logging.error(f"Error querying API: {e}")
        return None

async def generate_images(prompt):
    payload = {"inputs": f"{prompt}, high resolution"}
    result = await query(payload)
    if result:
        image_path = os.path.join(DataDir, f"{prompt.replace(' ', '_')}.jpg")
        with open(image_path, "wb") as f:
            f.write(result)
        console.print(f"[green]Saved image: {image_path}[/green]")
        logging.info(f"Generated image: {image_path}")
        return image_path
    return None

def GenerateImages(prompt, notify_gui=True):
    if not prompt.strip():
        console.print("[yellow]No prompt provided[/yellow]")
        return
    image_path = asyncio.run(generate_images(prompt))
    if notify_gui and image_path:
        with open(os.path.join(TempDirPath, "ImageDisplay.data"), "w") as f:
            f.write(os.path.basename(image_path))