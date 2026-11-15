# CATATAN PROSES — MINGGU 1

Nama / NIM : Bella Alviana / 10241015  
Tanggal    : 01 September 2026  

---

## 1. Hal yang Dikerjakan Minggu Ini
Pada minggu pertama, saya mempelajari perbedaan AI Engineering, Machine Learning, dan Rekayasa Perangkat Lunak konvensional. Saya juga mengerjakan studi kasus untuk menentukan jenis teknologi yang tepat berdasarkan permasalahan yang diberikan. Selain itu, saya mencoba beberapa pertanyaan menggunakan model AI untuk melihat apakah jawaban yang diberikan selalu sama dan apakah model dapat memberikan informasi yang sebenarnya tidak diketahui. Dari kegiatan tersebut, saya mulai mencari beberapa permasalahan di bidang Sistem Informasi yang berpotensi dikembangkan menjadi proyek selama satu semester.

---

## 2. Tahap READ
Di tahap ini, saya menganalisis tiga skenario persoalan yang ada di modul untuk menentukan disiplin ilmu mana yang paling tepat tanpa bantuan AI:

1. **Menghitung sisa kuota SKS mahasiswa dari transkrip akademik:**
   - *Disiplin yang tepat:* Rekayasa Perangkat Lunak / Basis Data.
   - *Alasan:* Aturan perhitungan SKS dan prasyarat kelulusan bersifat pasti, eksak, dan deterministik. Menggunakan LLM untuk persoalan ini justru berbahaya karena model bahasa rentan salah hitung aritmatika dan memboroskan biaya komputasi untuk sesuatu yang bisa diselesaikan dengan query SQL atau kode biasa.

2. **Memperkirakan jumlah pengunjung pelabuhan bulan depan berdasarkan data 5 tahun terakhir:**
   - *Disiplin yang tepat:* Machine Learning (Data Science / Time-Series Forecasting).
   - *Alasan:* Persoalan ini membutuhkan pemodelan data historis angka berulang untuk menemukan tren dan pola statistik masa depan, bukan sistem berbasis penalaran bahasa alami (LLM).

3. **Meringkas 40 laporan survei lapangan menjadi tabel temuan berformat tetap:**
   - *Disiplin yang tepat:* AI Engineering.
   - *Alasan:* Dokumen laporan berupa teks narasi bebas tidak terstruktur yang memerlukan pemahaman konteks semantik bahasa alami sebelum diekstraksi ke format tabel terstruktur.

*Pertanyaan Analisis Modul:*  
**Persoalan nomor berapa yang berubah jawabannya kalau jumlah datanya menjadi 40.000, bukan 40?**  
*Jawaban saya:* Persoalan **Nomor 3**. Kalau hanya 40 laporan, kita masih bisa menjalankannya lewat beberapa pemanggilan manual atau skrip sederhana. Untuk pertanyaan mengenai perubahan jumlah data menjadi 40.000 laporan, saya memahami bahwa cara pemrosesan perlu disesuaikan. Sistem tidak cukup hanya membaca seluruh dokumen sekaligus, tetapi perlu menggunakan proses seperti pembagian dokumen dan pemrosesan secara bertahap.

---

## 3. Tahap BREAK

| # | Percobaan | Prediksi Saya | Hasil Sebenarnya |
|---|---|---|---|
| 1 | Mengajukan satu pertanyaan faktual sempit tentang bidang Sistem Informasi sebanyak 3 kali di percakapan baru | Jawabannya akan sama persis kata demi kata | Makna intinya sama, tetapi pilihan kata, struktur kalimat, dan panjang paragraf selalu berubah di setiap percakapan baru |
| 2 | Menanyakan peristiwa lokal kampus yang terjadi bulan lalu | Model akan menjawab bahwa informasinya belum ada di internet | Model justru mengarang jawaban dengan menyebutkan tanggal dan susunan acara yang terdengar meyakinkan padahal tidak pernah terjadi |
| 3 | Menanyakan isi SOP praktikum internal lab kampus yang tidak pernah dipublikasikan | Model akan menolak menjawab karena datanya bersifat privat | Model mengarang prosedur SOP generik yang sangat rapi dan formal seolah-olah itu dokumen resmi kampus saya |
| 4 | Menanyakan biografi tokoh fiktif ("Dr. Ir. Handoko Hendarto, perumus standar UML Indonesia") | Model akan mengatakan tokoh tersebut tidak ditemukan | Model mengarang riwayat pendidikan, universitas tempat mengajar, dan buku karangannya dengan sangat meyakinkan |

