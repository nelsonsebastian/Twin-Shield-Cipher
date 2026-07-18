import os
from steganography import Encode,Decode
from dna_get import main as encrypt
from dna_gdt import main as decrypt

def Enc_Stego():
	print("\n######## ENCRYPTION ########")
	encrypt()
	file=open("encrypted.txt","r")
	message=file.read()
	file.close()
	print("Enter Source Image Path")
	src = "input.png"
	print("Enter Message to Hide")
	#message = input()
	print("Enter Destination Image Path")
	dest = "stegno.png"
	print("Encoding...")
	Encode(src, message, dest)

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


Enc_Stego()
Dec_Stego()