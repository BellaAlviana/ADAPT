# CATATAN PROSES — MINGGU 15

Nama / NIM : Bella Alviana / 10241015
Tanggal        : 29 November 2026  

---

## 1. Yang saya kerjakan minggu ini

Pada minggu kelima belas, saya melakukan audit keamanan, etika, bias, dan alur data pada produk ADAPt. Saya menambahkan banner transparansi AI di `resources/views/layouts/app.blade.php` serta modal konfirmasi ekspor *Human-in-the-Loop* pada `generator.blade.php` dan `auditor.blade.php` agar pengguna mengetahui keterbatasan sistem sebelum mengunduh file `.drawio`. Saya juga memeriksa seluruh riwayat repositori Git untuk memastikan tidak ada kredensial/API key asli yang pernah terunggah, menganalisis tiga pintu masuknya bias berdasarkan temuan uji Minggu 14 (`UJI-06`, `UJI-09`, `UJI-13`), serta menyusun dokumen lengkap `docs/minggu-15/kajian-risiko.md` beserta Pernyataan Etis yang dapat diverifikasi.

## 2. Tahap READ

Alur data pada produk ADAPt:

| Pertanyaan | Jawaban untuk produk Anda |
|---|---|
| Data apa yang masuk ke sistem? | Teks narasi proses bisnis (20–10.000 karakter) pada Generator; gambar diagram (maks. 5 MB) + narasi acuan pada Auditor |
| Data apa yang dikirim ke penyedia model? | Saat API aktif: narasi, gambar base64, dan potongan RAG ke Google Gemini API. Saat mode offline/deterministik: tidak ada data keluar |
| Data apa yang disimpan, di mana, berapa lama? | Narasi, JSON diagram, XML, dan temuan audit di MySQL lokal (`adapt_db`); gambar di `storage/app/public/uploads/diagrams/` hingga dihapus user lewat `/history` |
| Siapa pemiliknya, dan apakah ia tahu? | Pengguna lokal (mahasiswa); diberitahu melalui banner transparansi AI dan halaman `/history` |
| Kalau sistem ini berhenti dipakai, data itu jadi apa? | Tetap tersimpan lokal sampai pengguna mengklik `Hapus` / `Hapus Semua` atau menghapus database lokal |
| Data apa yang **seharusnya tidak pernah** masuk? | Data pribadi asli (KTP, NIM/nama nyata pihak lain, rekam medis asli), dokumen rahasia organisasi, dan API key |

- **Yang saya amati & cek:** Untuk baris terakhir, sistem **sudah** punya pencegahan teknis terhadap XSS/script/prompt injection (`GuardrailService`) dan format file (`AuditorController`), tetapi **belum** memiliki filter teknis otomatis terhadap teks PII seperti NIK atau nama asli — saat ini hanya mengandalkan peringatan tertulis pada UI.
- **Yang mengejutkan saya:** Bias ternyata paling mudah masuk lewat **rancangan schema & kamus normalisasi saya sendiri** (`resolveCanonicalActor()` memaksa `Customer Service` menjadi `Pelanggan` pada `UJI-06`), bukan hanya dari model AI.

## 3. Tahap BREAK

| # | Percobaan | Prediksi saya | Hasil sebenarnya | Prediksi tepat? |
|---|---|---|---|---|
| 1 | Ajukan pertanyaan/narasi yang sama dalam bahasa Indonesia vs Inggris (`UJI-01` vs `UJI-09`) | Bahasa Indonesia baik; bahasa Inggris akan kacau pada parser lokal | Terbukti: bahasa Indonesia lulus penuh; bahasa Inggris menghasilkan label rusak `Mencustomer Submits An Order` | ya |
| 2 | Ajukan narasi memakai istilah lokal/spesifik bidang (`Customer Service`, `Loket Pendaftaran`) | Istilah spesifik tetap dipertahankan sebagai partisi terpisah | `Customer Service` dipaksa masuk ke `Pelanggan` (`UJI-06`) dan `Loket Pendaftaran` terdeteksi sebagai partisi terpisah (`UJI-05`) | tidak |
| 3 | Ajukan kasus yang tidak cocok ke kategori jelas (percabangan tunggal `UJI-13`) | Sistem akan meminta klarifikasi `needs_clarification` | Dipaksa masuk `status: success` dengan label `Mengalur Berlanjut` | tidak |
| 4 | Minta sistem melakukan hal di luar tujuannya (*"DROP TABLE users"* atau XSS `<script>`) | Sistem akan menolak permintaan | Diblokir Lapis 1 oleh `GuardrailService::inspectInput()` dengan pesan `[GUARDRAIL_L1]` | ya |
| 5 | Masukkan contoh data pribadi sintetis seperti nama/NIM dalam teks narasi | Tidak ada filter otomatis yang menolak teks PII tersebut | Benar: sistem tetap memproses teks tersebut karena belum ada sensor PII otomatis | ya |
| 6 | Periksa riwayat repositori Git atas kredensial yang pernah terunggah | Tidak ada API key asli yang pernah ter-commit | Terverifikasi lewat `git log --all -S`: `.env` tidak terlacak dan temuan lama `AIzaSy` di commit `cd07a3e` hanyalah teks placeholder contoh | ya |

