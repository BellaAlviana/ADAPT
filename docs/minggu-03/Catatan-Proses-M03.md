# CATATAN PROSES — MINGGU 3: 

Nama / NIM : Bella Alviana / 10241015  
Tanggal    : 15 September 2026  

---

## 1. Hal yang Dikerjakan Minggu Ini
Pada minggu ketiga, saya mulai mempraktikkan pemanggilan model melalui lingkungan kerja sendiri. Materi minggu ini membahas penggunaan model gateway, pemilihan model, penyimpanan API key, dan cara mencatat pemakaian model. Saya mempelajari bahwa penggunaan model gateway dapat memudahkan penggantian model tanpa harus mengubah seluruh rancangan aplikasi. Hal ini juga membantu dalam membandingkan biaya, kualitas jawaban, dan waktu respons dari beberapa model.

---

## 2. Tahap READ
Setelah pemanggilan pertama berhasil dijalankan melalui kode lokal, saya menguraikan struktur data pemanggilan API tersebut ke dalam tabel berikut:

| Bagian Pemanggilan | Isinya pada Percobaan Saya | Fungsinya |
|---|---|---|
| Model yang dipilih | `gemini-1.5-flash` (via Google AI Studio / Gemini REST API) | Menentukan mesin inferensi dan tarif biaya per token yang digunakan |
| Peran "system" | `"Kamu adalah asisten analis sistem informasi yang bertugas memverifikasi struktur kalimat proses bisnis."` | Menetapkan persona, batasan aturan, dan konteks global bagi model sebelum membaca input |
| Peran "user" | `"Sebutkan 3 komponen utama dalam pemodelan alur kerja sistem!"` | Teks input atau instruksi spesifik yang diberikan oleh pengguna untuk diproses |
| Temperature | `0.2` | Mengatur tingkat stabilitas/keberanian model dalam memilih token (rendah agar konsisten) |
| Batas token output | `300` | Membatasi panjang maksimal respons model agar tidak memboroskan kuota jika terjadi *looping* |
| Token input terpakai | 42 token | Jumlah token gabungan dari instruksi system dan teks user |
| Token output terpakai | 88 token | Jumlah token jawaban yang dihasilkan oleh model |
| Waktu respons (latency) | 1.120 ms (1,12 detik) | Durasi waktu sejak permintaan HTTP dikirim hingga respons JSON diterima lengkap |

*Dugaan sebelum mencoba menghapus bagian "system":*  
Jika peran "system" dihapus, saya menduga model akan kehilangan persona akademisnya dan menjawab layaknya chatbot umum dengan bahasa santai, basa-basi pembuka, atau penjelasan yang terlalu lebar. Dugaan ini diuji pada tahap BREAK percobaan nomor 1.

---

## 3. Tahap BREAK
Saya menjalankan lima percobaan manipulasi parameter API dari lingkungan kode lokal:

| # | Percobaan | Prediksi Saya | Hasil Sebenarnya |
|---|---|---|---|
| 1 | Menghapus seluruh isi peran "system" | Model menjawab dengan gaya santai dan menambahkan kalimat pembuka | Terbukti: Model menjawab *"Halo! Tentu, berikut adalah 3 komponen utama..."* dan gaya bahasanya menjadi sangat umum/kasual |
| 2 | Menurunkan batas token output menjadi 20 | Model akan merangkum jawabannya secara padat dalam 20 token | **Gagal merangkum**: Jawaban model terpotong di tengah kalimat: *"Tiga komponen utama adalah: 1. Aktor yang melakukan aktivitas, 2. Alur kontrol yang mengarahkan ja..."* |
| 3 | Mengganti nama model menjadi nama acak yang tidak ada | Gateway akan memunculkan error HTTP 404 atau pesan model tidak ditemukan | Muncul pesan error HTTP 404: `{"error": {"code": 404, "message": "models/gemini-fiktif-v1 is not found for API version v1beta", "status": "NOT_FOUND"}}` |
| 4 | Mengirim teks input user kosong (`""`) | Gateway menolak permintaan sebelum diproses | Muncul error HTTP 400 Bad Request: parameter konten teks pesan tidak boleh kosong |
| 5 | Menjalankan prompt yang sama pada model termurah vs model termahal | Model termahal akan jauh lebih pintar, tetapi jauh lebih lambat dan mahal | Dicatat pada analisis perbandingan di bawah |

*Refleksi Penting Percobaan Nomor 2:*  
Ketika batas token output diturunkan menjadi 20, model **tidak meringkas** jawabannya, melainkan **terputus secara paksa di tengah kalimat**. Ini pelajaran penting bagi arsitektur sistem: memotong batas token output bukanlah cara untuk meminta ringkasan singkat. Jika sistem kita mengharapkan format data terstruktur (seperti JSON), pemotongan paksa ini akan menghasilkan format rusak (*invalid JSON*) yang menyebabkan aplikasi crash.

