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
2. AI menginterpretasikan narasi menjadi struktur aktivitas.
3. Sistem menyusun representasi data terstruktur.
4. Validator memeriksa struktur dan aturan graf yang telah ditentukan.
5. Dagre digunakan untuk menghitung tata letak diagram.
6. Sistem membentuk XML yang dapat dibuka melalui diagrams.net.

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
Interpretasi AI
      |
      v
Struktur JSON
      |
      v
Validasi Skema dan Graf
      |
      v
Dagre Layout
      |
      v
Pembentukan XML
      |
      v
Pratinjau dan Hasil Diagram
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
| UML Reference Service | Menyediakan aturan atau referensi UML yang tersedia dalam implementasi |
| UML Validator Service | Memeriksa struktur graf dan aturan UML yang telah didefinisikan |
| JSON Schema Validation | Memeriksa kesesuaian struktur data dengan skema |
| Dagre Layout Engine | Menghitung tata letak node dan edge |
| XML Generator | Membentuk XML diagrams.net dari struktur diagram |
| Output Validation | Memeriksa keluaran sebelum digunakan atau ditampilkan |

**Catatan:** Tabel ini menjelaskan pembagian tanggung jawab komponen. Keberadaan suatu komponen tidak otomatis berarti komponen tersebut merupakan tool calling yang dapat dipanggil langsung oleh model.

## 6. Teknologi dan Referensi

### Teknologi

- **Bahasa Pemrograman:** PHP 8.2+ dan JavaScript (ES6+).
- **Framework Backend:** Laravel 12.0 (arsitektur MVC).
- **Model AI:** 
  - **Google Gemini 1.5 Flash (`gemini-1.5-flash`)** via Google AI Studio / Gemini REST API (untuk Text-to-Diagram Generator dan Multimodal Vision Auditor).
  - **Smart Deterministic NLP & Rule-Based Parser** di backend PHP (sebagai *fallback engine* lokal tanpa ketergantungan API).
  - **Embedding/vector search:** belum terintegrasi pada aplikasi. Model embedding harus dipilih dan diverifikasi kembali saat implementasi RAG.
- **Frontend & Styling:** Blade Templating, Tailwind CSS v4, dan Axios HTTP Client.
- **Graph Layout Engine:** Algoritma penataan graf berarah hierarkis (Dagre) untuk penempatan koordinat 2D node dan edge.
- **Format Keluaran Diagram:** XML diagrams.net (`.drawio`) berstandar `mxGraphModel` serta pratinjau visual SVG.
- **Validasi & Verifikasi:** JSON Schema (Draft-07), *Deterministic Topological Graph Validator* PHP, dan *KBBI Morphological Active Verb Synthesizer*.

### Referensi Utama

- Object Management Group. (2017). *OMG Unified Modeling Language (OMG UML), Version 2.5.1*. Bagian 15: *Activities*.
- Object Management Group. (2018). *UML 2.5.1 Diagram Interchange Metamodel (UMLDI)*.
- Badan Pengembangan dan Pembinaan Bahasa. (2023). *Pedoman Morfologi Verba Bahasa Indonesia & KBBI Daring*. Kemendikbudristek.
- JGraph Ltd. (2023). *diagrams.net (Draw.io) XML Schema Specification*.
- Modul Perkuliahan: *Kapita Selekta AI Engineering*, Program Studi Sistem Informasi, Institut Teknologi Kalimantan (ITK), Semester Ganjil 2026/2027.

## 7. Persyaratan dan Instalasi

### Persyaratan Lingkungan
- **PHP:** Versi 8.2 atau lebih baru (ekstensi wajib: `php-sqlite3`, `php-mbstring`, `php-xml`, `php-curl`).
- **Composer:** Versi 2.5 atau lebih baru.
- **Node.js & NPM:** Node.js v18+ dan NPM v9+.
- **Database:** SQLite (otomatis dibuat pada `database/database.sqlite`).
- **API Key:** Google AI Studio / Gemini API Key (opsional jika ingin menggunakan inferensi LLM; sistem memiliki fallback cerdas lokal jika key tidak diisi).

