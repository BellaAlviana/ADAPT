# CATATAN PROSES — MINGGU 7

**Nama / NIM:** Bella Alviana / 10241015  
**Program Studi:** Sistem Informasi  
**Tanggal:** 13 Oktober 2026  
**Produk:** ADAPt (*Activity Diagram Analysis & Processing Tool*)

---

## 1. Hal yang Dikerjakan Minggu Ini

Memasuki **Blok C (Grounding)**, kegiatan pembelajaran berfokus pada bagaimana memberikan pengetahuan khusus kepada model AI melalui dokumen rujukan agar jawaban yang dihasilkan memiliki dasar yang dapat ditelusuri.

Pada pengembangan ADAPt, grounding diperlukan untuk mendukung proses pembuatan dan pemeriksaan Activity Diagram. ADAPt memiliki dua kemampuan utama, yaitu Generator yang mengubah narasi proses menjadi draf diagram dan Auditor yang menganalisis gambar diagram bersama narasi untuk menemukan kemungkinan kesalahan logika.

Agar hasil AI tidak hanya bergantung pada pengetahuan umum model, sistem dirancang menggunakan dokumen rujukan, terutama OMG UML Version 2.5.1 dan materi perkuliahan yang relevan. Referensi tersebut nantinya digunakan untuk mendukung temuan dan rekomendasi, khususnya pada fitur Auditor.

Kegiatan minggu ini meliputi pemilihan dokumen rujukan, pemotongan dokumen secara manual (*semantic chunking*), eksperimen retrieval dan embedding, analisis kelemahan rancangan RAG, serta penyusunan `rancangan-rag.md`.

**Luaran minggu ini adalah rancangan awal mekanisme grounding ADAPt.** Integrasi dan penyelesaian grounding secara menyeluruh tetap menjadi target pengembangan Minggu 9 sesuai rencana lapisan pada `Rancangan Sistem.md`.

**Batas status implementasi:** Hasil eksperimen pada catatan minggu ini menggambarkan kegiatan pembelajaran/pengujian retrieval, bukan bukti bahwa seluruh pipeline RAG sudah terpasang di aplikasi ADAPt. Pemeriksaan kode saat ini menunjukkan `UmlReferenceService.php` memilih aturan statis dengan pola dan kata kunci; konteks tersebut dipakai pada jalur Generator Gemini. Embedding/vector search dan integrasi retrieval dinamis pada Auditor belum terbukti tersedia. Artefak eksperimen eksternal (jika ada) perlu disimpan terpisah agar model, skor, dan hasilnya dapat diverifikasi.

---

## 2. Tahap READ

Dokumen utama yang digunakan adalah **OMG Unified Modeling Language (OMG UML) Version 2.5.1**, khususnya pembahasan Activity, Actions, Control Nodes, Decision, Fork, Join, dan Guard.

Pemilihan dokumen ini disesuaikan dengan ruang lingkup ADAPt yang berfokus pada pembuatan dan pemeriksaan UML Activity Diagram.

### 2.1 Aturan Pemotongan Dokumen

Pemotongan dilakukan berdasarkan batas semantik atau pembahasan setiap elemen notasi UML. Tujuannya agar satu chunk tetap memiliki konteks yang cukup untuk dipahami tanpa harus selalu membaca seluruh dokumen.

Aturan pemotongan yang digunakan:

> Dokumen dipotong berdasarkan struktur subbab atau topik elemen notasi UML. Setiap potongan harus mempertahankan penjelasan aturan, konteks, dan hubungan dengan elemen lain yang diperlukan untuk memahami pembahasan.

### 2.2 Lima Chunk Pertama

