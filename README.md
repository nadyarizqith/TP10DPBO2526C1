# TP10DPBO2526C1  - K-Agency (MVVM PHP Native)

Saya Nadya Rizqitha Salsabila dengan NIM 25009991 mengerjakan Tugas Praktikum 10 dalam mata kuliah Desain dan Pemrograman Berbasis Objek untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

## 1. Tema
**K-Agency** adalah aplikasi manajemen agensi hiburan K-pop yang berisi data agensi, grup yang sudah debut, anggota/trainee (termasuk berapa lama masa trainee-nya), dan diskografi (album) tiap grup.

## 2. Desain Database (`project/database/kpop_agency.sql`)

| Tabel | Kolom | Keterangan |
|---|---|---|
| `agensi` | id (PK), nama_agensi, tahun_berdiri, kota | |
| `grup` | id (PK), nama_grup, tahun_debut, konsep, **id_agensi (FK)** | FK → `agensi.id` |
| `anggota` | id (PK), nama_panggung, nama_asli, posisi, tahun_masuk_trainee, status, **id_grup (FK, NULL)** | FK → `grup.id`; `NULL` untuk trainee yang belum debut |
| `album` | id (PK), judul, tahun_rilis, jenis, **id_grup (FK)** | FK → `grup.id` |

Relasi: `agensi 1 — N grup`, `grup 1 — N anggota`, `grup 1 — N album` (3 relasi PK–FK, `ON DELETE RESTRICT`).

### Logika khusus
- **Lama trainee** dihitung di ViewModel:
  - status *Trainee* → tahun sekarang − tahun masuk (masih berjalan),
  - status *Debut* → tahun debut grup − tahun masuk (masa trainee sebelum debut).
- Anggota **Trainee** otomatis tanpa grup (`id_grup = NULL`, dipakai `LEFT JOIN`); anggota **Debut** wajib memilih grup.
- Validasi relasi: tahun debut grup ≥ tahun berdiri agensi, tahun rilis album ≥ tahun debut grup, tahun masuk trainee ≤ tahun debut grup.
- Menghapus data yang masih dipakai relasi FK ditolak dengan pesan yang jelas.

## 3. Struktur Folder
```
project/
├── config/database.php        # koneksi PDO
├── database/kpop_agency.sql   # struktur + data awal
├── Models/                    # query ke DB (prepared statement)
├── ViewModels/                # state + logika presentasi + data binding
├── Views/                     # template .html MURNI (tanpa <?php ?>)
├── assets/style.css
└── index.php                  # entry point + router
dokumentasi/                   # screen record
README.md
```

## 4. Alur MVVM
1. Browser mengakses `index.php?entity=grup&action=index`.
2. `index.php` (router) membuat Model dan ViewModel sesuai `entity`.
3. ViewModel meminta data ke **Model** (PDO + prepared statement, termasuk `JOIN`).
4. ViewModel memuat template **View** dengan `file_get_contents()`, lalu mengikat data ke placeholder `{{...}}` dengan `strtr()` (setara `str_replace`) + sanitasi `htmlspecialchars()`.
5. Baris tabel dan `<option>` dirender dari template parsial (`*_row.html`, `option.html`), jadi View bebas dari `foreach`/PHP.
6. Hasil dibungkus `layout.html` dan dikirim ke browser.
7. Aksi tulis (`store`, `update`, `delete`) hanya via **POST** → validasi di ViewModel → Model → redirect + pesan flash (session).

## 5. Fitur CRUD
| Entitas | Create | Read | Update | Delete |
|---|---|---|---|---|
| Agensi | ✅ | ✅ | ✅ | ✅ |
| Grup | ✅ | ✅ | ✅ | ✅ |
| Anggota / Trainee | ✅ | ✅ | ✅ | ✅ |
| Album | ✅ | ✅ | ✅ | ✅ |

## 6. Cara Menjalankan
1. Letakkan folder `project/` di `htdocs` (XAMPP) / `www` (Laragon), atau jalankan `php -S localhost:8000 -t project`.
2. Nyalakan Apache & MySQL, import `project/database/kpop_agency.sql` lewat phpMyAdmin.
3. Sesuaikan kredensial di `project/config/database.php` bila perlu.
4. Buka `http://localhost/project/` (atau `http://localhost:8000`).

## 7. Dokumentasi
view grup: ![alt text](image.png)
anggota: ![alt text](<dokumentasi/Screenshot 2026-12-09 222943.png>) ![alt text](<dokumentasi/Screenshot 2026-12-09 222959.png>) ![alt text](<dokumentasi/Screenshot 2026-12-09 223012.png>) ![alt text](<dokumentasi/Screenshot 2026-12-09 223023.png>)
album: ![alt text](<dokumentasi/Screenshot 2026-12-09 223034.png>)
agensi: ![alt text](<dokumentasi/Screenshot 2026-12-09 223043.png>)

record ver yt (bcs gabisa up video ke github): https://www.youtube.com/watch?v=xnwkh2o6yns