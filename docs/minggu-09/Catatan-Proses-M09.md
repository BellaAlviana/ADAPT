# CATATAN PROSES — MINGGU 9

Nama / NIM: Bella Alviana / 10241015
Tanggal   : 27 Oktober 2026 

---

## 1. Yang saya kerjakan minggu ini

Pada minggu kesembilan, saya melanjutkan pengembangan ADAPt dengan memeriksa mekanisme pencarian referensi UML yang digunakan untuk mendukung proses analisis Activity Diagram. Saya memeriksa hubungan antara `UmlReferenceService.php`, `AiService.php`, dan `UmlValidatorService.php` agar dapat memahami bagaimana referensi digunakan oleh model AI dan bagaimana diagram diperiksa melalui aturan backend. Saya juga menganalisis kemungkinan kegagalan pencarian referensi, ketidaksesuaian jawaban dengan sumber, serta kebutuhan mekanisme penolakan apabila informasi tidak ditemukan. Hasil pemeriksaan ini menjadi dasar untuk menyusun pengembangan RAG yang lebih terstruktur pada fitur Auditor.

**Status implementasi yang diverifikasi dari kode:** `UmlReferenceService.php` berisi aturan statis yang dipilih melalui pola/kata kunci. Konteks retrieval tersebut digunakan pada jalur Generator Gemini. Belum ditemukan embedding/vector database, pencarian chunk dokumen dengan metadata, threshold similarity, atau integrasi retrieval dinamis pada Auditor. Karena itu, RAG dokumen penuh dan abstention berbasis hasil retrieval belum dapat disebut sebagai fitur aplikasi yang selesai.

## 2. Tahap READ

**Yang saya amati:**

Saya memeriksa tiga komponen utama backend ADAPt:

- `UmlReferenceService.php`, yang menyediakan referensi UML melalui kumpulan referensi statis, pencocokan kata kunci, pola, dan penilaian relevansi.
- `AiService.php`, yang menghubungkan proses analisis narasi maupun gambar dengan model AI.
- `UmlValidatorService.php`, yang melakukan pemeriksaan struktur Activity Diagram menggunakan aturan validasi dalam kode.

Saya menemukan bahwa pencarian referensi dan validasi diagram memiliki tanggung jawab berbeda. Pencarian referensi membantu menyediakan informasi yang berkaitan dengan aturan UML, sedangkan validator memeriksa struktur diagram berdasarkan aturan yang telah ditentukan.

**Yang mengejutkan saya:**

Saya menyadari bahwa pencarian berdasarkan kata kunci belum tentu dapat menemukan referensi yang tepat ketika pengguna menggunakan istilah berbeda dari dokumen. Contohnya, pengguna dapat menyebut "penggabungan aliran paralel", sedangkan referensi menggunakan istilah "Join Node". Hal ini menunjukkan perlunya pengembangan pencarian yang mampu memahami hubungan makna, bukan hanya kesamaan kata.

## 3. Tahap BREAK

| Prediksi saya | Hasil sebenarnya | Akurasi prediksi |
|---|---|---|
| Pencarian dengan istilah yang sama seperti referensi akan lebih mudah menemukan sumber yang sesuai. | Mekanisme pencarian yang diperiksa menggunakan pencocokan kata kunci dan pola. Hasil pengujian spesifik perlu dicatat berdasarkan keluaran aktual. | Belum dapat ditentukan |
| Pencarian dengan sinonim atau istilah berbeda berpotensi tidak menemukan referensi yang tepat. | Keterbatasan tersebut terlihat dari pendekatan pencarian berbasis kata kunci yang digunakan. Pengujian sinonim secara langsung masih perlu dilakukan. | Belum dapat ditentukan |
| Pertanyaan yang membutuhkan beberapa aturan UML berpotensi memerlukan lebih dari satu referensi. | Sistem perlu memastikan seluruh referensi pendukung ditemukan, bukan hanya satu referensi yang memiliki istilah serupa. | Belum dapat ditentukan |
| Pertanyaan yang tidak memiliki jawaban dalam dokumen seharusnya tidak dijawab menggunakan asumsi model. | Mekanisme penolakan perlu diuji dengan pertanyaan yang benar-benar tidak memiliki bukti dalam referensi. | Belum dapat ditentukan |
| Konteks yang tidak relevan dapat memengaruhi jawaban model. | Perlu dibandingkan antara isi konteks yang diberikan dan bukti yang digunakan model dalam jawabannya. | Belum dapat ditentukan |
| Instruksi berbahaya di dalam dokumen dapat memengaruhi perilaku model apabila tidak dipisahkan dari instruksi sistem. | Hal ini menjadi salah satu skenario pengujian keamanan yang perlu dilakukan pada pengembangan RAG. | Belum dapat ditentukan |