| No. | Ringkasan Isi Chunk | Bisa Dipahami Tanpa Chunk Lain? | Informasi yang Hilang Jika Dibaca Terpisah |
|---|---|---|---|
| 1 | Definisi umum Activity dan semantik token flow | Ya | Penjelasan bentuk visual dari masing-masing node |
| 2 | Aturan sintaksis dan perilaku `InitialNode` | Ya | Penjelasan mengenai aliran kontrol menuju aktivitas berikutnya |
| 3 | Aturan semantik eksekusi `ActionNode` | Ya | Hubungan dengan guard condition pada percabangan |
| 4 | Ketentuan `DecisionNode` dan `MergeNode` | Sebagian | Konteks hubungan percabangan dan penggabungan aliran |
| 5 | Ketentuan `ForkNode` dan `JoinNode` | Ya | Konteks bagaimana aliran paralel dimulai dari aktivitas sebelumnya |

### 2.3 Pertanyaan untuk Menguji Dokumen

**Tiga pertanyaan yang jawabannya tersedia dalam dokumen:**

1. Apakah initial node boleh memiliki incoming edge? (Target: Chunk 2).
2. Apa syarat kelanjutan aliran token pada join node? (Target: Chunk 5).
3. Kapan merge node digunakan dalam Activity Diagram? (Target: Chunk 4).

**Satu pertanyaan yang jawabannya tidak tersedia dalam dokumen:**

"Bagaimana aturan resmi penamaan multi-threaded loop token pada standar ISO/OMG UML versi 3.0?"

Pertanyaan ini digunakan sebagai pertanyaan jebakan. Sistem diharapkan tidak mengarang jawaban atau menganggap standar tersebut tersedia dalam kumpulan dokumen rujukan. Jika informasi tidak ditemukan, sistem harus menyatakan bahwa referensi yang tersedia belum cukup untuk memastikan jawaban.

---

## 3. Tahap BREAK

Saya melakukan lima percobaan untuk memahami pengaruh ukuran chunk, overlap, dan kemiripan semantik terhadap hasil pencarian dokumen.

Eksperimen ini digunakan sebagai dasar untuk menentukan rancangan retrieval yang sesuai dengan kebutuhan ADAPt. Hasilnya tidak boleh disamakan dengan pengujian pipeline RAG terintegrasi pada aplikasi.

| No. | Percobaan | Prediksi | Hasil Pengujian |
|---|---|---|---|
| 1 | Ukuran chunk sangat kecil (±1 kalimat) | Hasil pencarian menjadi lebih spesifik dan akurat | Konteks kalimat terputus. Contohnya, kalimat "harus berupa kata kerja" tidak menjelaskan bahwa pembahasan tersebut berkaitan dengan action node. |
| 2 | Ukuran chunk sangat besar (±3 halaman) | Konteks lebih lengkap sehingga jawaban lebih menyeluruh | Banyak informasi yang tidak relevan ikut terbawa. Hal ini membuat pencarian kurang spesifik dan meningkatkan jumlah konteks yang diberikan kepada model. |
| 3 | Tanpa overlap dan dengan overlap 15% | Perbedaan hasil tidak terlalu terlihat | Overlap membantu mempertahankan kalimat transisi antarchunk sehingga hubungan pembahasan, seperti fork dan join, tidak mudah terputus. |
| 4 | Pertanyaan menggunakan istilah berbeda dari dokumen | Pencarian tidak dapat menemukan informasi | Pencarian semantik berhasil menemukan chunk yang membahas `control flow` meskipun pertanyaan menggunakan istilah "garis alur aktivitas". |
| 5 | Pertanyaan yang jawabannya tidak tersedia | Sistem mengembalikan hasil kosong | Sistem tetap mengembalikan chunk terdekat dengan similarity score sebesar 0.61. |

### Refleksi Percobaan Nomor 5

Percobaan kelima menunjukkan bahwa hasil pencarian berdasarkan kemiripan tidak selalu menjamin relevansi informasi. Sistem tetap dapat mengembalikan chunk yang memiliki nilai kemiripan tertinggi meskipun informasi yang ditanyakan tidak tersedia dalam dokumen.

