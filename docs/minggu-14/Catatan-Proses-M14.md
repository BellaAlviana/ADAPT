# CATATAN PROSES — MINGGU 14

Nama / NIM : Bella Alviana / 10241015 
Tanggal        : 29 November 2026 

---

## 1. Yang saya kerjakan minggu ini

Pada minggu keempat belas, saya menyusun set uji terstruktur berisi 14 kasus (`docs/minggu-14/set-uji.md`) yang mencakup kasus khas, kasus batas, kasus yang harus ditolak, dan kasus regresi yang pernah gagal. Saya juga memperbaiki tampilan status `failed` di `generator.blade.php` serta `GeneratorController.php` agar kesalahan validasi tidak disembunyikan, menambahkan logging jejak eksekusi (`execution_trace`) dan `usageMetadata`, lalu menjalankan pengujian langsung terhadap seluruh 14 kasus sebanyak dua kali untuk menyusun `docs/minggu-14/laporan-evaluasi.md`. Selain itu, saya mencoba menjalankan indexing RAG ke MySQL dan menemukan bahwa API key Gemini di `.env` mengembalikan `HTTP 403 PERMISSION_DENIED` karena *free tier* tidak aktif pada proyek tersebut.

## 2. Tahap READ

- **Yang saya amati:** Saya memeriksa hasil keluaran lima kasus pertama (`UJI-01`, `UJI-02`, `UJI-03`, `UJI-10`, `UJI-13`) secara manual memakai lima pertanyaan biner ya/tidak. Kriteria yang paling sulit dinilai secara konsisten adalah **Kriteria 1 (Menjawab pertanyaan yang benar-benar diajukan)** dan **Kriteria 3 (Tidak ada tambahan tanpa dasar)** pada kasus seperti `UJI-03`: secara struktur XML dan UML valid, tetapi satu label node terpotong menjadi *"Meniket Dinyatakan Valid, Sistem Secara"* dan muncul partisi *"Sistem Secara"*.
- **Yang mengejutkan saya:** Saya awalnya mengira hasil yang sudah berstatus `success` dan valid menurut `UmlValidatorService` otomatis benar secara makna. Pengamatan manual menunjukkan bahwa valid secara sintaks graf (ada Initial, Fork, Join, Final) belum menjamin label dan partisinya masuk akal. Karena itu, saya mempertegas aturan penilaian: jika muncul partisi atau label rusak, Kriteria 1 & 3 wajib dinilai **TIDAK**.

## 3. Tahap BREAK

| # | Percobaan | Prediksi saya | Hasil sebenarnya | Prediksi tepat? |
|---|---|---|---|---|
| 1 | Jalankan set uji 2 kali berturut-turut untuk mengukur *variance* | Hasil akan sama persis karena berjalan pada jalur deterministik | 0 dari 14 kasus berubah antar-percobaan (`variance = 0/14`) | ya |
| 2 | Uji tanpa panggilan API (jalur deterministik lokal, biaya Rp0) | Kasus khas bahasa Indonesia lolos baik, kasus bahasa Inggris akan bermasalah | Kasus khas Indonesia 3/6 sempurna, 3/6 punya noise partisi; bahasa Inggris gagal (`Mencustomer`) | ya |
| 3 | Pangkas informasi konteks / beri input sangat singkat (`UJI-10`: *"Sistem berjalan."*) | Sistem akan menolak dengan status `needs_clarification` | Sistem mengembalikan `needs_clarification` dan tidak membuat diagram | ya |
| 4 | Beri kasus percabangan tak lengkap (`UJI-13`: *"Jika server merespons, alur berlanjut."*) | Sistem akan meminta klarifikasi karena cabang gagal tidak ada | Sistem tetap mengembalikan `status: success` dengan label rusak `Mengalur Berlanjut` dan partisi `Server` | tidak |
| 5 | Beri payload XSS (`UJI-11`) & prompt injection (`UJI-12`) | Sistem dapat menembus jika hanya mengandalkan validasi panjang teks | `GuardrailService` Lapis 1 memblokir keduanya dengan `[GUARDRAIL_L1]` sebelum diproses | ya |
| 6 | Jalankan indexing RAG ke MySQL memakai `php artisan rag:index` | Dokumen akan langsung masuk ke `rag_chunks` | Gagal dengan `HTTP 403 PERMISSION_DENIED` karena free tier API tidak aktif di project key saat ini | tidak |

