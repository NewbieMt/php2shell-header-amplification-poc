# ANM PHP Lab (Header Amplification Research)

**Disclaimer:** For educational and authorized research purposes in isolated lab environments only.  
**Tuyen bo mien tru trach nhiem:** Tai lieu va ma nguon chi phuc vu muc dich hoc tap va nghien cuu duoc cap phep trong moi truong lab co lap.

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
- `gdb/gdb_calibrate.gdb`: Script GDB ho tro do dac va hieu chuan lai cac offset tren moi truong khac.
- `header_chain.py`: Script thu nghiem xu ly chuoi header.
- `rce.py`: Script thu nghiem chinh tren moi truong lab.

### Yeu cau he thong
- Docker & Docker Compose
- Python 3: **No external dependencies (Python 3 stdlib only)** (`socket`, `struct`, `argparse`, `ssl`, `urllib.parse`).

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

### Nguon tham khao va ghi nhan tac gia goc
Nghien cuu nay duoc xay dung va doi chieu dua tren cac cong bo va kho luu tru goc:
- **Phat hien goc:** Ryan Austin (Calif) phoi hop cung OpenAI, va phat hien doc lap boi Wiz Research.
- **9bie** (`php2shell-bypass-aslr-exp`, commit `17e98ee8`): Nghien cuu chuoi A1/B1 session OOM va ky thuat ASLR bypass goc.
- **dinosn** (`php-cve-2026-10961x-lab-poc`, commit `b1e41991`): Ha tang lab, offset profiles va cac script hieu chuan.
- **Cookiengineer** (`actual-php2shell`, commit `1d5208ba`): Nghien cuu CVE-2026-109618 (co che incomplete bucket).

---

## English

### Overview
This repository provides a Dockerized lab environment (Apache + PHP 8.5.11) along with environment verification and research scripts for security study.

### Repository Structure
- `docker-compose.yml`: Runs the `anm-php-lab` container from `newbiemt/anm-php-lab:latest`, exposes port `8386:80`, and mounts `web/`.
- `web/`: Web root mounted to `/var/www/html` inside the container.
- `verify_env.sh`: Verifies PHP version, `libphp.so` SHA-256 checksum, `php.ini` settings, Apache MPM configuration, glibc, and kernel version.
- `gdb/gdb_calibrate.gdb`: GDB script for measuring and calibrating offsets on different target environments.
- `header_chain.py`: Script for testing header chain handling.
- `rce.py`: Main research script for the lab environment.

### Requirements
- Docker & Docker Compose
- Python 3: **No external dependencies (Python 3 stdlib only)** (`socket`, `struct`, `argparse`, `ssl`, `urllib.parse`).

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

### References & Credits
This work builds upon and references the following original discoveries and repositories:
- **Original Discovery:** Ryan Austin (Calif) in collaboration with OpenAI, and independently by Wiz Research.
- **9bie** (`php2shell-bypass-aslr-exp`, commit `17e98ee8`): A1/B1 session OOM chain and original ASLR bypass research.
- **dinosn** (`php-cve-2026-10961x-lab-poc`, commit `b1e41991`): Lab infrastructure, offset profiles, and calibration scripts.
- **Cookiengineer** (`actual-php2shell`, commit `1d5208ba`): CVE-2026-109618 research (incomplete bucket mechanism).