Hal tersebut menjadi perhatian penting bagi ADAPt karena hasil pencarian yang tidak relevan dapat menyebabkan Auditor memberikan temuan yang tidak memiliki dasar rujukan.

Oleh karena itu, rancangan grounding ADAPt perlu mempertimbangkan:

1. *Similarity threshold* untuk menyaring hasil retrieval.
2. Pemeriksaan relevansi chunk sebelum diberikan kepada model.
3. Penyimpanan metadata agar sumber aturan dapat ditelusuri.
4. Mekanisme *abstention* ketika referensi yang tersedia tidak cukup.
5. Penyampaian bukti dan sumber aturan pada hasil audit.

Dengan mekanisme tersebut, ADAPt tidak hanya mencari dokumen yang paling mirip, tetapi juga mempertimbangkan apakah informasi yang ditemukan benar-benar dapat mendukung hasil pemeriksaan.

---

## 4. Tahap FIX

Pada tahap ini, saya menganalisis rancangan RAG yang memiliki empat kelemahan, yaitu chunking tanpa overlap, tidak adanya metadata, retrieval tanpa threshold, dan prompt yang memperbolehkan model menggunakan pengetahuan sendiri.

Walaupun contoh permasalahan berasal dari sistem informasi peraturan zonasi, prinsip perbaikannya dapat diterapkan pada ADAPt.

| No. | Kesalahan Rancangan | Dampak pada Sistem | Perbaikan untuk ADAPt |
|---|---|---|---|
| 1 | Chunking tetap setiap 2.000 karakter tanpa overlap | Penjelasan aturan UML dapat terpotong sehingga konteksnya tidak utuh | Menggunakan pemotongan berdasarkan struktur semantik, seperti subbab dan topik notasi UML, dengan overlap sebagai nilai awal pengujian |
| 2 | Tidak menggunakan metadata | Sumber aturan dan lokasi pembahasan sulit ditelusuri | Menyimpan metadata seperti `document_id`, `standard_id`, `chapter`, `section_number`, dan `element_type` |
| 3 | Mengambil tiga chunk teratas tanpa threshold | Sistem tetap memberikan informasi yang kurang relevan kepada model | Menguji batas minimum kemiripan dan menolak hasil retrieval yang tidak memenuhi batas tersebut |
| 4 | Prompt memperbolehkan model menggunakan pengetahuan sendiri ketika konteks kurang | Model dapat mengarang aturan atau memberikan rekomendasi yang tidak didukung dokumen | Mewajibkan model menggunakan konteks dan bukti yang tersedia serta menyatakan jika informasi tidak ditemukan |

### Kesalahan yang Paling Berisiko

Kesalahan nomor 4 merupakan salah satu risiko paling serius bagi ADAPt.

Sebagai contoh, ketika Auditor menemukan kemungkinan kesalahan pada penggunaan decision node, sistem seharusnya memberikan temuan berdasarkan aturan UML yang tersedia. Jika model diperbolehkan menggunakan pengetahuan sendiri ketika referensi kurang, model dapat menghasilkan penjelasan yang terdengar benar tetapi tidak memiliki sumber yang dapat diverifikasi.

Hal tersebut bertentangan dengan batasan ADAPt, yaitu tidak menghasilkan keputusan berdasarkan referensi yang tidak tersedia dan tidak menjamin seluruh diagram benar secara otomatis.

Karena itu, sistem perlu menampilkan bukti, sumber aturan, lokasi temuan, serta rekomendasi. Jika referensi tidak mencukupi, temuan harus ditandai sebagai belum dapat dipastikan, bukan sebagai kesalahan yang sudah terbukti.

---

## 5. Tahap BUILD

