# Deteksi Objek: Laravel 13 + YOLOv8

[![tests](https://github.com/unixhat/deteksi-objek-laravel-yolo/actions/workflows/tests.yml/badge.svg)](https://github.com/unixhat/deteksi-objek-laravel-yolo/actions/workflows/tests.yml)

**Bahasa Indonesia** · [English](#english)

Aplikasi web deteksi objek. Laravel 13 menerima unggahan gambar, mengirimkannya ke API Flask yang menjalankan model
YOLOv8n (Ultralytics), lalu menampilkan daftar objek yang terdeteksi. Kodenya mengikuti video praktik dosen; perubahan
hanya pada perbaikan salah ketik dan pengaturan lewat env untuk deployment.

Tugas Praktek Pertemuan 7 mata kuliah Web Programming, Universitas Nusa Mandiri, kelas 12.8A.12. Tugas individu:
Heriyanto (12250129), November 2026.

| Gambar uji laptop | Gambar uji sepeda |
|---|---|
| ![Hasil deteksi laptop](docs/screenshots/deteksi-laptop.png) | ![Hasil deteksi sepeda](docs/screenshots/deteksi-sepeda.png) |

Screenshot dari versi yang di-host di `tanya.guru/deteksi-objek`.

### Cara kerja

1. `GET /` menampilkan form unggah (`resources/views/detect.blade.php`).
2. `POST /detect` memvalidasi file (gambar, maks. 5 MB, maks. 10 permintaan per menit), lalu
   `DetectController` meneruskannya ke API YOLO (`YOLO_URL`, bawaan `http://127.0.0.1:5000/detect`).
3. `python-ai/app.py` (Flask) menjalankan YOLOv8n dan mengembalikan `{"objects": [...]}`, daftar kelas unik.
4. Laravel menampilkan daftar itu di bawah form.

### Struktur repositori

| Path | Isi |
|---|---|
| `app/Http/Controllers/DetectController.php` | Form dan pemanggilan API YOLO |
| `routes/web.php` | `GET /` dan `POST /detect` |
| `resources/views/detect.blade.php` | Tampilan (Bootstrap 5) |
| `python-ai/app.py` | API Flask + YOLOv8n |
| `tests/Feature/DetectTest.php` | Pengujian alur deteksi dengan API YOLO tiruan |
| `docker/`, `docker-compose.yml` | Image Laravel dan YOLO, menjalankan keduanya sekaligus |

### Menjalankan di komputer lokal (seperti di video)

```bash
# Terminal 1: API YOLO (model yolov8n.pt diunduh otomatis saat pertama jalan)
cd python-ai
pip install -r requirements.txt
python app.py

# Terminal 2: Laravel (PHP 8.3+, Composer)
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Buka http://127.0.0.1:8000.

### Menjalankan dengan Docker

```bash
cp docker/app.env.example docker/app.env
docker compose run --rm --no-deps app php artisan key:generate --show   # salin hasilnya ke APP_KEY di docker/app.env
docker compose up --build
```

Buka http://localhost:8000. Image YOLO sudah berisi bobot model, jadi tidak butuh internet saat berjalan.

### Pengujian

```bash
php artisan test
```

GitHub Actions menjalankan pengujian PHP dan memeriksa sintaks `python-ai/app.py` di setiap push.

---

## English

An object detection web app. Laravel 13 accepts an image upload, sends it to a Flask API running the YOLOv8n model
(Ultralytics) and shows the list of detected objects. The code follows the lecturer's practice video; the only changes
are typo fixes and env settings for deployment.

Practice assignment for meeting 7 of the Web Programming course, Universitas Nusa Mandiri, class 12.8A.12. Individual
assignment: Heriyanto (12250129), November 2026.

The screenshots above come from the hosted version at `tanya.guru/deteksi-objek`.

### How it works

1. `GET /` shows the upload form (`resources/views/detect.blade.php`).
2. `POST /detect` validates the file (image, max 5 MB, max 10 requests per minute), then `DetectController` forwards it
   to the YOLO API (`YOLO_URL`, default `http://127.0.0.1:5000/detect`).
3. `python-ai/app.py` (Flask) runs YOLOv8n and returns `{"objects": [...]}`, the unique class names.
4. Laravel lists them under the form.

### Repository layout

| Path | Content |
|---|---|
| `app/Http/Controllers/DetectController.php` | Form and the YOLO API call |
| `routes/web.php` | `GET /` and `POST /detect` |
| `resources/views/detect.blade.php` | View (Bootstrap 5) |
| `python-ai/app.py` | Flask API + YOLOv8n |
| `tests/Feature/DetectTest.php` | Tests of the detect flow with a faked YOLO API |
| `docker/`, `docker-compose.yml` | Laravel and YOLO images, run together |

### Running locally (as in the video)

```bash
# Terminal 1: YOLO API (yolov8n.pt is downloaded on the first run)
cd python-ai
pip install -r requirements.txt
python app.py

# Terminal 2: Laravel (PHP 8.3+, Composer)
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Open http://127.0.0.1:8000.

### Running with Docker

```bash
cp docker/app.env.example docker/app.env
docker compose run --rm --no-deps app php artisan key:generate --show   # put the output in APP_KEY in docker/app.env
docker compose up --build
```

Open http://localhost:8000. The YOLO image carries the model weights, so it needs no internet at run time.

### Testing

```bash
php artisan test
```

GitHub Actions runs the PHP tests and checks the syntax of `python-ai/app.py` on every push.