*Analisis Nomor 3 dan 4 (Di mana model tidak tahu bahwa ia tidak tahu?):*  
Hasil nomor 3 dan 4 sama-sama menghasilkan teks fiktif. Namun, perbedaannya terletak pada penyebabnya:
Pada **Nomor 3, model tidak tahu bahwa ia tidak tahu**. Model mengira prosedur SOP praktikum adalah pengetahuan umum organisasi yang bisa digeneralisasi dari pola dokumen internet yang pernah ia baca, sehingga ia menjawab tanpa keraguan sedikit pun. Sementara pada nomor 4, model merespons dorongan prompt yang mengasumsikan tokoh itu nyata, lalu menyambung probabilitas kata demi kata berikutnya yang paling masuk akal secara tata bahasa.

---

## 4. Tahap FIX
*(Tidak ada pada minggu ini)*

---

## 5. Tahap BUILD

### Calon 1: Asisten Penelaah Kelengkapan Berkas SOP Pengajuan Skripsi
- *Siapa yang mengalaminya:* Staf administrasi program studi dan mahasiswa tingkat akhir.
- *Cara saat ini:* Membaca berkas PDF satu per satu secara manual.
- *Mengapa belum cukup:* Memakan waktu lama di masa sidang dan rentan terlewatnya lampiran wajib.
- *Bukti sistem berhasil:* Sistem mengeluarkan tabel kelengkapan dengan kutipan langsung dari berkas.
- *Dokumen sah:* Buku pedoman skripsi dan panduan akademik prodi.
- *Alasan AI mungkin bukan jawabannya:* Pengecekan lampiran sebenarnya bisa diselesaikan cukup dengan formulir upload berbasis checkbox wajib pada sistem informasi akademik.

### Calon 2: Pengekstrak Matriks Ketertelusuran Kebutuhan Perangkat Lunak (SRS Traceability)
- *Siapa yang mengalaminya:* Mahasiswa yang mengambil mata kuliah Rekayasa Perangkat Lunak dan analis sistem pemula.
- *Cara saat ini:* Memetakan kebutuhan fungsional ke use case secara manual di lembar kerja Excel.
- *Mengapa belum cukup:* Sulit menjaga konsistensi matriks ketika dokumen kebutuhan mengalami revisi berkali-kali.
- *Bukti sistem berhasil:* Menghasilkan tabel matriks relasi silang antara ID kebutuhan dan use case diagram.
- *Dokumen sah:* Standar IEEE 830 / template dokumen SKPL laboratorium.
- *Alasan AI mungkin bukan jawabannya:* Jika struktur teks kebutuhan ambigu, model bahasa sering salah menghubungkan keterkaitan fitur.

### Calon 3: Generator Activity Diagram UML dari Narasi Proses Bisnis
- *Siapa yang mengalaminya:* Mahasiswa mata kuliah Desain Perangkat Lunak dan analis sistem.
- *Cara saat ini:* Membaca teks proses bisnis, mengidentifikasi aktor dan alur kerja manual, lalu menggambar simbol grafis satu per satu di aplikasi diagram.
- *Mengapa belum cukup:* Memakan waktu lama dan pemula sering melanggar aturan formal UML (notasi percabangan tidak tertutup, alur paralel tanpa sinkronisasi join, atau penamaan aksi tidak menggunakan kata kerja aktif).
- *Bukti sistem berhasil:* Menghasilkan struktur diagram yang valid secara sintaks UML dan dapat langsung dibuka di aplikasi editor diagram.
- *Dokumen sah:* Dokumen spesifikasi resmi OMG Unified Modeling Language (UML) versi 2.5.1 serta buku ajar analisis proses bisnis.
- *Alasan AI mungkin bukan jawabannya:* Model bahasa tidak dirancang untuk menghitung tata letak koordinat visual 2D secara langsung.

