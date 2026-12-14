**Nama:** Bella Alviana  
**NIM:** 10241015
**Program Studi:** Sistem Informasi
**Mata Kuliah:** Kapita Selekta AI Engineering

# ADAPt — Activity Diagram Analysis & Processing Tool

**ADAPt** merupakan sistem berbantuan Generative AI yang dirancang untuk membantu mahasiswa pemula dalam membuat dan mengevaluasi UML Activity Diagram. Sistem ini menggabungkan kemampuan AI dalam memahami narasi dan gambar dengan validasi berbasis aturan untuk menghasilkan diagram serta memberikan temuan audit yang dapat ditinjau kembali oleh pengguna.

> **Status Proyek:** Pengembangan dan evaluasi dalam mata kuliah Kapita Selekta AI Engineering.

---

## 1. Latar Belakang

UML Activity Diagram digunakan untuk menggambarkan alur aktivitas dalam suatu proses, termasuk aktor, aktivitas, keputusan, percabangan, dan aliran kontrol. Mahasiswa pemula sering mengalami kesulitan ketika menerjemahkan deskripsi proses bisnis menjadi diagram, menentukan hubungan antarkegiatan, serta memeriksa kesesuaian diagram dengan skenario yang diberikan.

ADAPt dikembangkan sebagai alat bantu pembelajaran untuk mengatasi kesulitan tersebut melalui dua fungsi utama, yaitu pembuatan diagram berdasarkan narasi dan pemeriksaan diagram berdasarkan skenario serta referensi UML. ADAPt tidak dimaksudkan untuk menggantikan pemahaman mahasiswa, dosen, ataupun aplikasi penyunting diagram.

## 2. Tujuan Proyek

ADAPt memiliki tujuan untuk:

1. Membantu mahasiswa menerjemahkan narasi proses menjadi draf UML Activity Diagram.
2. Membantu mengidentifikasi aktor, aktivitas, keputusan, dan alur kontrol.
3. Memeriksa struktur diagram berdasarkan aturan UML yang telah didefinisikan.
4. Membandingkan diagram dengan narasi proses untuk menemukan kemungkinan ketidaksesuaian.
5. Menyajikan temuan audit beserta bukti dan rekomendasi perbaikan.
6. Membantu mahasiswa memahami alasan di balik pembentukan dan perbaikan diagram.

## 3. Fitur Utama

### 3.1 Generator — Text-to-Diagram

Generator digunakan untuk membuat draf Activity Diagram berdasarkan deskripsi proses dalam bahasa alami.

Alur kerja:

1. Pengguna memasukkan narasi proses.
2. Sistem mengambil chunk RAG yang relevan dan katalog aturan UML lokal.
3. Gemini 3.6 Flash dipanggil untuk semua narasi bebas, bahkan jika RAG tidak menghasilkan chunk.
4. Gemini mengembalikan JSON dengan node, edge, partition, dan guard.
5. Sistem menormalisasi edge ke kunci `source` dan `target`.
6. `UmlValidatorService` memeriksa struktur dan hubungan graf.
7. `sanitizeDiagramData()` membersihkan label, node structural, dan koneksi tidak valid.
8. Dagre menghitung tata letak.
9. `DrawioXmlService` membentuk XML `.drawio`.
10. Jika API atau jaringan gagal, sistem memakai parser deterministik lokal.

**Keluaran yang dirancang:**
- Struktur diagram terorganisasi.
- Berkas XML diagrams.net.
- Pratinjau visual diagram.
- Peringatan atau permintaan klarifikasi apabila informasi tidak mencukupi.

### 3.2 Auditor — Activity Diagram Auditor

Auditor digunakan untuk membantu memeriksa diagram yang sudah dibuat berdasarkan gambar dan narasi proses.

Masukan:
- Gambar Activity Diagram.
- Narasi atau skenario proses yang menjadi acuan.
- Referensi UML yang tersedia dalam sistem.

Proses:
1. AI menganalisis gambar diagram.
2. Sistem mengidentifikasi elemen dan hubungan yang dapat dibaca.
3. Hasil analisis dibandingkan dengan narasi dan aturan referensi.
4. Sistem menyusun kandidat temuan audit.
5. Pengguna memeriksa temuan dan rekomendasi yang diberikan.

