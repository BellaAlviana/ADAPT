# Rancangan Sistem

Nama            : Bella Alviana
NIM             : 10241015
Program studi   : Sistem Informasi


## 1. Persoalan
Judul kerja produk : ADAPt *(Activity Diagram Analysis & Processing Tool)*

**Siapa yang mengalami persoalan ini (sesebut mungkin, bukan "masyarakat") :**
- Mahasiswa baru yang sedang belajar dasar pemodelan sistem.
- Mahasiswa yang mengambil mata kuliah yang mengharuskan mereka membuat Activity Diagram.
- Mahasiswa yang sudah bisa menggambar diagram, tetapi belum yakin apakah alur dan notasinya sudah benar.

**Bagaimana persoalan ini diselesaikan sekarang :**
**ADAPt** yaitu sistem asisten non chatbot menyediakan dua kemampuan: menyulap cerita sistem menjadi draf diagram, dan mengaudit gambar diagram yang sudah jadi untuk menemukan kesalahan logika. 

**Mengapa cara sekarang tidak memadai :**
ADAPt sendiri memiliki keterbatasan: narasi ambigu, gambar tidak terbaca, referensi yang kurang relevan, atau kesalahan interpretasi model dapat menghasilkan keluaran yang keliru. Karena itu, sistem harus mampu meminta klarifikasi, menunjukkan bukti, dan mengakui ketika hasil belum dapat ditentukan. Keputusan akhir tentang benar-salahnya logika sistem tetap harus diputuskan oleh mahasiswa sendiri, bukan sepenuhnya dilepas ke sistem. 

## 2. Mengapa AI generatif
**Mengapa persoalan ini TIDAK cukup diselesaikan dengan basis data, formulir, atau seperangkat aturan biasa:**
- Alasan Memakai AI Generatif: Mampu menangkap makna dari gaya bahasa yang bervariasi (teks) dan mengenali bentuk visual diagram (gambar) secara bersamaan, lalu mencocokkannya dengan aturan sistem. 
- Mengapa Bukan Basis Data: Basis data tetap berguna dan dipakai di sistem ini, tetapi hanya untuk menyimpan dokumen resmi dan riwayat berkas pengguna, bukan untuk menafsirkan maksud cerita.
- Mengapa Bukan Formulir atau Aturan Biasa: Formulir terlalu kaku untuk mahasiswa yang baru belajar. Di sisi lain, aturan sistem biasa tetap kita perlukan untuk hal yang pasti, seperti memeriksa kode diagram (XML) agar tidak rusak. Jadi, AI tidak dipakai untuk semua hal, melainkan hanya di bagian yang butuh kepekaan membaca bahasa manusia dan gambar.

## 3. Kendali Output

**Schema (skema output)**
Mode pembuat diagram menghasilkan objek terstruktur yang berisi status, XML, daftar peringatan, dan status validasi. Mode auditor menghasilkan daftar temuan dengan kategori, lokasi, bukti, sumber aturan, dan rekomendasi.

**Nilai valid (valid values)**
- Status: hanya boleh success, needs_clarification, atau failed.
- Kategori temuan: harus sesuai kategori yang telah ditentukan, misalnya guard_condition, activity, atau swimlane.
- Bukti dan lokasi: harus berdasarkan masukan yang benar-benar tersedia. Jika lokasi tidak diketahui, sistem tidak boleh mengarangnya.
- XML: harus memiliki format yang bisa dibaca oleh parser XML untuk mode Generator.
  
**Penanganan output tidak valid**
- Sistem memeriksa struktur dan tipe data keluaran terhadap schema.
- Jika gagal, sistem dapat meminta perbaikan terbatas, misalnya maksimal dua kali sebagai nilai awal yang akan dievaluasi.
- XML diperiksa secara terpisah melalui parser atau validator yang sesuai.
- Jika keluaran tetap tidak valid, sistem mengembalikan status failed, bukan memberikan keluaran rusak seolah-olah berhasil.
- Jika keluaran valid secara struktur tetapi masih meragukan secara logika, sistem tidak menandainya sebagai benar secara otomatis.