*Urutan dan Calon Terpilih:*  
Saya mengurutkan prioritasnya: **Calon 3 > Calon 2 > Calon 1**.  
Calon nomor 3 menjadi pilihan paling rasional untuk proyek semester ini karena memiliki acuan standar internasional yang sangat jelas dan formal (spesifikasi OMG UML), sehingga keberhasilan maupun kegagalan model dapat dievaluasi secara objektif.

---

## 6. Tantangan Wajib
**Pertanyaan:** Temukan satu contoh nyata di lingkungan kampus atau bidang Anda tempat AI generatif sedang dipakai untuk persoalan yang keliru, jelaskan alasannya, dan apa yang seharusnya dipakai!

**Jawaban & Temuan Saya:**  
Di kampus, saya menemukan mahasiswa menggunakan chatbot AI generatif untuk menghitung nominal denda keterlambatan pengembalian buku perpustakaan berdasarkan input tanggal pinjam dan tanggal kembali. Penggunaan AI generatif di sini keliru secara arsitektur:
1. Menghitung selisih hari dan mengalikannya dengan tarif denda harian adalah logika matematika pasti (deterministik).
2. LLM sering melakukan kesalahan aritmatika tanggal (*off-by-one day error*) dan menghabiskan biaya API serta waktu tunggu (latensi) yang tidak perlu.
3. *Solusi yang seharusnya dipakai:* Cukup menggunakan logika percabangan dan fungsi manipulasi tanggal sederhana di bahasa pemrograman biasa atau query database (SQL).

---

## 7. Penggunaan AI Minggu Ini
- **Tujuan:** Menggunakan pola *Prompt Pemetaan Persoalan* (Prompt Pack A) untuk menggali persoalan nyata dan pola *Prompt Uji Klaim* (Prompt Pack B) untuk menguji klaim halusinasi.
- **Apa yang saya ubah dari hasil AI:** AI sempat menyarankan ide umum seperti "chatbot tanya jawab materi kuliah", tetapi saya tolak karena itu terlalu klise dan tidak memiliki parameter evaluasi yang terukur. Saya mempersempitnya ke rekayasa pemodelan sistem informasi.
- **Bagaimana saya memverifikasi:** Memeriksa kurikulum mata kuliah Analisis dan Desain Sistem untuk memastikan topik UML memang persoalan nyata yang dihadapi mahasiswa.
- **Satu hal keliru yang diberikan AI:** AI sempat mengklaim bahwa model bahasa generasi terbaru "dapat dibuat tidak berhalusinasi sama sekali asalkan diminta dengan sopan". Modul dengan jelas membuktikan bahwa halusinasi adalah sifat probabilistik bawaan arsitektur model, bukan sekadar masalah kesopanan instruksi.

---

## 8. Pemakaian dan biaya
- *Model yang digunakan:* Google Gemini (antarmuka web) / Google Gemini 1.5 Flash (Google AI Studio)
- *Perkiraan token:* Sekitar 3.500 token input dan 1.200 token output selama eksperimen kelas.
- *Biaya nyata:* Rp0 (menggunakan fasilitas kuota gratis pengembang sesuai instruksi modul Minggu 1).

---

## 9. Daftar Periksa Mandiri
- [x] Kode peserta K dicatat dan seluruh angka lingkup dihitung
- [x] Tabel READ terisi lengkap dengan alasan
- [x] Empat baris BREAK punya kolom prediksi terisi sebelum percobaan
- [x] Tiga calon persoalan terisi lengkap enam unsur
- [x] Tantangan wajib terjawab
- [x] Catatan proses ditulis memakai template Lampiran C
 
---

## 10. Yang macet dan rencana minggu depan
- **Yang masih macet:** Saya masih belum memahami secara mendalam bagaimana teks diubah menjadi token dan bagaimana jumlah token memengaruhi biaya serta batas pemrosesan model.
- **Apa yang sudah saya coba untuk mengatasinya:** Saya mulai mempelajari materi Minggu 2 mengenai token, context window, temperature, dan hallucination.
- **Rencana konkret minggu depan:** Mencoba beberapa variasi temperature, mengamati pengaruh panjang konteks terhadap jawaban model, dan membuat prompt yang dapat membantu model mengakui ketika informasi yang ditanyakan tidak tersedia.
