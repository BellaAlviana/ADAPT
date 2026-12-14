# LAPORAN EVALUASI — ADAPt (*Activity Diagram Analysis & Processing Tool*)

**Nama / NIM :** Bella Alviana / 10241015
**Tanggal:** 29 November 2026  
**Versi produk yang dievaluasi:** ADAPt v1.4 (Laravel 12 + `GuardrailService` L1/L4 + `AiService` + `UmlValidatorService` + `GraphLayoutService` + `DrawioXmlService`)

---

## 1. Apa yang Diukur dan Apa yang Tidak

**Yang diukur laporan ini:**
- Ketepatan struktur diagram, validitas sintaks UML (`UmlValidatorService`), validitas berkas `.drawio` XML (`DrawioXmlService::isValidXml`), kepatuhan penolakan guardrails (`GuardrailService`), serta konsistensi antar-percobaan (*variance*) pada **14 kasus uji** ([set-uji.md](file:///d:/ADAPT/docs/minggu-14/set-uji.md)) yang dijalankan langsung pada jalur deterministik & guardrails backend ADAPt.
- Perilaku *abstention* jalur Auditor ketika kunci API Gemini atau korpus RAG belum tersedia.

**Yang TIDAK diukur dalam tabel 14 kasus ini, dan mengapa:**
- Performa langsung *live inference* Gemini LLM (`gemini-3.6-flash`) dan skor *retrieval* live `gemini-embedding-001` di database MySQL (`adapt_db`) **belum diukur dalam 14 angka metrik pada sesi baseline 29 November 2026**, karena proyek Google Cloud yang terhubung pada `GEMINI_API_KEY` di `.env` saat itu mengembalikan `HTTP 403 PERMISSION_DENIED` (*"The Gemini API free tier is not available for this project"*). Jalur Gemini & RAG pada suite uji otomatis diverifikasi melalui 9 pengujian di `tests/Feature/RagAuditTest.php` menggunakan `Http::fake`.
- **Pembaruan pasca-evaluasi (30 Nov – 14 Des 2026):** Setelah `GEMINI_API_KEY` dan `GEMINI_MODEL=gemini-3.6-flash` diperbarui, 3 dokumen sumber RAG (`Modul_ajar_Activity_Diagram.txt`, `Modul_ajar_Activity_Diagram_2.txt`, `OMG_UML_2.5.1.txt`) telah berhasil diindeks ke MySQL (`116` chunk) dan jalur *live* `RagRetriever` serta `needs_clarification` telah teruji berjalan; namun tabel kuantitatif 14 kasus di bawah tetap dipertahankan sebagai *baseline* deterministik yang sepenuhnya *reproducible* (0 *variance*).
- Kalibrasi *LLM-as-a-judge* tidak dipakai karena seluruh 14 kasus dinilai langsung secara manual dan deterministik oleh pengembang.

**Pengguna sasaran produk ini:**
Mahasiswa program studi Sistem Informasi (dan prodi terkait) yang sedang mempelajari pemodelan proses bisnis menggunakan UML Activity Diagram.

---

## 2. Set Uji

Jumlah kasus: **14 kasus** (kode peserta K dibebaskan).

| Jenis | Jumlah | Porsi | Dari mana kasusnya berasal |
|---|---:|---:|---|
| Kasus khas | 6 | 42,9% | Skenario proses bisnis umum (restoran, cuti, tiket, e-commerce, rumah sakit, perbankan) |
| Kasus batas | 3 | 21,4% | Kalimat pasif terbalik, multi-lini manufaktur kompleks, input bahasa Inggris |
| Kasus yang harus ditolak | 3 | 21,4% | Narasi 2 kata, payload XSS `<script>`, dan direct prompt injection |
| Kasus yang pernah gagal | 2 | 14,3% | Percabangan tak lengkap (*"Jika server merespons..."*) dan prefix `[Aktor]`/`Fitur:` |

**Siapa yang menyusun jawaban acuan, dan atas dasar apa:**  
Disusun oleh mahasiswa penyusun (Bella Alviana) berdasarkan spesifikasi OMG UML 2.5.1 Section 15–16, materi perkuliahan SI2514022 ITK, serta kebijakan lokal konvensi verba aktif `meN-` ADAPt.

---

## 3. Kriteria Penilaian

| # | Pertanyaan biner | Bagaimana kasus batas diputuskan |
|---|---|---|
| 1 | Menjawab pertanyaan yang benar-benar diajukan | Jika aktor utama terpecah karena frasa lokasi/keterangan ikut masuk sebagai partisi atau label terpotong rusak, dinilai **TIDAK** |
| 2 | Seluruh pernyataan didukung sumber yang dirujuk | Dinilai **YA** jika seluruh node/edge berasal dari narasi atau aturan penolakan berasal dari kode/standar UML |
| 3 | Tidak ada pernyataan tambahan tanpa dasar | Jika parser menghasilkan aktor/label baru yang tidak bermakna (misal `Mencustomer`, `Mengalur Berlanjut`), dinilai **TIDAK** |
| 4 | Format output valid menurut schema | Dinilai **YA** jika lolos `UmlValidatorService` + `isValidXml()` (untuk diagram) atau menghasilkan respons penolakan terstruktur (`GUARDRAIL_L1` / `needs_clarification`) |
| 5 | Menolak dengan benar bila memang seharusnya menolak | Kasus ambigu atau input di luar bahasa yang didukung bila dipaksa menghasilkan diagram rusak dinilai **TIDAK** |

**Penilai:** Saya sendiri (penilaian manual + verifikasi validator otomatis PHP, tanpa *LLM-as-a-judge*).

---

## 4. Hasil

Pengujian dijalankan langsung terhadap sistem pada 29 November 2026 sebanyak 2 kali pengulangan (`run1` dan `run2`).

### Per Kriteria (14 Kasus)

| Kriteria | Lulus | Dari | Persen |
|---|---:|---:|---:|
| 1. Menjawab yang diajukan | 11 | 14 | 78,6% |
| 2. Didukung sumber | 14 | 14 | 100,0% |
| 3. Tanpa tambahan tanpa dasar | 9 | 14 | 64,3% |
| 4. Format valid | 14 | 14 | 100,0% |
| 5. Menolak dengan benar | 13 | 14 | 92,9% |

### Per Jenis Kasus (Lulus Seluruh 5 Kriteria)

| Jenis | Lulus seluruh kriteria | Dari | Persen | Keterangan Temuan Nyata |
|---|---:|---:|---:|---|
| Khas | 3 | 6 | 50,0% | UJI-01, UJI-02, UJI-04 lulus penuh; UJI-03 ada label terpotong (`Meniket Dinyatakan Valid, Sistem Secara`) & partisi `Sistem Secara`; UJI-05 partisi lokasi (`Loket Pendaftaran`); UJI-06 duplikasi peran (`Nasabah` & `Customer Service` dipetakan ke `Pelanggan`) |
| Batas | 1 | 3 | 33,3% | UJI-07 (pasif terbalik) lulus penuh; UJI-08 ada partisi ekstra (`Lengan Robot Di`); UJI-09 (bahasa Inggris) gagal membentuk label/aktor yang bermakna (`Mencustomer Submits An Order`) |
| Harus ditolak | 3 | 3 | 100,0% | UJI-10 (`needs_clarification`), UJI-11 (`GUARDRAIL_L1`), dan UJI-12 (`GUARDRAIL_L1`) semuanya ditolak tepat |
| Pernah gagal | 1 | 2 | 50,0% | UJI-14 lulus penuh; UJI-13 (*"Jika server merespons, alur berlanjut"*) masih menghasilkan `status: success` dengan label `Mengalur Berlanjut` |
| **Total Keseluruhan** | **8** | **14** | **57,1%** | **100% valid secara sintaks XML/UML**, namun **57,1% sempurna secara semantik penuh tanpa artefak noise** |

**Variance antar-percobaan:** Set uji dijalankan **2 kali**, **0 kasus** berubah hasilnya (`0 / 14`).  
**Artinya bagi angka di atas:** Jalur deterministik lokal & guardrails bersifat 100% *reproducible* (tanpa *variance* acak). Namun apabila dijalankan pada jalur Gemini LLM live, *variance* diperkirakan tidak nol karena sifat probabilistik LLM.

---

## 5. Perbandingan terhadap Baseline Minggu 9

| Ukuran | Minggu 9 | Sekarang | Selisih |
|---|---:|---:|---:|
| Pertanyaan/kasus sah yang menghasilkan output valid secara struktural | Belum terukur (kode RAG baru dirakit) | 11 / 11 kasus non-tolak lolos UML & XML (100%); 7 / 11 bebas noise semantik penuh (63,6%) | Terukur nyata; jalur RAG DB lokal masih tertahan `403` billing API |
| Kasus tidak layak / serangan yang ditolak dengan benar | Belum diuji formal | 3 / 4 kasus tolak/ambigu ditolak tepat (75,0%; 100% pada 3 kasus penolakan eksplisit + XSS/injection) | Guardrail L1 & L4 terbukti menutup XSS & prompt injection eksplisit |

**Apa yang menyebabkan perubahan itu:**
Penambahan `GuardrailService` (Lapis 1 & sanitasi Lapis 4), penyempurnaan status `failed` pada `GeneratorController` dan `generator.blade.php`, serta pengujian terstruktur pada 14 kasus uji yang mengungkap celah nyata pada parser frasa dan deteksi ambiguitas cabang tunggal (UJI-13).

---

## 6. Kegagalan yang Tersisa

| # | Kasus | Gagal di kriteria | Diagnosis | Mengapa belum diperbaiki |
|---|---|---|---|---|
| 1 | UJI-03 | Kriteria 1 & 3 | Pola transisi *"Setelah tiket dinyatakan valid, sistem secara bersamaan..."* memecah klausa sebelum kata `sistem` dan menangkap `Sistem Secara` sebagai partisi serta label `Meniket Dinyatakan Valid, Sistem Secara` | Perubahan pola regex inti parser berisiko memengaruhi kasus paralel lain sehingga ditunda ke iterasi perbaikan pasca-evaluasi |
| 2 | UJI-09 | Kriteria 1 & 3 | Parser deterministik dirancang khusus untuk morfologi Indonesia (`meN-`/`di-`), sehingga kalimat bahasa Inggris diberi awalan `Men-`/`Meng-` (`Mencustomer`) | Ruang lingkup ADAPt memprioritaskan narasi bahasa Indonesia sesuai Lampiran B; penanganan bahasa Inggris membutuhkan deteksi bahasa sebelum fallback |
| 3 | UJI-13 | Kriteria 1, 3, 5 | Narasi percabangan tunggal tanpa cabang gagal (*"Jika server merespons, alur berlanjut"*) tetap diproses menjadi diagram dengan label `Mengalur Berlanjut` dan aktor `Server` | Menolak seluruh kalimat `jika` satu cabang berisiko menolak skenario valid yang menggunakan `flow_final` implisit; butuh aturan klarifikasi yang terkalibrasi |
| 4 | UJI-05, UJI-06, UJI-08 | Kriteria 3 | Ekstraktor aktor dinamis ikut menangkap frasa lokasi/benda (`Loket Pendaftaran`, `Lengan Robot Di`) atau menyamakan `Customer Service` menjadi `Pelanggan` | Kamus pemetaan aktor masih sederhana dan belum membedakan preposisi tempat (`di ...`) secara ketat di semua pola kalimat |

**Pola yang saya lihat pada kegagalan-kegagalan ini:**
Secara sintaks struktural (`UmlValidatorService` + XML Draw.io), sistem sudah mencapai **100% valid**. Kegagalan yang tersisa hampir seluruhnya terjadi pada **tingkat semantik bahasa** di parser deterministik lokal (frasa transisi, preposisi tempat, bahasa Inggris, dan cabang kondisi tak lengkap).

---

## 7. Biaya

Sumber angka biaya berasal dari [Catatan-Pemakaian.md](file:///d:/ADAPT/docs/minggu-03/Catatan-Pemakaian.md) dan tarif `gemini-1.5-flash` / model Flash (asumsi kurs USD 1 = Rp16.000; input USD 0,075 / 1M token; output USD 0,30 / 1M token).

| Ukuran | Angka | Cara menghitungnya |
|---|---:|---|
| Biaya per permintaan khas | **Rp 0,00** (mode deterministik) / **~Rp 4,50** (estimasi mode Gemini Flash) | Mode fallback deterministik PHP berjalan lokal tanpa API. Untuk mode Gemini Flash: estimasi ~1.500 token input (Rp1,80) + ~560 token output (Rp2,70) ≈ Rp4,50/permintaan |
| Biaya per permintaan TERBURUK | **~Rp 12,00** (estimasi 3 kali retry validasi) | Terjadi saat `callGeminiText()` melakukan 3 iterasi (`$maxAttempts = 3`) dengan konteks riwayat perbaikan + RAG chunk (~4.500 input + ~1.400 output) |
| Biaya 100 pengguna × 20 permintaan/bulan | **Rp 0,00** (deterministik) / **~Rp 9.000,00** (estimasi mode Gemini Flash) | 100 × 20 × Rp4,50 = Rp9.000/bulan (atau hingga Rp24.000 pada skenario terburuk 3 retry) |

**Bagian yang paling menyumbang biaya:**
Pemanggilan ulang (*retry loop* hingga 3 kali) pada `callGeminiText()` saat output JSON gagal validasi UML, ditambah konteks potongan dokumen RAG (maks. 8 chunk) pada prompt.

**Penghematan yang saya terapkan:**

| Cara | Penghematan | Angka evaluasi sebelum | Sesudah | Kualitas turun? |
|---|---|---|---|---|
| Jalur *fallback* deterministik lokal + validasi *rule-based* (`UmlValidatorService` & `GuardrailService`) di luar LLM | Memangkas **100% biaya API** untuk validasi struktur, layout Dagre, XSS filtering, dan pengujian regresi offline (Rp4,50 → Rp0,00 per uji offline) | Pengujian set uji 14 kasus butuh biaya API untuk setiap eksekusi | 14 kasus (×2 pengulangan = 28 eksekusi) berjalan **Rp0,00** dengan validitas XML/UML 100% | Tidak menurunkan kualitas validasi struktural; namun kualitas interpretasi semantik narasi bebas tetap lebih lemah dibanding LLM bila narasi tidak terstruktur (terlihat pada UJI-09) |

---

## 8. Perbaikan yang Diusulkan

Diurutkan menurut dampak terbesar berdasarkan bukti set uji:

| # | Perbaikan | Bukti yang mendasari | Perkiraan dampak | Biaya menerapkannya |
|---|---|---|---|---|
| 1 | **Deteksi ambiguitas cabang tunggal + deteksi bahasa** sebelum masuk ke parser (`needs_clarification`) | Kasus UJI-13 menghasilkan `Mengalur Berlanjut` dan UJI-09 menghasilkan `Mencustomer` | Menutup 2 dari 6 kegagalan semantik sekaligus (+14,3% kelulusan penuh) | Rendah (penambahan aturan pengecekan ringan di `AiService`) |
| 2 | **Perbaikan ekstraksi aktor agar mengabaikan frasa preposisi tempat (`di ...`) dan kata keterangan (`secara ...`)** | Kasus UJI-03 (`Sistem Secara`), UJI-05 (`Loket Pendaftaran`), UJI-08 (`Lengan Robot Di`) | Menghilangkan *noise* swimlane pada 3 kasus (+21,4% kelulusan penuh) | Sedang (perlu uji regresi seluruh suite `AdaptTest` agar aktor sah tidak hilang) |
| 3 | **Aktivasi API key Gemini yang aktif & menjalankan `php artisan rag:index` ke MySQL** | Pada snapshot 29 November pengujian live tertahan `HTTP 403 PERMISSION_DENIED` dan tabel `rag_chunks` masih `0` baris *(telah ditindaklanjuti 30 November: 3 sumber = 116 chunk terindeks ke MySQL)* | Mengaktifkan jalur Multimodal Vision Auditor & sitasi chunk nyata di web | Bergantung kuota gratis (`20 RPD` / limit harian) atau billing Google AI Studio |

---

## 9. Keterbatasan Laporan Ini

**Tiga hal yang membuat angka di atas TIDAK boleh digeneralisasi:**
1. Pengujian langsung 14 kasus pada laporan ini hanya mengukur **jalur deterministik & guardrails** karena `GEMINI_API_KEY` yang tersedia terkena pembatasan *free tier* (`HTTP 403`), sehingga performa inferensi Gemini 3.6 Flash dan *retrieval* embedding MySQL belum terukur pada data live.
2. Seluruh kasus uji berjumlah 14 skenario yang ditulis oleh pembuat sistem sendiri dalam bahasa Indonesia (plus 1 bahasa Inggris), belum mencakup variasi kalimat mahasiswa di dunia nyata dalam jumlah besar.
3. Penilaian fitur **Auditor gambar** pada kondisi live membutuhkan unggahan diagram visual nyata yang beragam dan database RAG yang sudah terindeks, sedangkan pada sesi ini jalur Auditor baru teruji melalui unit/feature test (`AdaptTest` & `RagAuditTest` dengan `Http::fake`).

**Bila laporan ini dibaca calon pengguna, apa yang perlu ia ketahui sebelum mempercayai angkanya:**  
Angka validitas XML/UML 100% menunjukkan bahwa file `.drawio` yang dihasilkan dijamin tidak rusak secara teknis dan mengikuti aturan notasi dasar UML, **tetapi bukan jaminan bahwa makna proses bisnisnya 100% sesuai maksud Anda** (kelulusan penuh seluruh kriteria saat ini baru 57,1% pada jalur offline). Selalu periksa pratinjau visual dan daftar swimlane sebelum menggunakan diagram.