## 4. Grounding

**1. Daftar Dokumen Rujukan**
|  # | Judul                                                    | Penerbit / Asal                 | Tahun                       | Halaman / Bagian yang Digunakan                                   | Status Kelayakan                                                  |
| -: | -------------------------------------------------------- | ------------------------------- | --------------------------- | ----------------------------------------------------------------- | ----------------------------------------------------------------- |
|  1 | *OMG Unified Modeling Language (OMG UML), Version 2.5.1* | Object Management Group (OMG)   | 2017                        | Activity, Actions, Control Nodes, Decision, Fork, Join, dan Guard | Rujukan utama; perlu verifikasi dokumen dan bagian yang digunakan |
|  2 | Materi Perkuliahan Activity Diagram                      | Dosen / mata kuliah terkait     | Sesuai dokumen              | Notasi, alur aktivitas, swimlane, decision, dan fork/join         | Perlu disesuaikan dengan materi resmi yang diterima               |
|  3 | KBBI                           | Kemendikbud                    | -   | Impor, ekspor, dan format diagram                                 | Perlu verifikasi halaman dan tanggal akses                        |

**2. Chunking dan metadata**
Dokumen dipotong berdasarkan struktur yang mempertahankan konteks aturan, misalnya subbab, bagian, atau topik. Setiap potongan disimpan bersama metadata seperti:
- Judul dan identitas dokumen.
- Bagian, subbab, atau halaman.
- Topik aturan, misalnya guard condition atau Fork/Join.
- Sumber asli.
 
**3. Retrieval**
Saat memeriksa diagram, sistem mencari potongan dokumen yang berkaitan dengan masalah yang sedang diperiksa. Potongan yang relevan diberikan kepada AI sebagai dasar menyusun temuan dan rekomendasi.

**4. Jika jawaban tidak ditemukan**
- Menyatakan bahwa referensi yang tersedia belum cukup untuk memastikan temuan.
- Tidak membuat nomor bagian atau aturan yang tidak ditemukan.
- Meminta informasi tambahan jika ketidakpastian berasal dari input.
- Menandai temuan sebagai belum dapat dipastikan, bukan sebagai kesalahan yang sudah terbukti.

**Konfirmasi:**
[x] Seluruh dokumen sah saya pakai
[x] Tidak ada data pribadi orang sungguhan di dalamnya
[ ] Sedikitnya enam pertanyaan uji saya terjawab oleh kumpulan ini

**Arsitektur Pipeline**
```text
Narasi / Gambar
       |
       v
RAG + Katalog Aturan
       |
       v
Gemini 3.6 Flash / Gemini Vision
       |
       v
JSON Node dan Edge
       |
       v
Normalisasi source/target
       |
       v
UmlValidatorService
       |
       v
sanitizeDiagramData()
       |
       v
GraphLayoutService / Dagre
       |
       v
DrawioXmlService
       |
       v
Pratinjau SVG / Unduhan XML
```

## 5. Rencana Pengujian
**Satu Keberhasilan:**

**Input**

Pelanggan memilih menu dan melakukan pembayaran. Sistem memeriksa hasil pembayaran. Jika pembayaran berhasil, sistem meneruskan pesanan kepada koki untuk dimasak. Jika pembayaran gagal, sistem membatalkan pesanan.

**Hasil yang diharapkan**

- aksi majemuk dipisahkan menjadi dua node;
- pemeriksaan pembayaran menghasilkan Decision;
- guard berhasil dan gagal bersifat lepas;
- pengiriman dan pemasakan menjadi dua node antar-swimlane;
- kedua cabang disatukan dengan Merge sebelum Final;
- XML dapat dibuka di diagrams.net.

### Kegagalan yang perlu diperiksa

**Input**

Sistem memvalidasi tiket masuk. Setelah tiket valid, sistem mencatat kedatangan dan memperbarui log secara bersamaan. Setelah kedua proses selesai, sistem mempersilakan pengunjung masuk.