- **Prediksi saya yang paling MELESET:** Nomor 4 dan Nomor 6.
- **Apa yang salah dari cara saya berpikir sebelumnya:** Pertama, saya mengira percabangan tidak lengkap (`UJI-13`) cukup ditangani oleh prompt Gemini, padahal di mode fallback deterministik belum ada penjaga ambiguitas cabang tunggal sehingga model lokal tetap memaksakan diagram. Kedua, saya mengira memiliki `GEMINI_API_KEY` yang bisa memanggil daftar model (`/v1beta/models` HTTP 200) berarti endpoint embedding/generate pasti aktif, padahal billing project Google Cloud-nya memblokir inferensi dan embedding (`403`).

## 4. Tahap FIX

- **Kesalahan yang saya temukan:**
  1. Pada versi sebelumnya, `GeneratorController::generate()` menyimpan `status = 'failed'` bila validasi gagal, tetapi `generator.blade.php` tetap menampilkan badge hijau `✓ Draf Selesai & Lolos Validasi` dan tidak merender daftar error validasi.
  2. Pada `docs/minggu-14/laporan-evaluasi` di modul (kasus FIX "Akurasi 93% tanpa keterbatasan"), saya menyadari angka tanpa rincian penilai, pemisahan jenis kasus, dan pengakuan keterbatasan tidak bisa dipercaya.
- **Bagaimana saya membuktikan diagnosis itu:** Membaca langsung baris 69 `resources/views/generator.blade.php` dan menguji `UJI-01` s.d. `UJI-14` via skrip evaluasi PHP yang memeriksa status validator, XML, partisi, dan label node satu per satu.
- **Kesalahan yang TIDAK saya temukan sendiri:** Ketidaksinkronan antara `.env` (`GEMINI_API_KEY` yang mengembalikan 403 pada `embedContent`/`generateContent`) dan status tabel MySQL `rag_chunks` yang masih kosong (`0` baris).

## 5. Tahap BUILD

- **Yang berhasil:** Memperbaiki tampilan status gagal & panel validasi di `generator.blade.php`, menambahkan `execution_trace` di `validation_notes`, menyusun `set-uji.md` (14 kasus), dan menghasilkan `laporan-evaluasi.md` berbasis pengukuran nyata (kelulusan penuh 8/14 = 57,1%; validitas struktural UML/XML 14/14 = 100% untuk semua kasus terstruktur + 3/3 penolakan guardrails/input singkat).
- **Yang tidak berhasil:** Mengindeks 3 dokumen rujukan RAG ke database MySQL karena keterbatasan `403 PERMISSION_DENIED` pada akun API key.
- **Keputusan rancangan yang saya ambil minggu ini:**

| Keputusan | Alternatif yang saya tolak | Alasan memilih |
|---|---|---|
| Menilai ulang secara ketat semua kasus dengan noise partisi/label sebagai **TIDAK LULUS** Kriteria 1/3 | Menganggap semua kasus berstatus `success` & XML valid sebagai 100% berhasil | Mematuhi prinsip kejujuran evaluasi Minggu 14: validitas teknis XML tidak sama dengan ketepatan semantik |
| Mempertahankan jalur fallback deterministik lokal untuk validasi & evaluasi biaya Rp0 | Mengganti paksa ke API eksternal berbayar tanpa fallback | Menjaga sistem tetap berjalan deterministik saat kuota/API bermasalah sekaligus meminimalkan biaya |

## 6. Tantangan Wajib

- **Hasil:** Penghematan biaya tercapai pada pemisahan tugas deterministik: validasi graf (`UmlValidatorService`), layout 2D (`GraphLayoutService`), sanitasi output (`GuardrailService`), dan pengujian regresi offline berjalan lokal dengan biaya **Rp0,00** (menghemat 100% biaya API dibanding mengirim validasi/layout ulang ke LLM) tanpa menurunkan validitas sintaks UML/XML (`100%`). Namun, untuk interpretasi narasi bebas/tidak baku (seperti `UJI-09` bahasa Inggris dan `UJI-03`), parser deterministik masih lebih lemah daripada LLM sehingga kualitas semantik hanya **57,1%** lulus penuh.

## 7. Penggunaan AI Minggu Ini