**Prediksi yang paling meleset dan mengapa:**

Belum ada hasil pengujian aktual yang dapat digunakan untuk menentukan prediksi paling meleset. Namun, hal yang paling perlu diperhatikan adalah dugaan bahwa pencarian referensi akan selalu berhasil ketika pertanyaan memiliki makna yang sama dengan isi dokumen. Kesamaan makna tidak selalu menghasilkan kesamaan kata kunci, sehingga sistem dapat melewatkan referensi yang sebenarnya relevan.

## 4. Tahap FIX

Pada tahap FIX, saya mempelajari tiga jenis kegagalan yang dapat terjadi dalam sistem RAG. Ketiganya digunakan sebagai dasar untuk menentukan bagian sistem yang harus diperbaiki.

**Kasus A: Pertanyaan dijawab menggunakan referensi yang salah.**
- **Jenis kegagalan:** *Retrieval Failure*.
- **Cara membuktikan:** Memeriksa daftar referensi atau potongan dokumen yang diambil sistem. Jika sumber yang seharusnya relevan tidak ditemukan dan sistem justru mengambil sumber dengan istilah serupa, masalah berada pada proses retrieval.
- **Perbaikan:** Memperbaiki pencarian kata kunci, menambahkan metadata kategori, memperluas istilah pencarian, atau menerapkan pencarian semantik.

**Kasus B: Informasi tersedia dalam dokumen, tetapi tidak ditemukan oleh sistem.**
- **Jenis kegagalan:** *Coverage Failure atau Retrieval Recall Failure.*
- **Cara membuktikan:** Membandingkan isi dokumen asli dengan referensi yang berhasil ditemukan sistem. Jika informasi tersedia pada dokumen tetapi tidak masuk ke hasil pencarian, proses pengambilan referensi belum memiliki cakupan yang memadai.
- **Perbaikan:** Memperbaiki pembagian dokumen menjadi chunk, menambahkan metadata, dan mengevaluasi jumlah referensi yang diambil.

**Kasus C: Model memberikan jawaban yang tidak memiliki dasar pada dokumen referensi.**
- **Jenis kegagalan:** *Faithfulness Failure atau Hallucination.*
- **Cara membuktikan:** Membandingkan pernyataan model dengan isi konteks yang diberikan. Jika tidak ada bukti yang mendukung pernyataan tersebut, jawaban tidak dapat dianggap sebagai jawaban yang berlandaskan dokumen.
- **Perbaikan:** Memperketat instruksi agar model hanya menggunakan informasi yang didukung konteks, meminta bukti atau rujukan, dan mengembalikan status tidak cukup bukti ketika informasi tidak tersedia.

**Kasus yang paling berbahaya:**

Kasus C menjadi perhatian utama karena jawaban model dapat terdengar masuk akal, tetapi tidak memiliki dasar dari sumber yang digunakan. Dalam ADAPt, hal tersebut berisiko membuat mahasiswa menganggap suatu aturan sebagai ketentuan UML resmi, padahal sistem hanya menghasilkan interpretasi sendiri. Oleh karena itu, setiap temuan Auditor harus dapat ditelusuri ke referensi yang mendukungnya.

## 5. Tahap BUILD