**Hasil acuan yang diharapkan**
- Alur validasi mendahului proses paralel.
- Fork membagi alur menjadi dua aktivitas yang dapat berjalan bersamaan.
- Join menyinkronkan kedua aktivitas.
- Aktivitas mempersilakan pengunjung masuk berlangsung setelah kedua aktivitas yang disyaratkan selesai.
  
**Kegagalan yang perlu diperiksa**
Apakah model malah menggunakan Decision Node untuk menggambarkan aktivitas yang harus berlangsung paralel? Apakah model melewatkan Join sehingga aktivitas berikutnya bisa berlangsung terlalu awal?

## 6. Batas yang saya tetapkan sendiri
**Produk ini TIDAK dimaksudkan untuk :**
- Menggantikan pembelajaran UML atau penilaian dosen.
- Menjamin seluruh diagram benar secara otomatis.
- Menghasilkan keputusan berdasarkan referensi yang tidak tersedia.
- Mendukung seluruh jenis diagram UML di luar lingkup proyek.

**Keputusan apa yang TIDAK boleh diserahkan kepada produk ini :**
Keputusan akhir tentang kebenaran logika, kesesuaian diagram dengan kebutuhan tugas, dan persetujuan penggunaan hasil tetap berada pada mahasiswa dan dosen.

## 7. Tool dan Keterlibatan Manusia

**1. Tool dan Fungsi serta Batas Akses** 

| **Tool / Komponen** | **Kategori** | **Fungsi Utama** | **Batas Akses & Keamanan** |
|---|---|---|---|
| LLM / Multimodal AI | Inti | Menafsirkan narasi dan membaca gambar diagram menjadi struktur JSON murni. | Dilarang menambahkan entitas di luar input; dilarang menghasilkan kode XML secara bebas. |
| Backend Validator (UML & Schema) | Inti | Memeriksa tipe data JSON dan integritas kaidah UML (decision out-degree 2, pasangan fork-join, initial/final node). | Berjalan deterministik; menolak output jika melanggar kaidah struktural. |
| Graph Layout Engine (Dagre) | Inti | Menghitung koordinat geometris node (X,Y) dan routing garis konektor berdasarkan algoritma Directed Acyclic Graph. | Bebas dari intervensi AI; menghasilkan tata letak simetris dan rapi secara matematis. |
| XML Generator & Style Template | Inti | Menggabungkan data koordinat Dagre ke dalam cetak biru (template) XML diagrams.net resmi. | Menjaga format styling tetap seragam (garis lurus, font standar UML, palet konsisten). |
| XML Parser & Validator | Inti | Memeriksa kepatuhan sintaks XML sebelum berkas disajikan kepada pengguna. | Memastikan berkas tidak rusak (corrupt) saat diimpor ke diagrams.net. |
| Document Retriever (RAG) | Pendukung / rencana pengembangan | Dirancang untuk menyediakan potongan dokumen rujukan bagi temuan audit. Implementasi saat ini baru memiliki katalog aturan statis dengan pencocokan pola/kata kunci yang dipakai pada jalur Generator Gemini; retrieval chunk dokumen berbasis embedding dan integrasi dinamis ke Auditor belum terverifikasi. | Jika dikembangkan, hanya membaca dokumen terkurasi; dilarang mengubah dokumen sumber. |
| Automated Integration Test | Pendukung | Rangkaian uji otomatis (CI/CD) untuk regresi prompt, skema, dan kompatibilitas XML. | Pengujian berkala pada lingkungan pengembangan. |

**2. Keterlibatan dan Persetujuan Manusia**

**Apa yang membutuhkan persetujuan manusia?**

* Menyetujui diagram hasil AI sebelum digunakan sebagai hasil akhir tugas.
* Mengonfirmasi kondisi atau alur yang tidak jelas.
* Menyetujui atau mengedit draf sebelum ditetapkan sebagai diagram final.
* Menentukan apakah rekomendasi AI sesuai dengan kebutuhan tugas.
* Menyetujui tindakan yang mengubah atau menimpa file asli jika fitur tersebut nantinya dikembangkan.

