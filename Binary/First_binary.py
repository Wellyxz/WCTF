import sys

def main():
    flag_codes = [87, 67, 84, 70, 123, 102, 49, 114, 53, 116, 95, 98, 49, 110, 52, 114, 121, 125]
    
    flag = "".join(map(chr, flag_codes))
    
    print("Welcome to the Python challenge!")
    print("Can you find the hidden flag?")
    print("Enter your command: ")
    
    try:
        user_input = input(">> ")
        eval(user_input)
    except Exception as e:
        print(f"Error: {e}")

if __name__ == "__main__":
    main()