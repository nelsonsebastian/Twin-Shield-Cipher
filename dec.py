import os
from steganography import Decode
from dna_gdt import main as decrypt



def Dec_Stego():
	print("Enter Source Image Path")
	src = "stegno.png"
	print("Decoding...")
	Decode(src)
	file=open("encypted_stegno.txt","r")
	message=file.read()
	file.close()
	print("\n######## DECRYPTION ########")
	decrypt()
	
Dec_Stego()