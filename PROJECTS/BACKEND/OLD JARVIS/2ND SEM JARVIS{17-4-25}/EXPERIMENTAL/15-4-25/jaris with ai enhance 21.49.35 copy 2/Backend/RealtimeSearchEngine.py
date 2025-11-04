from Frontent.GUI import(
GraphicalUserInterface,
SetAssistantStatus,
ShowTextToScreen,
TempDirectoryPath,
SetMicrophoneStatus,
AnswerModifier,
QueryModifier,
GetMicrophoneStatus,
GetAssistantStatus )
from Backend.Model import FirstLayerDMM
from Backend.RealtimeSearchEngine import RealtimeSearchEngine
from Backend.Automation import Automation
from Backend.SpeechToText import SpeechRecognition
from Backend.Chatbot import ChatBot
from Backend.TextToSpeech import TextToSpeech
from dotenv import dotenv_values
from asyncio import run
from time import sleep
import subprocess
import threading
import json
import os


env_vars=dotenv_values(".env")
Username=env_vars.get("Username")
Assistantname=env_vars.get("Assistantname")
DefaultMessage=f'''{Username}:Hello{Assistantname},How Are you ?
{Assistantname}:Welcome {Username}.I am Doing Well. How May I help You ?'''
subprocess=[]

functions=["open" ,"close","play","system","content","google search","youtube search","","","","","",]

def ShowDefaultChatIfNoChats():
    File=open(r'Data\ChatLog.json',"r",encoding='utf-8')
    if len(File.read())<5:

        with open(TempDirectoryPath('Database.data'),"w",encoding='utf-8') as file:
           file.write("")

        with open(TempDirectoryPath('Responses.data'),"w",encoding='utf-8') as file:
           file.write(DefaultMessage)

def ReadChatLogJson():
    with open(r'Data\ChatLog.json','r' , encoding='utf-8') as file:
           chatlog_data=json.load(file)
           return chatlog_data
    
def ChatLogIntegration():
    json_data=ReadChatLogJson()
    formatted_chatlog=""
    for entry in json_data:
        if entry["role"]=="user":
            formatted_chatlog += f"User:{entry['content']}\n"
    formatted_chatlog=formatted_chatlog.replace("User",Username + " ")
    formatted_chatlog=formatted_chatlog.replace("Assistant", Assistantname + " ")

    with open(TempDirectoryPath('Database.data'),"w",encoding='utf-8') as file:
           file.write(AnswerModifier(formatted_chatlog))
            
def ShowChatOnGUI():
    File= open(TempDirectoryPath('Database.data'),"r",encoding='utf-8')
    Data=File.read()
    if len(str(Data))>0:
        lines=Data.split('/n')
        result='n'.join(lines)
        File.close()
        File= open(TempDirectoryPath('Responses.data'),"r",encoding='utf-8')
        File.write(result)
        File.close()

def InitialExicution():
    SetMicrophoneStatus("False")
    ShowTextToScreen("")
    ShowDefaultChatIfNoChats()
    ChatLogIntegration()
    ShowChatOnGUI()

InitialExicution()

def MainExicution():
    TaskExicution=False
    ImageExicution=False
    ImageGenerationQuery=""

    SetAssistantStatus("Listening...")
    Query=SpeechRecognition()
    ShowTextToScreen(f"{Username}:{Query}")
    SetAssistantStatus("Thinking...")
    Decision=FirstLayerDMM(Query)

    print("")
    print(f"Decision:{Decision}")
    print("")

    G = any([i for i in Decision if i.startwith("general")])
    R = any([i for i in Decision if i.startwith("realtime")])

    Mearged_Query="and".join(
        [" ".join(i.split()[1:])for i in Decision if i.startwith("general") or i.startwith("realtime")]
    )
    for queries in Decision:
        if "generate" in queries:
            ImageGenerationQuery=str(queries)
            ImageExicution = True

    if ImageExicution==True:
        with open(r"Frontent/Files/ImageGeneration.data","w") as file:
            file.write(f"{ImageGenerationQuery},True")

        try:
            p1=subprocess.Popen(['python',r'Backend/ImageGeneration.py'],
                stdour=subprocess.PIPE,stderr=subprocess.PIPE,
                stdin=subprocess.PIPE,sell=False)
            #subprocesses.append(p1)
            subprocess.append(p1)
        except Exception as e:
            print(f"Error starting ImageGeneration.py:{e}")

    if G and R or R:
        SetAssistantStatus("Searching...")
        Answer = RealtimeSearchEngine(QueryModifier(Mearged_Query))
        ShowTextToScreen(f"{Assistantname}:{Answer}")
        SetAssistantStatus("Answering...")
        TextToSpeech(Answer)
        return True

    else:
        for Queries in Decision:

            if "general" in Queries:
                 SetAssistantStatus("Thinking...")
                 QueryFinal = Queries.replace("general","")
                 Answer = ChatBot(QueryModifier(QueryFinal))
                 ShowTextToScreen(f"{Assistantname}:{Answer}")
                 SetAssistantStatus("Answering....")
                 TextToSpeech(Answer)
                 return True

            elif "realtime" in Queries:
                 SetAssistantStatus("Thinking...")
                 QueryFinal = Queries.replace("realtime","")
                 Answer = RealtimeSearchEngine(QueryModifier(QueryFinal))
                 ShowTextToScreen(f"{Assistantname}:{Answer}")
                 SetAssistantStatus("Answering....")
                 TextToSpeech(Answer)
                 return True

            elif "exit" in Queries:
                 QueryFinal = "Okay,Bye!"
                 Answer = ChatBot(QueryModifier(QueryFinal))
                 ShowTextToScreen(f"{Assistantname}:{Answer}")
                 SetAssistantStatus("Answering....")
                 TextToSpeech(Answer)
                 SetAssistantStatus("Answering....")
                 os._exit(1)

    def FirstThread():
        while True:
             CurrentStatus = GetMicrophoneStatus()
             if CurrentStatus == "True":
                MainExicution()

             else:
                AIStatus = GetAssistantStatus()

                if "Available..." in AIStatus:
                    sleep(0.1)

                else:
                    SetAssistantStatus("Available...")
    def SecondThread():
        GraphicalUserInterface()

    import sys
    sys.exit(1)

    if __name__=="__main__":
        thread2 = threading.Thread(target=FirstThread,daemon=True)
        thread2.start()
        SecondThread()