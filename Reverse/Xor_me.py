def main():
    encoded_flag = [0x1C, 0x08, 0x1F, 0x0D, 0x30, 0x3F, 0x23, 0x7A, 0x7E, 0x14, 0x7A, 0x7E, 0x14, 0x33, 0x7B, 0x39, 0x36]
    
    key = 'K'
    
    decoded_flag = ""
    for byte in encoded_flag:
        decoded_flag += chr(byte ^ ord(key))
    
    print(f"Flagnya adalah: {decoded_flag}")

if __name__ == "__main__":
    main()