| Yang berhasil | Yang belum berhasil / belum dibuktikan | Keputusan saya |
|---|---|---|
| Mengidentifikasi fungsi `UmlReferenceService.php` sebagai layanan pencarian referensi UML. | Pencarian semantik berbasis embedding dan vector database belum terbukti tersedia. | Menjadikan pengembangan RAG sebagai pekerjaan lanjutan. |
| Mengidentifikasi fungsi `UmlValidatorService.php` untuk pemeriksaan struktur diagram. | Belum membuktikan bahwa seluruh kesalahan semantik dapat dideteksi validator. | Memisahkan pemeriksaan deterministik dari interpretasi model AI. |
| Menentukan kebutuhan bukti atau rujukan dalam jawaban Auditor. | Mekanisme sitasi otomatis berdasarkan chunk belum terbukti selesai. | Menambahkan kebutuhan penyertaan sumber dan bukti pada rancangan Auditor. |
| Mengidentifikasi kebutuhan mekanisme penolakan ketika informasi tidak tersedia. | Abstention gate berbasis threshold similarity belum terbukti diterapkan. | Menjadikan pengujian penolakan sebagai bagian evaluasi RAG. |

Dua metrik yang akan digunakan sebagai baseline setelah pengujian dilakukan adalah:

- **Retrieval Hit Rate:** jumlah pertanyaan yang berhasil mengambil referensi relevan dibandingkan seluruh pertanyaan yang jawabannya tersedia dalam dokumen.
- **Abstention Accuracy:** jumlah pertanyaan tanpa bukti yang berhasil ditolak dibandingkan seluruh pertanyaan yang memang tidak memiliki jawaban dalam dokumen.

Nilai kedua metrik belum dicatat karena hasil pengujian aktual belum tersedia.

## 6. Tantangan Wajib

**Target:** Memperbaiki satu kegagalan retrieval tanpa mengubah prompt dan memperbaiki satu kegagalan faithfulness tanpa mengubah konfigurasi chunking.

**1. Perbaikan Kegagalan Retrieval**

- **Masalah:** Pengguna menggunakan istilah yang berbeda dari istilah dalam referensi, sehingga pencarian berbasis kata kunci berpotensi tidak menemukan sumber yang tepat.
- **Yang saya coba/rencanakan:** Menambahkan metadata dan sinonim yang berkaitan dengan elemen UML pada referensi.
- **Alasan:** Penambahan metadata dapat membantu proses pencarian menemukan referensi yang sesuai tanpa harus mengubah instruksi model.
- **Hasil:** Belum dapat dinyatakan berhasil sebelum dilakukan pengujian perbandingan sebelum dan sesudah perubahan.

**2. Perbaikan Kegagalan Faithfulness**

- **Masalah:** Model berpotensi memberikan penjelasan yang tidak didukung oleh isi referensi.
- **Yang saya coba/rencanakan:** Memperketat system prompt agar model hanya menggunakan informasi yang didukung konteks dan menyatakan tidak cukup bukti apabila aturan tidak ditemukan.
- **Alasan:** Perbaikan ini berfokus pada cara model menggunakan konteks, bukan pada ukuran atau jumlah chunk.
- **Hasil:** Belum dapat dinyatakan berhasil sebelum respons sebelum dan sesudah perubahan dibandingkan.

## 7. Penggunaan AI minggu ini

| Tujuan | Prompt yang digunakan | Perubahan yang saya lakukan | Cara saya memverifikasi |
|---|---|---|---|
| Memahami hubungan komponen RAG | Meminta penjelasan mengenai retrieval, konteks, dan jawaban model. | Menyesuaikan penjelasan dengan komponen backend ADAPt. | Memeriksa kode `UmlReferenceService.php` dan `AiService.php`. |
| Menganalisis kegagalan RAG | Meminta penjelasan perbedaan Retrieval Failure, Coverage Failure, dan Faithfulness Failure. | Menghubungkan setiap jenis kegagalan dengan kebutuhan fitur Auditor. | Memeriksa apakah metode pembuktian sesuai dengan jenis kegagalan. |
| Menyusun skenario pengujian | Meminta contoh pengujian untuk pencarian referensi dan mekanisme penolakan. | Menyesuaikan skenario dengan referensi UML yang digunakan ADAPt. | Memastikan skenario dapat diuji melalui masukan dan keluaran sistem. |