Saya menyusun `rancangan-rag.md` sebagai dokumen perencanaan grounding yang akan menjadi dasar pengembangan komponen Document Retriever pada ADAPt. Pemeriksaan kode aplikasi tidak membuktikan adanya embedding/vector database, threshold similarity, atau retrieval chunk dokumen; layanan yang tersedia masih berupa katalog aturan statis dan pencocokan pola/kata kunci. Retrieval tersebut dipanggil pada jalur Generator Gemini, bukan sebagai Document Retriever dinamis untuk Auditor.

Rancangan ini disesuaikan dengan bagian Grounding pada `Rancangan Sistem.md`.

### 5.1 Daftar Dokumen Rujukan

| No. | Dokumen | Kegunaan dalam ADAPt | Status |
|---|---|---|---|
| 1 | OMG Unified Modeling Language (OMG UML) Version 2.5.1 | Rujukan utama aturan Activity, Actions, Control Nodes, Decision, Fork, Join, dan Guard | Rujukan utama; bagian yang digunakan perlu diverifikasi |
| 2 | Materi Perkuliahan Activity Diagram | Mendukung pemahaman notasi, alur aktivitas, swimlane, decision, dan fork/join | Perlu disesuaikan dengan materi resmi yang diterima |
| 3 | KBBI Daring | Membantu memeriksa makna dan bentuk kata yang digunakan dalam label aktivitas | Perlu diverifikasi kesesuaian topik dan tanggal akses |

Dokumen OMG UML digunakan sebagai dasar pemeriksaan aturan notasi. Materi perkuliahan digunakan untuk menyesuaikan pemodelan dengan konteks pembelajaran. KBBI digunakan untuk membantu pemeriksaan makna kata, bukan sebagai pengganti standar UML.

### 5.2 Enam Keputusan Rancangan RAG

| Keputusan | Rancangan ADAPt | Alasan |
|---|---|---|
| Ukuran chunk | Berdasarkan unit klausul atau subbab notasi UML, dengan perkiraan 300–500 kata | Menjaga satu pembahasan notasi tetap memiliki konteks yang utuh |
| Overlap | 15% sebagai nilai awal | Mempertahankan informasi yang berada pada batas antarchunk |
| Jumlah chunk (N) | Top-3 sebagai nilai awal | Membatasi konteks yang dikirimkan kepada model, tetapi tetap perlu diuji pada pertanyaan lintas dokumen |
| Similarity threshold | 0.72 sebagai nilai awal pengujian | Menyaring hasil retrieval yang terlalu jauh dari pertanyaan |
| Metadata | `standard_id`, `chapter`, `section_number`, dan `element_type` | Memudahkan penelusuran asal aturan dan jenis notasi yang diperiksa |
| Perilaku jika tidak ditemukan | *Abstention* atau penolakan menjawab | Mencegah sistem memberikan temuan yang tidak memiliki bukti rujukan |

**Catatan:** Nilai 0.72 merupakan nilai awal rancangan, bukan batas yang sudah terbukti paling tepat. Nilai tersebut masih perlu diuji menggunakan pertanyaan yang memiliki jawaban dan pertanyaan yang tidak memiliki jawaban.

### 5.3 Alur Grounding pada ADAPt

Grounding dirancang sebagai komponen pendukung yang menyediakan referensi bagi proses pemeriksaan diagram.

Alur yang direncanakan:

1. Pengguna memasukkan narasi dan gambar Activity Diagram pada fitur Auditor.
2. Model AI membantu menginterpretasikan narasi dan elemen diagram.
3. Sistem mengidentifikasi topik atau aturan UML yang perlu diperiksa.
4. Document Retriever mencari chunk yang relevan dari dokumen rujukan terkurasi.
5. Hasil retrieval beserta metadata dan sumbernya diberikan kepada model sebagai konteks.
6. Model menyusun temuan berdasarkan bukti, lokasi, sumber aturan, dan rekomendasi.
7. Jika referensi tidak cukup, sistem menyatakan bahwa temuan belum dapat dipastikan.

