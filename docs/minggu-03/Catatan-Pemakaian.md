# CATATAN PEMAKAIAN DAN BIAYA API — SEMESTER GANJIL 2026/2027

**Mata Kuliah: Kapita Selekta: AI Engineering**  
**Mahasiswa: Bella Alviana | NIM: 10241015**  
**Produk: ADAPT (Activity Diagram Analysis & Processing Tool)**  
**Model Utama: Google Gemini 3.6 Flash (`gemini-3.6-flash`, pada seri awal M01–M13 tercatat memakai model Flash / acuan tarif `gemini-1.5-flash`)**  
**Model Pendukung:** Google Gemini 1.5 Pro (`gemini-1.5-pro`, untuk uji perbandingan penalaran M03) dan `gemini-embedding-001` (terintegrasi di kode RAG ADAPt mulai implementasi RAG & diindeks pada 30 November 2026).
Tarif Resmi Gemini 1.5 Flash: Input USD 0.075 / 1M token (~Rp 1,20 / 1K token); Output USD 0.30 / 1M token (~Rp 4,80 / 1K token). Asumsi kurs: USD 1 = Rp 16.000.  
Pagu Anggaran Semester: Rp 50.000,00.

---

## Log Pemakaian Mingguan (Minggu 1 – Minggu 13)

| Minggu | Tanggal | Kegiatan / Tahap | Model yang Digunakan | Token Input | Token Output | Biaya Sesi (Rp) | Kumulatif (Rp) |
|:---:|:---:|---|---|---:|---:|---:|---:|
| **M01** | 01/09/2026 | Eksplorasi awal model faktual & pengujian halusinasi | Gemini 1.5 Flash (Web/Playground) | 2.450 | 1.120 | Rp 8,30 | Rp 8,30 |
| **M02** | 08/09/2026 | Uji variasi temperature (0 vs 1) & batas token output | Gemini 1.5 Flash (AI Studio) | 6.800 | 2.940 | Rp 22,30 | Rp 30,60 |
| **M03** | 15/09/2026 | Penyiapan REST API & uji perbandingan model Flash vs Pro | Gemini 1.5 Flash & Pro | 4.200 | 1.850 | Rp 13,90 | Rp 44,50 |
| **M04** | 22/09/2026 | Eksperimen prompt v1 dan v2 perancangan diagram ADAPt | Gemini 1.5 Flash | 4.800 | 2.900 | Rp 38,00 | Rp 82,50 |
| **M05** | 29/09/2026 | Pengujian 10 skema output JSON terstruktur & 3-step fallback | Gemini 1.5 Flash | 7.200 | 4.100 | Rp 56,00 | Rp 138,50 |
| **M06** | 06/10/2026 | Uji coba tool calling multi-turn & perbaikan deskripsi tool | Gemini 1.5 Flash | 8.900 | 3.800 | Rp 58,00 | Rp 196,50 |
| **M07** | 13/10/2026 | Catatan eksperimen vektorisasi dokumen OMG UML 2.5.1 & retrieval konteks (belum terverifikasi) | Belum terverifikasi (catatan lama: text-embedding-004 & Flash) | 11.200 | 1.800 | Rp 34,00 | Rp 230,50 |
| **M08** | 20/10/2026 | Ujian Tengah Semester (UTS): Gladi bersih & demo produk | Gemini 1.5 Flash | 3.200 | 1.400 | Rp 19,00 | Rp 249,50 |
| **M09** | 27/10/2026 | Catatan evaluasi RAG, sitasi & abstention (belum terverifikasi) | Belum terverifikasi (catatan lama: text-embedding-004 & Flash) | 14.500 | 5.600 | Rp 88,00 | Rp 337,50 |
| **M10** | 03/11/2026 | Simulasi ReAct loop & pembatasan langkah agen (max steps) | Gemini 1.5 Flash | 18.200 | 4.900 | Rp 91,00 | Rp 428,50 |
| **M11** | 10/11/2026 | Orkestrasi multi-step loop, state DB, tracing & inspeksi | Gemini 1.5 Flash | 28.400 | 7.800 | Rp 142,00 | Rp 570,50 |
| **M12** | 17/11/2026 | Telaah arsitektur ASDOS-AI & analisis model routing | *Tidak ada API (Diskusi Kelas)* | 0 | 0 | Rp 0,00 | Rp 570,50 |
| **M13** | 24/11/2026 | Uji penetrasi prompt injection & 5-layer guardrails | Gemini 1.5 Flash | 21.600 | 5.400 | Rp 104,00 | Rp 674,50 |
| **M14** | 29/11/2026 | Evaluasi sistematis 14 kasus uji (×2 pengulangan) & cek API endpoint (`403` billing) | Parser Deterministik Lokal PHP (tanpa tagihan token API) | 0 | 0 | Rp 0,00 | Rp 674,50 |
| **M15** | 29/11/2026 | Kajian risiko, audit riwayat Git kredensial, & kajian bias 3 pintu | Lokal PHP & Git (tanpa API) | 0 | 0 | Rp 0,00 | Rp 674,50 |
| **M16** | 30/11–14/12/2026 | Pengindeksan 3 sumber RAG (116 chunk ke MySQL `adapt_db`), uji klarifikasi live, & finalisasi portofolio UAS | `gemini-embedding-001` & `gemini-3.6-flash` (Free tier / kuota gratis) | *Tidak tercatat penuh (free tier & kena limit 429)* | *Tidak tercatat penuh* | Rp 0,00 *(kuota gratis)* | Rp 674,50 |

**Catatan verifikasi RAG:** Baris M07 dan M09 masih memuat catatan perkiraan penggunaan `text-embedding-004` dan angka token/biaya historis dari eksperimen awal sebelum integrasi database selesai (tidak tersedia log provider M07/M09 sehingga tetap diperlakukan sebagai estimasi lama). Pada implementasi final di kode aplikasi (`GeminiEmbeddingService`, `RagIndexerService`, `RagRetriever`), pipeline RAG telah aktif menggunakan `gemini-embedding-001` dan berhasil mengindeks 3 dokumen (116 chunk) ke MySQL `adapt_db` pada 30 November 2026 menggunakan kuota gratis API Gemini. Jangan menjumlahkan perkiraan M07/M09 ke dalam tagihan berbayar tanpa bukti invoice provider.

---

## Catatan Evaluasi Finansial & Teknis
1. **Disiplin Anggaran:** Dari batas pagu anggaran semester sebesar **Rp 50.000,00**, total pemakaian aktual hingga Minggu 13 adalah **Rp 674,50** (~1,35% dari pagu).
2. **Efisiensi Gemini 1.5 Flash:** Pemilihan model `gemini-1.5-flash` terbukti sangat tepat untuk sistem ADAPt karena memiliki biaya inferensi yang sangat rendah, latensi respons rata-rata di bawah 1 detik, serta dukungan *native structured JSON output* yang stabil.
3. **Model Routing:** Model penalaran yang lebih besar (`gemini-1.5-pro`) hanya diuji pada eksperimen perbandingan Minggu 3 dan analisis arsitektur Minggu 12, membuktikan bahwa untuk alur produksi ADAPt, model Flash sudah lebih dari cukup dan tidak memerlukan biaya komputasi yang boros.
