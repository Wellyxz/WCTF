import sys

def win_function():

    try:
        with open("flagSO3.txt", "r") as f:
            flag = f.read().strip()
            print("Selamat! Anda berhasil menemukan flagnya!")
            print(f"Flagnya adalah: {flag}")
    except FileNotFoundError:
        print("Flag tidak ditemukan! Mungkin ini bukan environment CTF.")
    sys.exit(0)

def main():
    secret_value = 0
    buffer_limit = 1000
    
    print("Masukkan nama pengguna:")
    user_input = sys.stdin.readline().strip()
    
    if len(user_input) > buffer_limit:
    
        print("Input terlalu panjang. Terjadi keanehan...")
        secret_value = 1
    
    print(f"Halo, {user_input}!")
    
    if secret_value == 1:
        win_function()
    else:
        print("Nilai rahasia tidak berubah. Coba lagi.")

if __name__ == "__main__":
   
    main()