Alur tersebut tetap mengikuti batasan pada `Rancangan Sistem.md`: Document Retriever hanya membaca dokumen terkurasi dan tidak boleh mengubah dokumen sumber.

### 5.4 Format Konteks dan Prompt

Konteks yang diberikan kepada model direncanakan memiliki identitas sumber dan isi chunk agar hasil pemeriksaan dapat ditelusuri.

Contoh struktur konteks:

```xml
<context>
    <source>
        <standard_id>OMG-UML-2.5.1</standard_id>
        <chapter>15</chapter>
        <section_number>[Nomor Klausul]</section_number>
        <element_type>DecisionNode</element_type>
        <content>[Isi chunk dari dokumen rujukan]</content>
    </source>
</context>
```

Instruksi kepada model harus menegaskan bahwa:

- Jawaban harus berdasarkan konteks dokumen yang diberikan.
- Setiap temuan harus memiliki bukti dan sumber aturan.
- Model tidak boleh mengarang nomor klausul atau aturan UML.
- Jika informasi tidak ditemukan, sistem harus menyatakan bahwa referensi belum cukup.
- Jika input pengguna ambigu, sistem dapat meminta klarifikasi.
- Temuan yang belum memiliki bukti tidak boleh langsung dinyatakan sebagai kesalahan.

### 5.5 Sepuluh Pertanyaan Pengujian

Sebagai persiapan evaluasi grounding, disusun rancangan sepuluh pertanyaan dengan komposisi:

- 6 pertanyaan yang jawabannya tersedia dalam satu dokumen.
- 2 pertanyaan yang jawabannya tersebar di dua dokumen.
- 2 pertanyaan yang jawabannya tidak tersedia.

Pertanyaan tersebut akan digunakan untuk mengevaluasi ketepatan retrieval, kelengkapan konteks, ketepatan sumber, dan kemampuan sistem melakukan abstention.

Pengujian lengkap dan evaluasi hasil retrieval menjadi bagian dari pekerjaan lanjutan pada tahap penyelesaian grounding.

---

## 6. Tantangan Wajib

**Target tantangan:** Menjelaskan risiko penggunaan top-3 chunk ketika pertanyaan membutuhkan informasi dari dua dokumen berbeda, kemudian memberikan dua solusi teknis beserta pertimbangan biayanya.

### 6.1 Kasus Pertanyaan

"Apakah kata kerja 'diperiksa' valid digunakan pada action node yang menerima token dari decision node?"

Pertanyaan tersebut membutuhkan dua jenis informasi:

1. **OMG UML Bab 15:** Untuk memahami aturan aliran kontrol dan hubungan decision node dengan aktivitas berikutnya.
2. **Referensi kebahasaan:** Untuk memeriksa makna dan bentuk kata "diperiksa", serta kesesuaiannya dengan kaidah penamaan aktivitas yang digunakan dalam rancangan ADAPt.

KBBI dapat digunakan untuk memeriksa makna dan bentuk kata. Namun, penentuan kaidah aktif dan pasif sebaiknya juga menggunakan referensi tata bahasa atau materi perkuliahan yang sesuai.

### 6.2 Mengapa Top-3 Berisiko Gagal?

Top-3 retrieval hanya mengambil tiga chunk dengan nilai kemiripan tertinggi terhadap pertanyaan.

Apabila istilah teknis seperti `decision node` lebih dominan dalam pencarian, ketiga chunk yang terambil dapat berasal dari dokumen OMG UML. Akibatnya, chunk dari referensi kebahasaan tidak ikut masuk ke konteks meskipun diperlukan untuk menjawab bagian pertanyaan mengenai penggunaan kata.

Kondisi tersebut menyebabkan informasi yang diberikan kepada model tidak lengkap. Model berisiko memberikan jawaban berdasarkan satu sisi informasi saja.

### 6.3 Solusi Teknis Pertama: Top-6 dan Reranker

**Cara kerja:**

