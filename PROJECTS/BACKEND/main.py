import random

while True:
    u_input=input("Roll the dise? (y/n): ").lower()
    if u_input=='y':
        dise1=random.randint(1,6)
        dise2=random.randint(1,6)
        print(f'({dise1},{dise2},)')
    elif u_input=='n':
        print("Thanks for playing")
        break
    else:
        print("Invailid choice")
        continue




