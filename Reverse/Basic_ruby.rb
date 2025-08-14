def main
  flag_codes = [87, 67, 84, 70, 123, 116, 104, 49, 53, 95, 49, 53, 95, 114, 117, 98, 121, 125]

  def get_flag_from_codes(codes)
    codes.map(&:chr).join
  end

  magic_number = 10
  
  if magic_number > 5
    puts "Flagnya adalah: #{get_flag_from_codes(flag_codes)}"
  else
    puts "Gagal."
  end
end

main