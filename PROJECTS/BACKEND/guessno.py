import random

c_guess=random.randint(1,100)
while True:
    try:
        u_input=int(input("Guess the no between 1 to 100:"))
    except ValueError:
        print("Enter a valid no")
        continue

    if c_guess > u_input:
        print("Too low")
    elif c_guess < u_input:
        print("Too High")
    else:
        print("Congratulations! You guessed the number.")
        break