**Informasi temuan audit dapat mencakup:**
- Kategori temuan.
- Lokasi elemen diagram.
- Bukti ketidaksesuaian.
- Aturan atau referensi yang mendukung temuan.
- Rekomendasi perbaikan.

Temuan AI merupakan rekomendasi yang perlu diperiksa pengguna, bukan sertifikasi bahwa diagram telah sepenuhnya benar.

## 4. Alur Kerja Sistem

### 4.1 Alur Generator

```text
Narasi Proses
      |
      v
Chunk RAG + Katalog UML
      |
      v
Gemini 3.6 Flash atau Parser Deterministik
      |
      v
Struktur JSON (source dan target)
      |
      v
Validasi UML dan Sanitasi Struktur
      |
      v
Layout Dagre + Ukuran Fork/Join/Merge
      |
      v
Pembentukan XML Draw.io
      |
      v
Pratinjau SVG dan Unduhan .drawio
```

### 4.2 Alur Auditor

```text
Gambar Diagram + Narasi
          |
          v
Analisis Multimodal AI
          |
          v
Identifikasi Elemen Diagram
          |
          v
Pemeriksaan Aturan dan Referensi
          |
          v
Analisis Ketidaksesuaian
          |
          v
Temuan dan Rekomendasi Audit
          |
          v
Pemeriksaan oleh Pengguna
```

## 5. Arsitektur dan Komponen Sistem

ADAPt menggunakan pendekatan gabungan antara Generative AI dan pemrosesan deterministik.

| Komponen | Tanggung Jawab |
|---|---|
| AI Service | Mengelola pemanggilan model untuk interpretasi narasi dan analisis gambar |
| RAG Retriever + Gemini Embedding | Mengambil chunk dokumen relevan melalui cosine similarity |
| UML Reference Service | Menyediakan katalog aturan UML dan konvensi lokal ADAPT |
| UML Validator Service | Memeriksa struktur graf dan aturan UML yang telah didefinisikan |
| Sanitizer | Membersihkan label, node structural, dan edge tidak valid |
| Dagre Layout Engine | Menghitung tata letak node, edge, fork, join, dan merge |
| XML Generator | Membentuk XML diagrams.net dari struktur diagram |
| XML Validator | Memeriksa XML hasil sebelum disimpan dan ditampilkan |

**Catatan:** Tabel ini menjelaskan pembagian tanggung jawab komponen. Keberadaan suatu komponen tidak otomatis berarti komponen tersebut merupakan tool calling yang dapat dipanggil langsung oleh model.

## 6. Teknologi dan Referensi

### Teknologi

- **Bahasa Pemrograman:** PHP 8.2+ dan JavaScript (ES6+).
- **Framework Backend:** Laravel 12.0 (arsitektur MVC).
- **Model AI:** 
  - **Google Gemini 3.6 Flash (`gemini-3.6-flash`)** via Google AI Studio / Gemini REST API (untuk Text-to-Diagram Generator dan Multimodal Vision Auditor; dapat diubah melalui `GEMINI_MODEL`).
  - **Smart Deterministic NLP & Rule-Based Parser** di backend PHP (sebagai *fallback engine* lokal tanpa ketergantungan API).
  - **Embedding/vector search:** Gemini Embedding (`gemini-embedding-001`) dengan cosine similarity pada MySQL (`adapt_db`) atau SQLite; digunakan untuk mengambil rujukan pada jalur Generator & Auditor.
- **Frontend & Styling:** Blade Templating, Tailwind CSS v4, dan Axios HTTP Client.
- **Graph Layout Engine:** Algoritma penataan graf berarah hierarkis (Dagre) untuk penempatan koordinat 2D node dan edge.
- **Format Keluaran Diagram:** XML diagrams.net (`.drawio`) berstandar `mxGraphModel` serta pratinjau visual SVG.
- **Validasi & Keamanan:** `GuardrailService` (Lapis 1 input gateway `[GUARDRAIL_L1]` & Lapis 4 sanitasi output), `UmlValidatorService`, parser XML, dan konfirmasi ekspor *Human-in-the-Loop*.

