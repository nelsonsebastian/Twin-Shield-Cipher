# Twin Shield Cipher

Twin Shield Cipher is a hybrid **data encryption and secure file protection system** that combines **AES encryption**, **DNA-based cryptography**, and **image steganography** to provide multiple layers of security for sensitive information. The system encrypts plaintext using modern cryptographic techniques, transforms encrypted data into DNA sequences through genetic encoding algorithms, and optionally conceals the encrypted output within digital images using Least Significant Bit (LSB) steganography.

Developed using **Python**, the project demonstrates the integration of cryptography, bio-inspired computing, and steganography to enhance confidentiality and resistance against brute-force and unauthorized access attacks.

---

## Overview

Traditional encryption techniques provide strong data security but remain susceptible to attacks if encrypted data is intercepted. Twin Shield Cipher addresses this challenge by introducing multiple independent layers of protection. The system first encrypts data using **AES**, further transforms the encrypted content into **DNA sequences** using genetic operations, and finally hides the encrypted output inside an image using **LSB Steganography**.

The combination of cryptographic security and steganographic concealment makes unauthorized detection and decryption significantly more difficult while maintaining data integrity throughout the encryption and decryption process.

---

## Features

- AES-based symmetric encryption
- DNA sequence encoding
- DNA-based genetic operations
- XOR/XNOR bitwise encryption
- Image steganography using LSB
- Secure file encryption
- File decryption
- Multi-layer security architecture
- Python-based implementation
- Modular encryption and decryption pipeline

---

## Technology Stack

| Category | Technologies |
|----------|--------------|
| Programming Language | Python |
| Cryptography | AES Encryption |
| DNA Cryptography | DNA Encoding, Genetic Operations |
| Security | XOR, XNOR, Bit Manipulation |
| Steganography | LSB Image Steganography |
| Libraries | Python Standard Library |
| Development Tools | Visual Studio Code, Git, GitHub |

---

## System Workflow

```text
                   +----------------------+
                   |      Plain Text      |
                   +----------------------+
                              │
                              ▼
                    +-------------------+
                    | AES Encryption    |
                    +-------------------+
                              │
                              ▼
                +-----------------------------+
                | DNA Encoding & Transformation|
                +-----------------------------+
                              │
                              ▼
                 +----------------------------+
                 | Genetic Encryption Process |
                 +----------------------------+
                              │
                              ▼
                 +----------------------------+
                 | Image Steganography (LSB)  |
                 +----------------------------+
                              │
                              ▼
                  +--------------------------+
                  | Secure Encrypted Output  |
                  +--------------------------+

                Decryption follows the reverse process.
```

---

## Core Functionalities

### AES Encryption

- Encrypts plaintext using the Advanced Encryption Standard (AES).
- Generates secure encrypted data before DNA transformation.
- Provides strong symmetric encryption.

### DNA-Based Encryption

- Converts binary encrypted data into DNA nucleotide sequences.
- Applies DNA encoding rules.
- Performs genetic operations to strengthen encryption.

### Genetic Cryptography

- Implements DNA sequence transformations.
- Uses XOR/XNOR logical operations.
- Applies chromosome-inspired processing techniques.

### Image Steganography

- Hides encrypted data inside digital images.
- Uses Least Significant Bit (LSB) embedding.
- Conceals encrypted information from unauthorized users.

### Decryption Module

- Extracts hidden encrypted data.
- Performs reverse DNA decoding.
- Restores original plaintext after AES decryption.

---

## Project Structure

```text
Twin-Shield-Cipher/
│
├── encryption.py
├── decryption.py
├── enc.py
├── dec.py
├── dna_get.py
├── dna_gdt.py
├── steganography.py
├── utils.py
│
├── encrypted/
├── decryption/
├── uploads/
├── assets/
│
├── input.png
├── encrypted.txt
├── decrypted.txt
└── README.md
```

---

## Installation

### Prerequisites

- Python 3.9 or later
- Git

---

### Clone the Repository

```bash
git clone https://github.com/nelsonsebastian/Twin-Shield-Cipher.git
```

---

### Install Dependencies

Install the required Python packages.

```bash
pip install -r requirements.txt
```

If a requirements file is unavailable, install the required libraries manually.

```bash
pip install pycryptodome
pip install pillow
```

---

### Run the Application

Execute the encryption module.

```bash
python encryption.py
```

Execute the decryption module.

```bash
python decryption.py
```

---

## Software Engineering Practices

This project follows modern software engineering principles, including:

- Modular Application Architecture
- Separation of Encryption and Decryption Modules
- Clean Code Practices
- Object-Oriented Programming Concepts
- Code Reusability
- Error Handling
- File-Based Processing
- Documentation
- Debugging and Testing
- Maintainable Project Structure

---

## Learning Outcomes

This project provided practical experience in:

- Cryptography
- AES Encryption
- DNA-Based Cryptography
- Bio-Inspired Computing
- Image Steganography
- Python Programming
- Secure File Processing
- Binary Manipulation
- Encryption Algorithms
- Software Testing
- Debugging
- Version Control using Git and GitHub

---

## Future Enhancements

- AES-256 implementation
- Graphical User Interface (GUI)
- Cloud-based encryption service
- REST API integration
- Secure key management
- Digital signatures
- Multi-factor authentication
- Real-time file encryption
- Cross-platform desktop application
- Docker containerization

---

## Contributing

Contributions are welcome.

1. Fork the repository.

2. Create a feature branch.

```bash
git checkout -b feature/your-feature
```

3. Commit your changes.

```bash
git commit -m "Add new feature"
```

4. Push the branch.

```bash
git push origin feature/your-feature
```

5. Open a Pull Request.

---

## Author

**Nelson Sebastian**

Software Developer

- **GitHub:** https://github.com/nelsonsebastian
- **Repository:** https://github.com/nelsonsebastian/Twin-Shield-Cipher
- **LinkedIn:** https://linkedin.com/in/nelson-sebastian
- **Email:** nelsonsebastian2002@gmail.com

---

## License

© 2026 Nelson Sebastian. All rights reserved.

This repository is shared for portfolio and educational purposes. No part of this project may be copied, modified, distributed, or used commercially without prior written permission from the author.