**3. Batasan Penggunaan Tool (*Guardrails*)**

**Apa yang tidak boleh dilakukan tool?**

* Mengubah dokumen rujukan tanpa izin.
* Menimpa file asli secara diam-diam.
* Mengakses file di luar ruang lingkup yang diizinkan.
* Memperlakukan isi dokumen atau input pengguna sebagai instruksi yang dapat mengubah aturan sistem.
* Menganggap rekomendasi AI sebagai keputusan final yang pasti benar.

**Prinsip utama:** AI membantu proses pembuatan dan audit diagram, sedangkan keputusan akhir tetap berada pada pengguna. Validasi otomatis membantu memeriksa aspek teknis, tetapi kesesuaian logika dan kebutuhan tugas tetap memerlukan pemeriksaan manusia.

## 8. Risiko dan Rencana lapisan
**Risiko Utama yang Paling Mungkin Terjadi**

| **Risiko**                                   | **Dampak**                                          | **Mitigasi yang Direncanakan**                                                                                                   |
| -------------------------------------------- | --------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| Kesalahan logika yang terlihat meyakinkan    | Mahasiswa menerima diagram yang salah               | Menggunakan hasil acuan, pemeriksaan aturan, bukti temuan, dan persetujuan manusia                                               |
| Narasi ambigu                                | Model menambahkan asumsi yang tidak diminta         | Meminta klarifikasi dan menandai bagian yang belum pasti                                                                         |
| Gambar sulit dibaca                          | Elemen diagram salah dikenali                       | Memeriksa keterbacaan gambar dan menandai elemen yang tidak dapat dikenali                                                       |
| Retrieval tidak relevan                      | Temuan tidak didukung sumber yang sesuai            | Mencatat potongan referensi yang diambil, menguji relevansinya, dan menggunakan mekanisme *abstain* jika bukti tidak cukup       |
| XML tidak valid atau tidak kompatibel        | Berkas tidak dapat dibuka dengan benar              | Memvalidasi sintaks XML dan menguji pembukaan berkas di diagrams.net                                                             |
| Elemen diagram bertumpuk                     | Diagram sulit dibaca                                | Menggunakan penataan posisi otomatis dan menguji diagram dengan ukuran berbeda                                                   |
| Latensi dan biaya tinggi                     | Penggunaan sistem menjadi lambat atau mahal         | Membatasi ukuran input dan output, mengompresi gambar jika sesuai, menerapkan *caching* yang aman, dan membatasi percobaan ulang |
| Prompt injection atau akses tidak semestinya | Instruksi atau dokumen berbahaya memengaruhi sistem | Memisahkan instruksi sistem dari data pengguna dan membatasi akses serta kewenangan *tools*                                      |

**Rencana Lapisan ADAPt**
- Minggu 9: Menyelesaikan grounding
Mengumpulkan dokumen rujukan, membuat chunk, menguji retrieval, dan menangani pertanyaan yang tidak memiliki bukti.
- Minggu 10–11: Mengembangkan alur agentic
Menyusun proses multi-langkah, mengelola status proses, dan mencatat jejak eksekusi atau trace.
- Minggu 12–13: Tool dan pengaman
Melengkapi tool sesuai ketentuan, membatasi jumlah langkah, menangani error, serta menetapkan titik persetujuan manusia.
- Minggu 14–15: Evaluasi sistem
Menguji kasus dengan jawaban acuan, mengukur kesesuaian diagram, validitas XML, dan ketepatan temuan audit.
- Minggu 16:  Finalisasi
Menyelesaikan laporan evaluasi, estimasi biaya, dokumentasi risiko, dan batas penggunaan ADAPt.

## Catatan

Rencana ini merupakan target pengembangan, bukan bukti bahwa seluruh fitur telah selesai. Setiap indikator perlu dikonfirmasi melalui implementasi dan pengujian aktual.