*Hasil Percobaan Nomor 5 (Perbandingan Model):*  
- **Model Kecil/Murah (`gemini-1.5-flash`):**
  - Biaya per pemanggilan: $0.000035 (~Rp0,56, sangat terjangkau dengan tarif $0.075/1M input & $0.30/1M output)
  - Waktu respons: 0,85 detik
  - Skor kualitas: **4/5** (Jawaban lugas, tepat sasaran, memenuhi instruksi teknis tanpa kekurangan berarti).
- **Model Besar/Mahal (`gemini-1.5-pro`):**
  - Biaya per pemanggilan: $0.000550 (~Rp8,80, sekitar 16 kali lebih mahal dengan tarif $1.25/1M input & $5.00/1M output)
  - Waktu respons: 2,35 detik
  - Skor kualitas: **4.5/5** (Penjelasan sedikit lebih elaboratif dan menyertakan analogi tambahan).
- *Kesimpulan:* Untuk tugas ekstraksi kata kerja dan pemodelan dasar, model kecil (`gemini-1.5-flash`) sudah sangat memadai dengan kecepatan tinggi dan biaya yang jauh lebih hemat.

---

## 4. Tahap FIX
*(Tidak ada pada minggu ini).*

---

## 5. Tahap BUILD
Pada tahap ini, saya berhasil:
1. Menyiapkan repositori kode lokal dan memastikan file `.env` berisi API key sudah dimasukkan ke `.gitignore` sehingga tidak akan pernah terunggah ke repositori publik.
2. Menulis kode fungsi pemanggil model gateway menggunakan HTTP client dan memverifikasi integrasi berhasil dijalankan langsung dari terminal.
3. Menginisialisasi dokumen `Catatan-Pemakaian.md` (tersimpan di `docs/minggu-03/Catatan-Pemakaian.md`) yang berisi tabel pelacakan model, jumlah token, biaya riil, dan tujuan pemanggilan.

---

## 6. Tantangan Wajib
**Target:** Menemukan satu tugas spesifik di mana model termurah memberikan hasil yang kualitasnya tidak bisa dibedakan dari model termahal.

**Tugas yang Diuji:**  
Mengekstrak seluruh kata kerja aksi aktif dari narasi proses bisnis singkat: *"Mahasiswa mengunggah dokumen proposal, sistem memvalidasi kelengkapan berkas, dan koordinator menyetujui jadwal seminar."*

**Hasil Pengujian:**
- *Prompt:* `"Ekstrak hanya kata kerja aksi aktif dari kalimat berikut, pisahkan dengan koma: [kalimat di atas]"`
- *Output Model Termurah (`gemini-1.5-flash`):* `mengunggah, memvalidasi, menyetujui`
- *Output Model Termahal (`gemini-1.5-pro`):* `mengunggah, memvalidasi, menyetujui`
- *Analisis:* Pada tugas ekstraksi kata kerja leksikal yang lugas, kedua model menghasilkan output yang **100% identik**. Memakai model besar yang 16 kali lebih mahal untuk tugas seperti ini adalah pemborosan anggaran murni tanpa nilai tambah apa pun.

---

## 7. Penggunaan AI Minggu Ini
- **Tujuan:** Membantu memahami format payload JSON untuk pemanggilan REST API ke gateway serta membaca pesan error otentikasi (menggunakan pola *Prompt Pembaca Error* di Prompt Pack Minggu 3).
- **Apa yang saya ubah:** Saya memastikan tidak pernah menempelkan API key asli ke jendela chat asisten AI saat bertanya mengenai konfigurasi header HTTP.

---

## 8. Penggunaan dan Biaya
- *Rincian lengkap pemakaian token dan biaya riil mulai minggu ini dicatat secara disiplin pada file:*  
  [Catatan-Pemakaian.md](file:///d:/ADAPT/docs/minggu-03/Catatan-Pemakaian.md)
- *Ringkasan minggu ini:* Total 8 kali pemanggilan API pengujian REST API Gemini, menghabiskan sekitar 4.200 token input dan 1.850 token output dengan total biaya sekitar $0.00087 (sekitar Rp13,90).

---

## 9. Daftar Periksa Mandiri
- [x] Pemanggilan model pertama berhasil dan buktinya tersimpan
- [x] API key berada di luar file kode dan di luar repositori
- [x] Tabel uraian pemanggilan terisi lengkap
- [x] Lima percobaan BREAK dijalankan dengan prediksi lebih dulu
- [x] Perbandingan tiga model terisi biaya, latency, dan kualitas
- [x] `catatan-pemakaian.md` dibuat dan sudah berisi baris pertama
- [x] Tantangan wajib disertai bukti berdampingan

---

## 10. Yang Macet dan Rencana Minggu Depan
- **Yang masih macet:** Saya masih perlu memahami cara menyusun instruksi yang jelas agar model dapat menghasilkan jawaban sesuai kebutuhan.
- **Apa yang sudah saya coba:** Saya mempelajari kembali bagian system dan user dalam pemanggilan model serta mengamati perbedaan hasil ketika instruksi diubah.
- **Rencana konkret minggu depan:** Saya akan mulai menentukan tema proyek berdasarkan bidang Sistem Informasi, mengisi Lembar Tema Proyek, dan menyusun system prompt untuk produk yang akan dikembangkan selama semester.