### Referensi Utama

- Object Management Group. (2017). *OMG Unified Modeling Language (OMG UML), Version 2.5.1*. Bagian 15: *Activities*.
- Object Management Group. (2018). *UML 2.5.1 Diagram Interchange Metamodel (UMLDI)*.
- Konvensi penamaan aktivitas aktif berimbuhan meN- merupakan kebijakan lokal ADAPT; sumber kebahasaan resmi belum tersedia untuk sitasi.
- JGraph Ltd. (2023). *diagrams.net (Draw.io) XML Schema Specification*.
- Modul Perkuliahan: *Kapita Selekta AI Engineering*, Program Studi Sistem Informasi, Institut Teknologi Kalimantan (ITK), Semester Ganjil 2026/2027.

## 7. Persyaratan dan Instalasi

### Persyaratan Lingkungan
- **PHP:** Versi 8.2 atau lebih baru (ekstensi wajib: `pdo_mysql`, `php-sqlite3` untuk pengujian, `php-mbstring`, `php-xml`, `php-curl`).
- **Composer:** Versi 2.5 atau lebih baru.
- **Node.js & NPM:** Node.js v18+ dan NPM v9+.
- **Database:** MySQL (`adapt_db`) untuk aplikasi utama, dan SQLite (`:memory:`) untuk pengujian otomatis PHPUnit.
- **API Key:** Gemini API Key opsional untuk inferensi model; diperlukan untuk embedding dan jalur RAG. Tanpa key, aplikasi memakai fallback deterministik lokal.

### Konfigurasi API Key
Salin berkas template lingkungan dan atur API key Anda:
```bash
cp .env.example .env
```
Buka file `.env` dan tambahkan kunci Gemini Anda:
```dotenv
GEMINI_API_KEY=your_gemini_api_key
GEMINI_MODEL=gemini-3.6-flash
```
> **Penting:** File `.env` sudah terdaftar di `.gitignore` dan tidak boleh diunggah ke repositori publik.

### Menyiapkan RAG untuk Generator dan Auditor
Generator dan Auditor memakai embedding/retriever dokumen yang sama. Generator memasukkan chunk terambil ke prompt pembuatan diagram dan menyimpan sitasi chunk yang dipakai; Auditor meminta bukti chunk untuk setiap temuan. `GEMINI_API_KEY` dan dokumen yang sudah diindeks dibutuhkan agar jalur RAG berjalan; tanpa sumber relevan, Generator memakai fallback deterministik dan Auditor meminta klarifikasi. Pengindeksan memakai Gemini Embedding; teks dokumen dikirim ke Google hanya saat perintah indeks dijalankan. Jangan indeks dokumen yang tidak boleh diproses oleh layanan tersebut.

1. Pasang dependensi ekstraksi/OCR lokal: `python -m pip install -r tools/rag/requirements.txt`.
2. Ekstrak dokumen; halaman PDF tanpa text layer diproses OCR lokal:
   ```powershell
   python tools/rag/prepare_sources.py "C:\path\Modul ajar Activity Diagram.pdf" "C:\path\Modul ajar Activity Diagram 2.pdf" "C:\path\OMG UML 2.5.1.pdf"
   ```
   Untuk OMG UML, skrip membatasi ekstraksi pada bab *Activities* dan bagian notasi *Actions* yang relevan. Hasil teks disimpan di `storage/app/private/rag/sources/` dan tidak masuk Git.
3. Jalankan migrasi, lalu indeks setiap hasil ekstraksi:
   ```powershell
   php artisan migrate
   php artisan rag:index-directory mahasiswa
   php artisan rag:index storage/app/private/rag/sources/Modul_ajar_Activity_Diagram.txt --title="Modul Ajar Activity Diagram" --key=modul-activity
   php artisan rag:index storage/app/private/rag/sources/Modul_ajar_Activity_Diagram_2.txt --title="Modul Ajar Activity Diagram 2" --key=modul-activity-2
   php artisan rag:index storage/app/private/rag/sources/OMG_UML_2.5.1.txt --title="OMG UML 2.5.1" --key=omg-uml-2-5-1
   ```
   Perintah folder mengindeks semua berkas Markdown secara rekursif, termasuk modul mingguan dan lampiran mahasiswa. Jalankan tiap perintah sumber PDF yang memang berhak dipakai; jangan mengindeks sumber yang belum mendapat izin.

