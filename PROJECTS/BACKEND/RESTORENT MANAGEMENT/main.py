menu={
    'Pizza':40,
    'Pasta':50,
    'Burger':60,
    'Salad':70,
    'Coffee':80,

    'pizza':40,
    'pasta':50,
    'burger':60,
    'salad':70,
    'coffee':80,

    'PIZZA':40,
    'PASTA':50,
    'BURGER':60,
    'SALAD':70,
    'COFFEE':80,
}
print("Welcome to PYTHOn restorent")
print(" Pizza: Rs40 \n Pasta: Rs50 \n Burger: Rs60 \n Salad: Rs70 \n Coffee: Rs80")
order_total=0

item_1=input("Enter the name of item that you want to order = ")
if item_1 in menu :
        print(f"Your item {item_1} has been added to your order")
        order_total+=menu[item_1]
        #print("Your total bill is :",order_total)
else:
     print("This item is not present in our menu")   

ask=input("Do you want to another item? (Yes/no) ")        
if(ask=="Yes" or ask=="yes" ):
    item_2=input("Enter the name of item that you want add = ")
    if item_2 in menu:
        print(f"Your item {item_2} has been added to your order")
        order_total+=menu[item_2]
    else:
        print("This item is not present in our menu") 
else:
    print(f"Your total bill is {order_total}")
    exit

ask=input("Do you want to another item?(Yes/no) ")        
if(ask=="Yes" or ask=="yes" ):
    item_3=input("Enter the name of item that you want add = ")
    if item_3 in menu:
        print(f"Your item {item_3} has been added to your order")
        order_total+=menu[item_3]
        print("Your total bill is :",order_total)
    else:
        print("This item is not present in our menu") 
else:
    print(f"Your total bill is {order_total}")
    pass

ask=input("Do you want to another item?(Yes/no) ")        
if(ask=="Yes" or ask=="yes" ):
    item_4=input("Enter the name of item that you want add = ")
    if item_4 in menu:
        print(f"Your item {item_4} has been added to your order")
        order_total+=menu[item_4]
    else:
        print("This item is not present in our menu") 
else:
    print(f"Your total bill is {order_total}")
    pass

ask=input("Do you want to another item?(Yes/no) ")        
if(ask=="Yes" or ask=="yes" ):
    item_5=input("Enter the name of item that you want add = ")
    if item_5 in menu:
        print(f"Your item {item_5} has been added to your order")
        order_total+=menu[item_5]
        print("Your total bill is :",order_total)
    else:
        print("This item is not present in our menu") 
else:
    print(f"Your total bill is {order_total}")
    pass

ask=input("Do you want to another item?(Yes/no) ")        
if(ask=="Yes" or ask=="yes" ):
    item_6=input("Enter the name of item that you want add = ")
    if item_6 in menu:
        print(f"Your item {item_6} has been added to your order")
        order_total+=menu[item_6]
    else:
        print("This item is not present in our menu") 
else:
    print(f"Your total bill is {order_total}")
    exit

ask=input("Do you want to another item?(Yes/no) ")        
if(ask=="Yes" or ask=="yes" ):
    item_7=input("Enter the name of item that you want add = ")
    if item_7 in menu:
        print(f"Your item {item_7} has been added to your order")
        order_total+=menu[item_7]
        print("Your total bill is :",order_total)
    else:
        print("This item is not present in our menu") 
else:
    print(f"Your total bill is {order_total}")
    pass

ask=input("Do you want to another item?(Yes/no) ")        
if(ask=="Yes" or ask=="yes" ):
    item_8=input("Enter the name of item that you want add = ")
    if item_8 in menu:
        print(f"Your item {item_8} has been added to your order")
        order_total+=menu[item_8]
    else:
        print("This item is not present in our menu") 
else:
    print(f"Your total bill is {order_total}")
    pass

ask=input("Do you want to another item?(Yes/no) ")        
if(ask=="Yes" or ask=="yes" ):
    item_9=input("Enter the name of item that you want add = ")
    if item_9 in menu:
        print(f"Your item {item_9} has been added to your order")
        order_total+=menu[item_9]
        print("Your total bill is :",order_total)
    else:
        print("This item is not present in our menu") 
else:
    print(f"Your total bill is {order_total}")
    pass