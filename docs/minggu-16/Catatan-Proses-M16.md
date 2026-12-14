# CATATAN PROSES — MINGGU 16 (PERSIAPAN UAS & PORTOFOLIO)

Nama / NIM : Bella Alviana / 10241015
Tanggal    : 14 Desember 2026

---

## 1. Yang saya kerjakan minggu ini
Pada minggu keenam belas, saya melakukan finalisasi portofolio UAS untuk produk ADAPt (*Activity Diagram Analysis & Processing Tool*):
1. Menyusun `docs/minggu-16/refleksi.md` maksimal 1 halaman yang menjawab jujur 4 pertanyaan reflektif Bagian 16.4 modul kuliah.
2. Menyelaraskan dokumen pendukung (`README.md`, `docs/minggu-03/Catatan-Pemakaian.md`, `docs/minggu-13/guardrails.md`, `docs/minggu-14/laporan-evaluasi.md`, `docs/minggu-15/kajian-risiko.md`) agar konsisten dengan kondisi implementasi aktual aplikasi (RAG MySQL dengan `gemini-embedding-001`, model `gemini-3.6-flash`, penempatan peringatan transparansi AI pada modal konfirmasi *Human-in-the-Loop*, serta pemisahan status *baseline* uji offline M14 dan integrasi RAG).
3. Memeriksa kebersihan konfigurasi `.env` (memastikan `GEMINI_MODEL=gemini-3.6-flash` tanpa spasi berlebih) dan memastikan berkas sensitif `.env` tidak ikut terkemas ke dalam arsip portofolio.
4. Mengemas seluruh artefak portofolio sesuai Bagian 16.2 modul ke dalam satu arsip `10241015-portofolio.zip`.

## 2. Daftar Periksa Kelengkapan Portofolio (Bagian 16.2)
- [x] `README.md` — persoalan, pengguna sasaran, cara menjalankan, dan batas penggunaan
- [x] `rancangan-sistem.md` — salinan terstandarisasi dari `Rancangan Sistem.md`
- [x] File produk — seluruh source code Laravel (`app/`, `config/`, `database/`, `resources/`, `routes/`, `tests/`, `tools/`, tanpa `.env`, `vendor/`, `node_modules/`)
- [x] `instruksi/` — versi prompt `v1.md`, `v2.md`, `v3.md`, `CATATAN.md`, `guardrails.md`, `schema.json`
- [x] `set-uji/` — `set-uji.md` berisi 14 kasus uji lengkap dengan acuan dan kriteria
- [x] `laporan-evaluasi.md` — hasil 14 kasus uji (×2 pengulangan), *variance*, perbandingan *baseline*, biaya, dan keterbatasan
- [x] `kajian-risiko.md` — risiko keamanan, batas akses, kajian bias 3 pintu, *trace data*, dan Pernyataan Etis
- [x] `guardrails.md` — 5 lapisan pengamanan dan status implementasi
- [x] `catatan-pemakaian.md` — log pemakaian dan biaya mingguan
- [x] `catatan-proses/` — catatan proses mingguan M01–M16 (M08 adalah UTS)
- [x] `refleksi.md` — refleksi akhir semester maksimal 1 halaman

## 3. Persiapan Demo Live & Pertanggungjawaban
- Menyiapkan database MySQL lokal (`adapt_db`) dengan 3 dokumen RAG terindeks serta server Laravel lokal.
- Meninjau ulang seluruh 14 kasus uji pada `set-uji.md` (termasuk kasus yang gagal jujur seperti `UJI-03`, `UJI-06`, `UJI-09`, `UJI-13`) agar siap dijalankan saat dosen memilih 2 kasus secara acak.
- Menyiapkan jawaban ringkas dan berbasis bukti kode/dokumen untuk 4 pertanyaan wajib Bagian 16.3 serta Bank Pertanyaan UAS.
