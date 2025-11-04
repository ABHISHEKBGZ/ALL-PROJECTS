import re
email_conditions="^[a-z]+[\._]?[a-z 0-9]+[@]\w+[.]\w{2,3}$"
user_email=input("Enter your email that you want to check : ")

if re.search(email_conditions,user_email):
      print("Right email")
else:
      print("Wrong email")

again=input("Are you wanted to cheack another email(yes/no) : ")
if(again=="yes" or again=="Yes"):
    user_email=input("Enter your email that you want to check : ")
    if re.search(email_conditions,user_email):
        print("Right email")

        again=input("Are you wanted to cheack another email(yes/no) : ")
        if(again=="yes" or again=="Yes"):
            user_email=input("Enter your email that you want to check : ")
            if re.search(email_conditions,user_email):
                print("Right email")
            else:
                print("Wrong email")
        else:
            print("Thanks, Have a good day")
            
    else:
        print("Wrong email")
else:
     print("Thanks, Have a good day")