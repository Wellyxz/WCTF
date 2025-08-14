import sys
import base64

def main():
    flag_codes = b'V0NURihiNDUzXzY0fQ=='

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