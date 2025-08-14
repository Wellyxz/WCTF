import time
import random

def generate_random_string(length):
    characters = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"
    random_string = ''.join(random.choice(characters) for _ in range(length))
    return random_string

def get_obscured_data():
    part1_obfuscated = [87, 67, 84, 70, 123]
    part2_obfuscated = [106, 117, 53, 116, 95, 114, 117, 110, 95, 98, 114]
    part3_obfuscated = [48, 104, 125]
    
    return [part1_obfuscated, part2_obfuscated, part3_obfuscated]

def complex_data_processing(data):
    processed_data = []
    for char in data:
        processed_data.append(chr(ord(char) + 5))
    return "".join(processed_data)

def simulate_heavy_computation():
    print("Memulai proses kalkulasi multi-tahap...")
    time.sleep(1)
    print("Tahap 1: Inisialisasi data. . .")
    time.sleep(2)
    
    useless_result = complex_data_processing(generate_random_string(100))
    if len(useless_result) > 0:
        print("Tahap 2: Menganalisis pola yang rumit. . .")
    
    time.sleep(2)
    print("Tahap 3: Menyelesaikan algoritma enkripsi. . .")
    time.sleep(1)
    print("Kalkulasi selesai!")

def almost_the_flag():
    obscured_data = get_obscured_data()
    
    final_flag = ""
    for part in obscured_data:
        for code in part:
            final_flag += chr(code)
    
    simulate_heavy_computation()
    
    time.sleep(1)
    print("\n")
    print("Hasil akhir perhitungan menunjukkan:")
    print(final_flag)
    
if __name__ == "__main__":
    print("Selamat datang di program yang sangat penting ini!")
    time.sleep(1)
    print("Mohon tunggu sebentar sementara kami memproses data...")
    almost_the_flag()
    print("\nTerima kasih telah menggunakan program ini.")