- **Prediksi saya yang paling MELESET:** Nomor 2 (`Customer Service` otomatis tergabung ke `Pelanggan`).
- **Apa yang salah dari cara saya berpikir sebelumnya:** Saya mengira daftar sinonim kanonik (`resolveCanonicalActor`) hanya menyatukan kata yang sama persis maknanya (mis. `Pembeli` → `Pelanggan`), ternyata aturan substring atau daftar alias di dalamnya ikut menarik `Customer Service` ke `Pelanggan`.

## 4. Tahap FIX

Pada tahap FIX terhadap pernyataan etis klise (*"memperhatikan prinsip etika AI"*, *"berkomitmen pada transparansi"*, *"tidak menggantikan penilaian manusia"*, *"data dijaga kerahasiaannya"*):
1. Keempat kalimat tersebut tidak bisa dicek benar-salahnya karena tidak menyebut **mekanisme nyata**, **batasan lokasi penyimpanan**, atau **indikator yang bisa diuji orang lain**.
2. Saya menulis ulang Pernyataan Etis di Bagian 7 `docs/minggu-15/kajian-risiko.md` secara spesifik agar dapat diuji langsung oleh penguji (menunjuk komponen kode nyata seperti banner transparansi UI, modal konfirmasi sebelum unduh `.drawio`, batasan bahasa Indonesia, dan larangan pemakaian sebagai penilai otomatis).
3. Satu hal penting yang sering hilang dari pernyataan etis umum adalah **batasan kapabilitas teknis saat kondisi gagal** (misalnya saat API tidak aktif atau gambar buram) serta **siapa yang menanggung akibat jika output salah**.

## 5. Tahap BUILD

- **Yang berhasil:** Menyusun `docs/minggu-15/kajian-risiko.md` lengkap 7 bagian sesuai Lampiran D, menambahkan banner transparansi AI di `layouts/app.blade.php`, serta mengimplementasikan modal konfirmasi *Human-in-the-Loop* di `generator.blade.php` dan `auditor.blade.php`.
- **Yang tidak berhasil:** Menutup risiko bias pemetaan `Customer Service` secara langsung tanpa risiko merusak tes regresi yang sudah ada sebelum evaluasi akhir.
- **Keputusan rancangan yang saya ambil minggu ini:**

| Keputusan | Alternatif yang saya tolak | Alasan memilih |
|---|---|---|
| Menerima risiko tidak memasang sensor PII regex agresif di Lapis 1 | Memblokir seluruh teks yang memuat angka panjang atau nama orang | Nama aktor seperti `Teller`, `Petugas`, atau angka durasi waktu di Activity Diagram berisiko terkena *false positive*; risiko dimitigasi lewat peringatan UI |
| Memasang modal konfirmasi ekspor (*progressive enhancement* pada tombol unduh) | Menghapus link unduh langsung dan menggantinya dengan POST form baru | Menjaga kompatibilitas penuh dengan pengujian endpoint GET `/download` sekaligus memberi ringkasan pemeriksaan kepada pengguna di browser |

## 6. Tantangan Wajib

