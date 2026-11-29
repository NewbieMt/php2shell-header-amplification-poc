# ANM PHP Lab

Author / Tac gia: NewbieMt  
Docker Hub: https://hub.docker.com/r/newbiemt/anm-php-lab

---

## Tieng Viet

### Gioi thieu
Kho luu tru nay cung cap moi truong lab Docker (Apache + PHP 8.5.11) cung cac script kiem tra moi truong va thu nghiem ky thuat trong pham vi nghien cuu an toan thong tin.

### Cau truc thu muc
- `docker-compose.yml`: Khoi chay container `anm-php-lab` tu image `newbiemt/anm-php-lab:latest`, mo cong `8386:80` va mount thu muc `web/`.
- `web/`: Ma nguon web duoc mount vao `/var/www/html` trong container.
- `verify_env.sh`: Kiem tra phien ban PHP, ma bam `libphp.so`, cau hinh `php.ini`, Apache MPM, glibc va kernel.
- `header_chain.py`: Script thu nghiem xu ly chuoi header.
- `rce.py`: Script thu nghiem chinh tren moi truong lab.

### Huong dan su dung
1. Khoi dong moi truong lab:
   ```bash
   docker compose up -d
   ```
2. Kiem tra tinh trang moi truong:
   ```bash
   chmod +x verify_env.sh
   ./verify_env.sh
   ```
3. Chay thu nghiem:
   ```bash
   python3 header_chain.py
   python3 rce.py
   ```
4. Dung moi truong lab:
   ```bash
   docker compose down
   ```

### Luu y
Du an nay chi phuc vu muc dich hoc tap, nghien cuu va kiem thu trong moi truong lab co lap. Nguoi su dung tu chiu trach nhiem tuan thu phap luat va chi thu nghiem tren he thong duoc cap phep.

---

## English

### Overview
This repository provides a Dockerized lab environment (Apache + PHP 8.5.11) along with environment verification and research scripts for security study.

### Repository Structure
- `docker-compose.yml`: Runs the `anm-php-lab` container from `newbiemt/anm-php-lab:latest`, exposes port `8386:80`, and mounts `web/`.
- `web/`: Web root mounted to `/var/www/html` inside the container.
- `verify_env.sh`: Verifies PHP version, `libphp.so` SHA-256 checksum, `php.ini` settings, Apache MPM configuration, glibc, and kernel version.
- `header_chain.py`: Script for testing header chain handling.
- `rce.py`: Main research script for the lab environment.

### Usage
1. Start the lab environment:
   ```bash
   docker compose up -d
   ```
2. Verify the environment:
   ```bash
   chmod +x verify_env.sh
   ./verify_env.sh
   ```
3. Run the scripts:
   ```bash
   python3 header_chain.py
   python3 rce.py
   ```
4. Stop the lab environment:
   ```bash
   docker compose down
   ```

### Disclaimer
This project is intended strictly for educational, research, and authorized testing purposes within isolated lab environments. Users are responsible for complying with applicable laws and obtaining proper authorization before testing any system.