Generator tetap menjalankan validator struktur setelah model menghasilkan diagram. Sitasi dibentuk dari metadata chunk; skor minimum `0.42` hanya nilai awal dan perlu dikalibrasi dengan set pertanyaan uji, termasuk kasus tanpa jawaban di sumber. Materi yang tersedia belum menjadi sumber kebahasaan KBBI atau aturan imbuhan meN-; aturan meN- tetap konvensi lokal ADAPT sampai sumber morfologi resmi ditambahkan.

### Cara Menjalankan Aplikasi
1. **Kloning Repositori:**
   ```bash
   git clone https://github.com/username/ADAPt.git
   cd ADAPt
   ```
2. **Instalasi Dependensi PHP (Composer):**
   ```bash
   composer install
   ```
3. **Inisialisasi Konfigurasi & Database:**
   Salin `.env.example` menjadi `.env`, isi `GEMINI_API_KEY` dan konfigurasi database (`adapt_db` untuk MySQL sesuai lingkungan pengembangan, atau `DB_CONNECTION=sqlite` jika ingin memakai SQLite bawaan `.env.example`), lalu jalankan migrasi:
   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan migrate
   ```
4. **Instalasi Dependensi Frontend & Kompilasi Aset:**
   ```bash
   npm install
   npm run build
   ```
5. **Menjalankan Server Pengembangan:**
   ```bash
   php artisan serve
   ```
   Aplikasi ADAPt dapat diakses melalui browser pada alamat: `http://127.0.0.1:8000`.

6. **Menjalankan Pengujian Otomatis:**
   ```bash
   php tests/run_all_feature_tests.php
   # atau menggunakan PHPUnit bawaan
   php artisan test
   ```

## 8. Cara Menggunakan ADAPt

### Generator
1. Buka menu **Generator** (`/generator`).
2. Masukkan narasi proses bisnis pada kolom teks masukan.
3. Klik tombol **"Rancang Diagram"**.
4. Sistem akan menampilkan pratinjau visual diagram SVG, partisi aktor (*swimlane*), serta peringatan validasi sintaksis.
5. Klik tombol **"Unduh Berkas Draw.io (.drawio)"** untuk mengekspor hasil ke diagrams.net.

### Auditor
1. Buka menu **Auditor** (`/auditor`).
2. Unggah gambar Activity Diagram yang ingin dievaluasi (format PNG/JPG).
3. Masukkan narasi atau skenario proses acuan pada kolom teks.
4. Klik tombol **"Jalankan Audit"**.
5. Sistem menyajikan tabel temuan diagnostik (*findings*), lokasi node, bukti ketidaksesuaian, sitasi dari dokumen yang terindeks, dan rekomendasi perbaikan.
6. Pengguna dapat meninjau rekomendasi dan mengunduh diagram hasil revisi.

## 9. Status dan Pengujian Sistem

Pengujian sistem ADAPt telah dilakukan secara komprehensif pada berbagai skenario:
- **Pengujian Narasi Linier & Percabangan:** Teruji pada alur e-commerce (login, pilih barang, verifikasi sandi, bayar).
- **Pengujian Konkurensi Paralel (Fork & Join):** Teruji pada skenario manufaktur pabrik (Lini A & Lini B berjalan simultan hingga titik perakitan).
- **Pengujian Ambiguitas & Kasus Batas:** Teruji pada skenario narasi terlalu singkat (< 20 karakter) di mana sistem secara benar meminta klarifikasi detail proses, serta narasi percabangan dinamis yang diproses secara utuh menjadi diagram UML valid.
- **Pengujian Multimodal Vision:** Teruji pada pembacaan diagram gambar terhadap narasi acuan.
- **Pengujian Keamanan Guardrails:** Teruji terhadap 6 skenario serangan siber (Direct & Indirect Prompt Injection, Path Traversal, XSS Injection).