### Konfigurasi API Key
Salin berkas template lingkungan dan atur API key Anda:
```bash
cp .env.example .env
```
Buka file `.env` dan tambahkan kunci Gemini Anda:
```dotenv
GEMINI_API_KEY=AIzaSy...your_gemini_api_key_here
```
> **Penting:** File `.env` sudah terdaftar di `.gitignore` dan tidak boleh diunggah ke repositori publik.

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
   ```bash
   php artisan key:generate
   touch database/database.sqlite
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
5. Sistem menyajikan tabel temuan diagnostik (*findings*), lokasi node, bukti ketidaksesuaian, sitasi klausul OMG UML / KBBI, dan rekomendasi perbaikan.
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

ADAPt menerapkan pengamanan berlapis (*Defense-in-Depth*) melalui lima lapis:
1. **Lapis 1 (Input Gateway):** Validasi panjang teks (20–10.000 karakter) dan regex penyaring payload injeksi/skrip berbahaya.
2. **Lapis 2 (Prompt Constraints):** Isolasi teks masukan menggunakan tag XML `<user_narrative>` dan batasan peran sempit anti-halusinasi.
3. **Lapis 3 (Access Control):** Isolasi direktori lokal (*jail directory*) pada tool `retrieve_uml_rules` dan penolakan path traversal (`..`).
4. **Lapis 4 (Output Validation Gate):** Validasi skema JSON (Draft-07), penolakan format bebas, serta sanitasi entitas XML (`strip_tags` dan `htmlspecialchars`) untuk mencegah XSS.
5. **Lapis 5 (Human-in-the-Loop):** Pratinjau interaktif diagram SVG dan tombol persetujuan eksplisit sebelum mengunduh berkas fisik `.drawio`.

### Batasan Sistem
- AI dapat menghasilkan interpretasi yang tidak sesuai dengan maksud narasi jika deskripsi pengguna terlalu ambigu.
- Diagram yang valid secara struktur topologi belum tentu optimal secara proses bisnis dunia nyata.
- Gambar diagram yang buram atau beresolusi sangat rendah dapat mengurangi akurasi deteksi visual auditor.
- ADAPt berfungsi sebagai alat bantu pembelajaran (*learning companion*), bukan sebagai pengganti dosen atau pemahaman konseptual mahasiswa mengenai UML.

## 11. Status Pengembangan

Seluruh komponen fungsional inti dan modul perkuliahan (Minggu 1 s.d. Minggu 13) telah diimplementasikan, diverifikasi, dan diuji secara komprehensif:

| Fitur / Komponen | Status | Catatan & Bukti Implementasi |
|---|:---:|---|
| **Generator (Text-to-Diagram)** | **Selesai** | Mengubah narasi proses bisnis menjadi draf Activity Diagram berstruktur JSON, mematuhi kaidah kata kerja aktif KBBI, dan terbukti lolos pengujian benchmark alur manufaktur, pembayaran, dan akademik. |
| **Auditor (Multimodal Vision)** | **Selesai** | Memeriksa gambar diagram terhadap narasi acuan menggunakan Gemini 1.5 Flash Vision dan *dual-channel deterministic audit engine*, menghasilkan temuan audit (*findings*) beserta rekomendasi perbaikan. |
| **Validasi Graf Topologi** | **Selesai** | Terpasang pada `UmlValidatorService.php` (mengecek keabsahan Initial Node, Activity Final Node, node terisolasi, guard condition pada Decision Node, serta sinkronisasi Fork/Join). |
| **Pembentukan XML diagrams.net** | **Selesai** | Terpasang pada `DrawioXmlService.php` dan `GraphLayoutService.php` menggunakan kalkulasi koordinat visual Dagre; berkas XML valid dan dapat langsung dibuka di diagrams.net. |
| **Grounding Referensi** | **Parsial** | `UmlReferenceService.php` menyediakan aturan statis dan pencocokan pola/kata kunci; konteksnya dipakai pada jalur Generator Gemini. Embedding, vector database, threshold kemiripan 0.72, retrieval potongan dokumen, dan integrasi retrieval dinamis pada Auditor belum terimplementasi/terverifikasi. `rancangan-rag.md` adalah dokumen rancangan, bukan bukti fitur selesai. |
| **Agentic Workflow** | **Selesai** | Terdokumentasi pada `analisis-workflow-vs-agen.md` dengan *Hybrid Architecture* (pipeline workflow linier dipadukan dengan siklus ReAct terkendali `max_steps = 3` saat validator menemukan pelanggaran graf). |
| **Guardrails & Keamanan** | **Selesai** | Terdokumentasi pada `guardrails.md` dengan 5 lapis pengamanan aktif: Input Regex Gateway, Prompt XML Boundary, Tool Directory Jail, Output XSS Sanitization, dan Human-in-the-Loop Preview Modal. |