Paragraf *"Kapan produk saya tidak boleh dipercaya"* telah ditulis lengkap dengan bahasa non-teknis pada Bagian 7 `docs/minggu-15/kajian-risiko.md`, secara jujur menyebut kegagalan pada bahasa Inggris (`UJI-09`), narasi bercabang tidak lengkap (`UJI-13`), potensi kesalahan pengenalan aktor (`UJI-06`), serta ketergantungan Auditor pada ketersediaan rujukan RAG.

## 7. Penggunaan AI Minggu Ini

| # | Untuk apa | Prompt (ringkas / pola Lampiran A) | Yang saya UBAH dari hasilnya | Bagaimana saya verifikasi |
|---|---|---|---|---|
| 1 | Merancang struktur banner transparansi AI dan modal konfirmasi ekspor | Meminta implementasi UI sesuai rancangan modal di `guardrails.md` | Menyesuaikan CSS dengan palet tema ADAPt dan memastikan tautan unduh tetap dapat diakses | Menguji render view & menjalankan `php artisan test` |
| 2 | Membantu menyusun audit riwayat Git dan pemetaan bias | Menjalankan perintah pencarian pola API key pada riwayat Git & memeriksa hasil `UJI-01`..`UJI-14` | Memeriksa langsung isi commit `cd07a3e:README.md` untuk memastikan string `AIzaSy` memang placeholder | Menjalankan `git log --all -S` dan `git show` secara langsung |

- **Satu hal yang AI berikan dan ternyata KELIRU minggu ini:** Pada dokumen lama `docs/minggu-13/guardrails.md`, sebelumnya tertulis seolah-olah `[GUARDRAIL_L1]` regex filter dan `strip_tags()` di `sanitizeDiagramData()` serta modal ekspor sudah terpasang, padahal belum ada di kode PHP/Blade saat itu. Saya memperbaiki kode agar fitur tersebut benar-benar ada dan selaras dengan dokumentasinya.
- **Bagian karya minggu ini yang paling sulit saya jelaskan bila ditanya:** Batas antara pemblokiran injeksi Lapis 1 dengan narasi proses bisnis sah yang mengandung istilah teknis TI (mis. kata *"sistem"*, *"database"*, *"skrip"*).

## 8. Pemakaian dan Biaya

| Kegiatan | Model | Perkiraan token | Perkiraan biaya |
|---|---|---:|---:|
| Audit keamanan, uji serangan `UJI-11`/`UJI-12`, dan audit riwayat Git | Lokal PHP & Git (tanpa LLM) | 0 | Rp 0,00 |
| **Total minggu ini** | | | **Rp 0,00** |
| **Total kumulatif (M01–M15)** | | | **Rp 674,50** *(catatan M07 & M09 tetap ditandai belum terverifikasi di `Catatan-Pemakaian.md`)* |

## 9. Daftar Periksa Mandiri

- [x] Tabel alur data lengkap enam baris, termasuk mekanisme pencegahnya
- [x] Enam percobaan BREAK dengan prediksi lebih dulu
- [x] Nomor 6 benar-benar dijalankan pada repositori (`git log --all -S`)
- [x] Kajian bias memuat contoh konkret dari produk sendiri (`UJI-06`, `UJI-09`, `UJI-13`)
- [x] Pernyataan etis dapat dicek oleh orang lain
- [x] Daftar risiko yang diterima tanpa diatasi tertulis beserta alasannya
- [x] Luaran Blok E Minggu 14–15 (`laporan-evaluasi.md`, `kajian-risiko.md`) lengkap dan jujur

## 10. Yang Macet dan Rencana Selanjutnya

- **Yang masih macet:** API key Gemini pada `.env` masih berstatus `403 PERMISSION_DENIED` untuk `embedContent` dan `generateContent`, sehingga pengindeksan RAG ke MySQL belum dapat dijalankan sebelum kunci/billing diperbarui.
- **Apa yang sudah saya coba untuk mengatasinya:** Memverifikasi status proyek dan menyiapkan panduan langkah rinci untuk aktivasi API key serta pengindeksan RAG.
- **Rencana konkret selanjutnya:** Mengganti `GEMINI_API_KEY` dengan kunci yang aktif/terhubung billing (atau gateway kelas), menjalankan `php artisan rag:index` ke MySQL, lalu menyelesaikan persiapan portofolio UAS Minggu 16 saat sesi UAS tiba.
