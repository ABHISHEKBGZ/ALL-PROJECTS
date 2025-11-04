import random

rock='r'
paper='p'
sescior='s'
emojies={rock: '🪨',paper:"📃" ,sescior:'✄'}
choices =(rock,paper,sescior)

def get_user_choice():
    while True:
        user_choice=input("Rock, paper , or scessors? (r/p/s: ").lower()
        if user_choice in choices:
            return user_choice
        else: 
            print("Invailid Choice")
           
def display_choices(user_choice,computer_guess):
     print(f"You choce {emojies[user_choice]}")
     print(f"Computer choce {emojies[computer_guess]}")  

def determine_winner(user_choice,computer_guess):
    if user_choice == computer_guess:
        print("Tie!")
    elif (
        (user_choice == rock and computer_guess == sescior) or 
        (user_choice == sescior and computer_guess == paper) or 
        (user_choice == paper and computer_guess == rock)):
        print("You Win!")
    else:
        print("You Lose!")

def play_game():       
    while True:
        user_choice = get_user_choice()

        computer_guess=random.choice(choices)

        display_choices(user_choice,computer_guess)

        determine_winner(user_choice,computer_guess)

        want_cont=input("Continue? (y/n): ").lower()
        if want_cont == 'y':
            continue
        else: 
            break
play_game()