def check_solution(user_number):
    magic_number = 300
    
    flag_codes = [87, 67, 84, 70, 123, 52, 108, 103, 48, 114, 49, 116, 109, 52, 95, 49, 53, 95, 102, 117, 110, 125]
    
    def get_flag_from_codes(codes):
        result = ""
        for code in codes:
            result += chr(code)
        return result
    
    result = (user_number * 3) - 60
    
    if result == magic_number:
        print("Tepat sekali! Flagnya adalah: " + get_flag_from_codes(flag_codes))
    else:
        print("Jawaban salah. Coba pikirkan kembali algoritmanya.")

if __name__ == "__main__":
    try:
        user_input = int(input("Masukkan angka: "))
        check_solution(user_input)
    except ValueError:
        print("Input harus berupa angka.")