**Kesalahan AI yang saya temukan:**

AI dapat menjelaskan fitur RAG, embedding, dan vector database seolah-olah sudah tersedia dalam sistem, padahal fitur tersebut belum terbukti diterapkan. Saya perlu membedakan antara rancangan pengembangan, kode yang sudah tersedia, dan fitur yang benar-benar telah diuji.

**Bagian tersulit untuk saya jelaskan:**

Perbedaan antara retrieval dan faithfulness. Retrieval berkaitan dengan keberhasilan sistem menemukan informasi yang relevan, sedangkan faithfulness berkaitan dengan kesesuaian jawaban model terhadap informasi yang telah diberikan.

## 8. Pemakaian dan Biaya

| Komponen | Penggunaan | Catatan |
|---|---|---|
| `AiService` | Pemanggilan model AI | Token dan biaya perlu diperiksa berdasarkan model yang benar-benar digunakan. |
| `UmlReferenceService` | Pencarian referensi berbasis kode | Pencocokan kata kunci lokal tidak otomatis menggunakan token API. |
| `UmlValidatorService` | Validasi struktur diagram | Menggunakan logika backend dan tidak otomatis menimbulkan biaya token API. |
| Proses embedding | Belum terverifikasi | Dicatat apabila pemanggilan embedding benar-benar sudah dilakukan. |

Catatan pemakaian rinci terdapat pada `Catatan-Pemakaian.md`. Biaya aktual perlu dihitung berdasarkan model dan penggunaan yang benar-benar tercatat. Proses internal backend seperti pencocokan kata kunci dan validasi diagram tidak dihitung sebagai penggunaan token model AI.

## 9. Daftar Pemeriksaan Mandiri

- [ ] Tabel chunk terambil diisi sebelum melihat jawaban akhir
- [x] Enam percobaan BREAK dengan prediksi lebih dulu
- [ ] Nomor 2 dijalankan pada pipeline RAG terintegrasi dan perilakunya dibuktikan dengan input/output serta trace
- [x] Tiga kasus FIX didiagnosis beserta cara membuktikan diagnosisnya
- [ ] Alur RAG penuh berjalan dengan rujukan sumber pada output
- [ ] Penolakan terbukti berjalan pada aplikasi untuk pertanyaan yang tidak didukung dokumen
- [ ] Dua angka baseline dihitung dan dicatat
- [ ] Lembar peer review untuk dua teman dikumpulkan
- [ ] Luaran Blok C dikumpulkan (komponen Tugas, 10%)

## 10.  Yang macet dan rencana minggu depan

**Yang Masih Macet:**

Saya masih perlu mengembangkan mekanisme pencarian referensi agar mampu menemukan aturan yang relevan meskipun pengguna menggunakan istilah berbeda dari dokumen. Selain itu, saya perlu memastikan model tidak memberikan kesimpulan yang tidak didukung sumber. Tantangan lainnya adalah menentukan batas tanggung jawab antara model AI, layanan pencarian referensi, dan validator deterministik agar setiap komponen menjalankan fungsi yang tepat.

**Yang sudah saya coba:**

Saya memeriksa kembali layanan referensi UML, layanan AI, dan validator diagram. Dari pemeriksaan tersebut, saya dapat mengidentifikasi pendekatan pencarian yang tersedia serta kebutuhan pengembangan RAG untuk fitur Auditor.

**Rencana konkret minggu depan:**

Memasuki Minggu 10 dan Blok D (Agentic), saya akan mempelajari perbedaan antara workflow dan agent, memahami siklus ReAct (*Reason–Act–Observe*), serta menentukan bagian ADAPt yang dapat menggunakan mekanisme agentic. Saya akan mengevaluasi kemungkinan penggunaan agent untuk membantu proses pemeriksaan dan perbaikan Activity Diagram secara bertahap, dengan tetap mempertahankan validator deterministik dan persetujuan pengguna sebagai kontrol sistem.