1. Sistem mengambil enam chunk teratas dari hasil retrieval awal.
2. Chunk tersebut diproses menggunakan reranker untuk menilai kembali relevansinya terhadap pertanyaan.
3. Sistem memilih chunk yang paling relevan dan tetap mempertimbangkan keterwakilan sumber yang dibutuhkan.
4. Hasil terpilih diberikan kepada model sebagai konteks.

**Perkiraan biaya:**

- Jika menggunakan reranker lokal, biaya API tambahan dapat dihindari, tetapi membutuhkan sumber daya komputasi dan waktu pemrosesan.
- Jika menggunakan layanan reranker eksternal, biaya mengikuti tarif layanan yang digunakan.
- Latensi tambahan perlu diukur melalui pengujian, bukan ditetapkan sebagai angka pasti sebelum implementasi.

### 6.4 Solusi Teknis Kedua: Multi-Query Decomposition

**Cara kerja:**

Pertanyaan utama dipecah menjadi dua subkueri:

- Kueri A: "Apa aturan aliran kontrol dari decision node menuju action node berdasarkan OMG UML?"
- Kueri B: "Bagaimana makna dan bentuk kata 'diperiksa' serta bagaimana penggunaannya dalam kaidah kebahasaan?"

Setiap subkueri diarahkan ke dokumen yang sesuai. Hasilnya kemudian digabungkan sebagai konteks sebelum diberikan kepada model.

**Perkiraan biaya:**

- Jika pemecahan kueri dilakukan menggunakan model AI eksternal, terdapat tambahan penggunaan token dan biaya API.
- Jika menggunakan aturan pemetaan atau pemrosesan lokal, tidak terdapat tambahan biaya token model.
- Jumlah pemanggilan dan penggunaan token perlu dicatat setelah implementasi.

### 6.5 Perbandingan Solusi

| Aspek | Top-6 dan Reranker | Multi-Query Decomposition |
|---|---|---|
| Pendekatan | Memperluas kandidat lalu mengurutkan ulang | Memecah pertanyaan menjadi beberapa subkueri |
| Kelebihan | Dapat meningkatkan relevansi hasil pencarian | Membantu memastikan setiap kebutuhan informasi dicari secara terpisah |
| Keterbatasan | Membutuhkan proses reranking tambahan | Membutuhkan proses pemecahan dan penggabungan hasil |
| Biaya | Komputasi lokal atau biaya layanan reranker | Tambahan biaya model jika pemecahan menggunakan API |
| Kesesuaian untuk ADAPt | Berguna untuk meningkatkan kualitas hasil retrieval | Berguna ketika satu temuan membutuhkan lebih dari satu jenis referensi |

**Kesimpulan tantangan:**

Untuk ADAPt, kedua solusi dapat dipertimbangkan karena pertanyaan audit tidak selalu hanya membutuhkan satu aturan UML. Sistem perlu memastikan bahwa seluruh informasi yang diperlukan tersedia sebelum menyusun temuan.

Solusi akhir perlu dipilih berdasarkan hasil pengujian, ketepatan retrieval, latensi, dan biaya aktual.

---

## 7. Penggunaan AI Minggu Ini

- **Tujuan:** Membantu mengekstrak teks dan tabel dari dokumen PDF OMG UML menjadi format Markdown yang lebih mudah dibaca dan disusun berdasarkan topik pembahasan.
- **Bagian yang dibantu AI:** Ekstraksi dan penyusunan teks agar struktur tabel serta istilah teknis lebih mudah diperiksa.
- **Verifikasi:** Membuka dokumen PDF asli melalui Adobe Reader dan mencocokkan hasil ekstraksi untuk memastikan teks, tabel, dan klausul tidak berubah atau terpotong.
- **Batas penggunaan:** AI hanya membantu proses pengolahan dokumen. Kebenaran isi tetap diperiksa berdasarkan dokumen resmi, bukan langsung menganggap hasil ekstraksi sebagai sumber yang benar.

