import os
from steganography import Encode,Decode
from dna_get import main as encrypt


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
	
Enc_Stego()