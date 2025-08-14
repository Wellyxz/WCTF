package main

import (
	"fmt"
	"strings"
)

func main() {
	flagCodes := []int{87, 67, 84, 70, 123, 116, 104, 49, 53, 95, 49, 53, 95, 103, 48, 108, 52, 110, 103, 125}

	var getFlagFromCodes = func(codes []int) string {
		var sb strings.Builder
		for _, code := range codes {
			sb.WriteRune(rune(code))
		}
		return sb.String()
	}

	magicNumber := 10
	
	if magicNumber > 5 {
		fmt.Println("Flagnya adalah: ", getFlagFromCodes(flagCodes))
	} else {
		fmt.Println("Gagal.")
	}
}