---

## 8. Pemakaian dan Biaya

Catatan penggunaan API dan estimasi biaya dicatat secara terpisah dalam `Catatan-Pemakaian.md`.

| Aktivitas | Komponen | Keterangan |
|---|---|---|
| Ekstraksi dokumen OMG UML | AI untuk membantu ekstraksi teks | Penggunaan aktual perlu dicocokkan dengan riwayat API |
| Eksperimen embedding dan retrieval | Alat pengujian teks/embedding | Perlu dibedakan dari retrieval berbasis kata kunci pada kode ADAPt |
| Pencarian referensi dalam kode | `UmlReferenceService.php` | Berdasarkan kode yang diperiksa, menggunakan aturan dan pencocokan kata kunci |
| Pemeriksaan struktur UML | `UmlValidatorService.php` | Menggunakan pemrosesan PHP lokal, bukan pemanggilan API AI |

Catatan awal mencantumkan 14 kali pemanggilan dan penggunaan sekitar 11.200 token input serta 1.800 token output dengan estimasi biaya sekitar $0.0021 atau Rp34,00.

Angka tersebut masih perlu diverifikasi berdasarkan identitas model, riwayat pemanggilan API, metadata penggunaan token, dan bukti biaya. Eksperimen embedding juga perlu dipisahkan dari penggunaan API yang benar-benar terjadi pada aplikasi ADAPt.

---

## 9. Daftar Periksaan Mandiri

- [x] Chunking manual dilakukan dan aturannya tertulis
- [x] Sepuluh pertanyaan uji tersusun sesuai komposisi
- [x] Lima percobaan BREAK dengan prediksi lebih dulu, nomor 5 dicatat nilai kemiripannya
- [x] Keempat kesalahan rancangan ditemukan, termasuk yang paling merugikan pengguna
- [x] rancangan-rag.md lengkap enam bagian, setiap keputusan disertai alasan
- [x] Tantangan wajib terjawab dengan dua cara beserta biayanya

---

## 10. Kendala dan Rencana Minggu Berikutnya

### Kendala

Kendala utama dalam kegiatan minggu ini adalah menentukan batas pemotongan dokumen yang dapat mempertahankan konteks aturan UML. Chunk yang terlalu kecil dapat kehilangan informasi penting, sedangkan chunk yang terlalu besar dapat membawa terlalu banyak informasi yang tidak relevan.

Selain itu, nilai kemiripan hasil retrieval tidak selalu menunjukkan bahwa informasi yang ditemukan benar-benar dapat menjawab pertanyaan. Hal tersebut membuat rancangan ADAPt perlu memperhatikan metadata, relevansi sumber, dan mekanisme abstention.

Kendala lainnya adalah menyesuaikan rancangan grounding dengan arsitektur ADAPt secara keseluruhan, terutama dalam membedakan tugas model AI dengan tugas backend validator dan Document Retriever.

### Rencana Minggu Berikutnya

Memasuki Minggu 8, saya akan mempersiapkan Ujian Tengah Semester dengan menyelesaikan dokumen `rancangan-sistem.md`, menyiapkan maksimal delapan slide presentasi, serta memastikan setiap keputusan rancangan dapat dijelaskan berdasarkan kebutuhan ADAPt.

Saya juga akan mempersiapkan demonstrasi Generator dan Auditor, termasuk contoh keberhasilan dan kegagalan yang telah diuji. Penjelasan akan menekankan bahwa AI membantu proses pembuatan dan pemeriksaan diagram, sedangkan validasi teknis dilakukan oleh komponen backend dan keputusan akhir tetap berada pada mahasiswa.

Pengembangan grounding secara lebih lengkap, termasuk pengumpulan dokumen, pembuatan chunk, pengujian retrieval, dan penanganan pertanyaan tanpa bukti, dilanjutkan sesuai target Minggu 9 dalam `Rancangan Sistem.md`.