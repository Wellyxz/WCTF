import sys

def main():
    flag_codes_str = '01010111 01000011 01010100 01000110 01111011 01100011 00110000 01101110 01110110 00110011 01110010 01110100 01011111 01100010 00110001 01101110 00110100 01110010 01111001 01111101'
    
    # Memisahkan string, mengubah biner menjadi integer, lalu ke karakter
    flag_codes_list = flag_codes_str.split(' ')
    flag = "".join([chr(int(binary_code, 2)) for binary_code in flag_codes_list])
    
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