Seluruh pengujian otomatis dapat dijalankan melalui berkas `tests/run_all_feature_tests.php`.

## 10. Keamanan dan Batasan Sistem

ADAPt menerapkan pengamanan berlapis melalui:
1. **Validasi input:** panjang narasi dan format/ukuran gambar divalidasi Laravel.
2. **Batasan prompt:** narasi dan dokumen rujukan diperlakukan sebagai data, bukan instruksi sistem.
3. **Grounding:** temuan Auditor memerlukan ID chunk yang benar-benar ditemukan oleh retriever.
4. **Validasi output:** edge dinormalisasi, JSON diperiksa ulang, dan UML divalidasi deterministik.
5. **Sanitasi struktur:** label, node structural, dan koneksi tidak valid dibersihkan.
6. **Validasi XML:** berkas `.drawio` diperiksa sebelum disajikan atau disimpan.
7. **Human-in-the-loop:** pengguna meninjau hasil, mengunduh revisi, dan menghapus riwayat secara eksplisit.

### Batasan Sistem
- AI dapat menghasilkan interpretasi yang tidak sesuai dengan maksud narasi jika deskripsi pengguna terlalu ambigu.
- Diagram yang valid secara struktur topologi belum tentu optimal secara proses bisnis dunia nyata.
- Gambar diagram yang buram atau beresolusi sangat rendah dapat mengurangi akurasi deteksi visual auditor.
- ADAPt berfungsi sebagai alat bantu pembelajaran (*learning companion*), bukan sebagai pengganti dosen atau pemahaman konseptual mahasiswa mengenai UML.

## 11. Status Pengembangan

Seluruh komponen fungsional inti dan artefak mata kuliah (Minggu 1 s.d. Minggu 16) telah diimplementasikan, dievaluasi, dan didokumentasikan:

| Fitur / Komponen | Status | Catatan & Bukti Implementasi |
|---|:---:|---|
| **Generator (Text-to-Diagram)** | **Selesai** | Mengubah narasi proses bisnis menjadi draf Activity Diagram berstruktur JSON dan menerapkan konvensi kata kerja aktif ADAPT; sumber morfologi resmi untuk sitasi belum dilampirkan. |
| **Auditor (Multimodal Vision)** | **Selesai** | Memeriksa gambar diagram terhadap narasi acuan menggunakan Gemini 3.6 Flash Vision dan audit berbasis sumber, menghasilkan temuan audit (*findings*) beserta rekomendasi perbaikan. |
| **Validasi Graf Topologi** | **Selesai** | Terpasang pada `UmlValidatorService.php` (mengecek keabsahan Initial Node, Activity Final Node, node terisolasi, guard condition pada Decision Node, serta sinkronisasi Fork/Join). |
| **Pembentukan XML diagrams.net** | **Selesai** | Terpasang pada `DrawioXmlService.php` dan `GraphLayoutService.php` menggunakan kalkulasi koordinat visual Dagre; berkas XML valid dan dapat langsung dibuka di diagrams.net. |
| **Grounding Referensi** | **Selesai & Terindeks** | `UmlReferenceService.php` menyediakan katalog aturan lokal; Generator dan Auditor mengambil chunk dokumen terindeks (`116` chunk dari 3 sumber pada MySQL `adapt_db` / SQLite) melalui `gemini-embedding-001` dan *cosine similarity*. |
| **Agentic Workflow** | **Selesai** | Terdokumentasi pada `analisis-workflow-vs-agen.md` dengan *Hybrid Architecture* (pipeline workflow linier dipadukan dengan siklus ReAct terkendali `max_steps = 3` saat validator menemukan pelanggaran graf). |
| **Guardrails & Keamanan** | **Selesai** | Terdokumentasi pada `guardrails.md` dengan 5 lapis pengamanan aktif: Input Regex Gateway, Prompt XML Boundary, Tool Directory Jail, Output XSS Sanitization, dan Human-in-the-Loop Preview Modal. |

