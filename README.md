# Sakinah · Smart Pesantren AI

Portal pengurus pondok pesantren berbahasa Indonesia dengan PHP 8.4, PDO, MySQL 8.4 dan antarmuka responsif tanpa CDN. Zona waktu Asia/Jakarta. Satu instalasi untuk satu pondok.

## Fitur dan hak akses

| Modul | Admin | Pengajar | Bendahara |
|---|---|---|---|
| Data santri, kelas, kamar, kontak wali | Kelola | Baca | Baca |
| Presensi sekolah, salat, halaqah | Kelola | Kelola | — |
| Ziyadah dan murajaah per rentang ayat | Kelola | Kelola | — |
| Nilai ujian dan izin keluar | Kelola | Kelola | — |
| Tagihan dan pelunasan SPP bulanan | Kelola | — | Kelola |
| Tanya rekap dan rencana kegiatan AI | Ya | Ya | — |
| Log tambah dan ubah | Baca | — | — |

## Instalasi cepat

Siapkan Docker dengan Compose v2, Bash dan OpenSSL. Ekstrak proyek lalu jalankan dari direktori utama.

```bash
bash setup.sh
```

Tentukan kata sandi admin saat diminta. Masuk di http://localhost:8080 sebagai **admin**. Ubah SCHOOL_NAME di .env lalu jalankan ulang setup.sh. Skrip mempertahankan data dan kata sandi yang ada. Skema awal diimpor saat volume kosong dibuat.

Untuk membuat akun tambahan, ganti nama dan peran di perintah berikut. Peran tersedia Admin, Pengajar dan Bendahara.

```bash
read -rsp 'Kata sandi baru: ' pass
printf '%s\n' "$pass" | docker compose exec -T web php bin/user.php hasan Pengajar
unset pass
```

Mulai dengan **Santri → Tambah data**. Gunakan NIS unik. Pilih santri di modul berikutnya. Untuk mencatat kepulangan, ubah izin menjadi Kembali. Untuk mencatat pembayaran penuh, ubah tagihan menjadi Lunas. Presensi unik per kegiatan per tanggal. SPP unik per bulan per santri. Koreksi data lewat Ubah.

## AI

Tanya rekap memakai klasifikasi teks Naive Bayes dalam PHP, tanpa kunci API. Pertanyaan dipetakan ke satu dari lima statistik tetap. Periksa label hasil karena model kecil ini bisa salah memahami pertanyaan. Tidak mendukung filter nama atau tanggal bebas. Setoran dihitung per catatan, bukan jumlah santri unik.

Rekomendasi generatif opsional memakai Ollama. Untuk mengaktifkannya ubah OLLAMA_URL di .env menjadi http://ollama:11434 lalu jalankan berikut ini.

```bash
docker compose --profile ai up -d
docker compose exec ollama ollama pull qwen2.5:3b
```

Unduhan model membutuhkan internet dan ruang disk. Gunakan server yang memiliki cukup RAM untuk model. Pilih **Asisten AI** dan tentukan tugas. Hanya statistik agregat dan instruksi baku yang diteruskan. Gunakan layanan yang dikelola pondok. Model tidak dapat mengubah data. Pengurus perlu meninjau keluaran sebelum digunakan.

## Operasional

- Untuk pemasangan manual, impor schema.sql ke database pesantren kosong. Aktifkan pdo_mysql, atur DB_HOST, DB_PORT, DB_USER dan DB_PASSWORD sebagai variabel lingkungan PHP. Arahkan document root hanya ke public/. Jalankan bin/user.php dengan PHP CLI dan kirim kata sandi melalui stdin. File .env hanya dibaca Compose.
- Untuk akses jaringan, pasang reverse proxy HTTPS di depan port lokal 8080 dan set HTTPS_ONLY=1. Tinjau akses kontak wali dan kebijakan retensi sebelum memasukkan data nyata. Akun staf berlaku untuk semua kelas. Batasi akses log Docker dan rahasia server.
- Cadangkan data berkala ke lokasi terlindungi. Uji pemulihan di database terpisah. Perintah ini membuat arsip lokal yang belum terenkripsi.

```bash
docker compose exec -T db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" mysqldump --no-tablespaces --single-transaction -upondok pesantren' | gzip > "backup-$(date +%F-%H%M%S).sql.gz"
```

- Hentikan layanan dengan docker compose --profile ai stop. Jangan hapus volume data.
- Pengujian di .github/workflows/test.yml menggunakan database kosong dan akun uji. Jangan jalankan tests/smoke.py pada database operasional.
- Cakupan versi awal meliputi pencatatan internal. SPP belum menangani cicilan atau integrasi bank. Belum ada portal wali, pembagian akses per kelas atau validasi jumlah ayat spesifik per surah.
