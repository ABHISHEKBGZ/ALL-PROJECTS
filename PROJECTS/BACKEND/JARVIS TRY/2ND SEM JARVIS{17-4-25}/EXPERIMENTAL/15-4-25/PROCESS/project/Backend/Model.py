import re
import asyncio
import logging
from rich.console import Console
from dotenv import dotenv_values

logging.basicConfig(filename="Data/Model.log", level=logging.INFO, format="%(asctime)s - %(levelname)s - %(message)s")
console = Console()
env_vars = dotenv_values(".env")
Assistantname = env_vars.get("Assistantname", "Jarvis")
funcs = ["exit", "general", "open", "close", "system", "generate image"]
patterns = {
    "exit": r"^(bye|exit|quit)",
    "open": r"\bopen\s+([a-zA-Z\s]+)",
    "close": r"\bclose\s+([a-zA-Z\s]+)",
    "system": r"\b(mute|unmute|volume\s+(up|down))",
    "generate image": r"\bgenerate\s+image\s+(?:of\s+)?([a-zA-Z\s]+)",
}

async def FirstLayerDMM(prompt):
    prompt_lower = prompt.lower().strip()
    response = []
    for func, pattern in patterns.items():
        match = re.search(pattern, prompt_lower)
        if match:
            if func == "exit":
                response.append("exit")
            elif func in ["open", "close", "generate image"]:
                response.append(f"{func} {match.group(1).strip()}")
            elif func == "system":
                response.append(f"system {match.group(1).strip()}")
            break
    if not response:
        response.append(f"general {prompt}")
    console.print(f"[green]Classified: {response}[/green]")
    logging.info(f"Query: {prompt} | Classified: {response}")
    return response