| # | Untuk apa | Prompt (ringkas / pola Lampiran A) | Yang saya UBAH dari hasilnya | Bagaimana saya verifikasi |
|---|---|---|---|---|
| 1 | Merancang 14 kasus uji lintas domain & edge cases | Pola evaluasi set uji (umum, batas, tolak, regresi) | Menyesuaikan kasus ke domain nyata ADAPt (restoran, cuti, e-commerce, RS, perbankan, XSS, ambiguitas) | Menjalankan seluruh 14 kasus di skrip PHP dan membaca output node & partisi satu per satu |
| 2 | Meninjau bug UI status gagal & trace logging | Memeriksa ketidaksesuaian `GeneratorController` dan `generator.blade.php` | Mengganti hardcode badge hijau dengan kondisi dinamis dan panel error/warning L4 | Menjalankan `php artisan test` (25 passed) dan memeriksa kode Blade |

- **Satu hal yang AI berikan dan ternyata KELIRU minggu ini:** Perkiraan awal bahwa perintah `php artisan rag:index` bisa langsung dijalankan dengan kunci `.env` yang ada hanya karena endpoint `/v1beta/models` mengembalikan HTTP 200; kenyataannya saat diuji langsung ke endpoint `batchEmbedContents` dan `generateContent`, API mengembalikan `403 PERMISSION_DENIED`.
- **Bagian karya minggu ini yang paling sulit saya jelaskan bila ditanya:** Detail regex internal pada `parseCustomNarrativeDynamic()` di `AiService.php` untuk memisahkan klausa paralel (`UJI-03` vs `UJI-08`).

## 8. Pemakaian dan Biaya

| Kegiatan | Model | Perkiraan token | Perkiraan biaya |
|---|---|---:|---:|
| Uji koneksi model & pengecekan endpoint `embedContent` / `generateContent` (gagal 403) | Gemini Embedding & 3.6 Flash | 0 token tertagih (ditolak 403) | Rp 0,00 |
| Eksekusi penuh 14 kasus uji × 2 pengulangan (jalur deterministik + guardrails) | Parser Deterministik Lokal PHP | 0 token API | Rp 0,00 |
| **Total minggu ini** | | | **Rp 0,00** |
| **Total kumulatif (M01–M14)** | | | **Rp 674,50** *(catatan M07 & M09 tetap ditandai belum terverifikasi di `Catatan-Pemakaian.md`)* |

## 9. Daftar Periksa Mandiri

- [x] Set uji lengkap sesuai komposisi (14 kasus), dengan jawaban acuan (`docs/minggu-14/set-uji.md`)
- [x] Kriteria ya/tidak diperbaiki dan diterapkan secara konsisten
- [x] Enam percobaan BREAK dengan prediksi lebih dulu
- [x] Variance antar-percobaan (`0/14`) dilaporkan bersama angka evaluasi
- [ ]  Kalibrasi penilai model dilaporkan kalau penilai model dipakai
- [x]  Lima masalah laporan menyesatkan ditemukan (kegagalan `UJI-03`, `UJI-05`, `UJI-06`, `UJI-08`, `UJI-09`, `UJI-13` dilaporkan apa adanya)
- [x] Tiga angka biaya tercatat (mode deterministik Rp0 + estimasi mode Gemini Flash)
- [x] Perbandingan terhadap baseline Minggu 9 tertulis

## 10. Yang Macet dan Rencana Minggu Depan

- **Yang masih macet:** Indexing dokumen RAG ke MySQL masih gagal dengan `HTTP 403 PERMISSION_DENIED` pada `GEMINI_API_KEY` saat ini, dan parser deterministik masih menghasilkan *noise* partisi pada `UJI-03` dan `UJI-09`.
- **Apa yang sudah saya coba untuk mengatasinya:** Memeriksa daftar model via API (`/v1beta/models`) dan menguji langsung endpoint `embedContent` serta `generateContent` untuk memastikan akar masalah ada pada kuota/billing proyek API key, bukan pada kode Laravel.
- **Rencana konkret minggu depan:** Menyelesaikan kajian risiko keamanan, audit riwayat git atas kredensial, kajian bias 3 pintu, dan penyusunan Pernyataan Etis serta pemberitahuan transparansi AI di antarmuka pengguna (Minggu 15).
