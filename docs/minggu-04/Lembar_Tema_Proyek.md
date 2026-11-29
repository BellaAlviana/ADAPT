# LEMBAR TEMA PROYEK

**Nama**: Bella Alviana
**NIM**: 10241015
**Program studi**: Sistem Informasi
**Kode peserta K**: Dibebaskan (ketentuan kelas membebaskan penentuan K; lingkup dokumen, tool, dan kasus uji disesuaikan langsung dengan kebutuhan proyek ADAPt)

## Angka Lingkup Saya
**Catatan:** ADAPt dirancang memiliki dua fungsi utama, yaitu pembuatan
diagram dari narasi dan audit diagram dari gambar serta skenario.
Karena kode peserta K dibebaskan, jumlah dokumen rujukan, kasus uji (14 kasus pada Minggu 14), dan mode output ditetapkan langsung sesuai kebutuhan fungsional ADAPt tanpa terikat rumus K.

## 1. Persoalan

### Judul Kerja Produk

**ADAPt: Activity Diagram Analysis & Processing Tool untuk Membantu
Mahasiswa Pemula dalam Pembuatan dan Audit Activity Diagram Berbasis AI
Generatif.**

### Siapa yang Mengalami Persoalan Ini?

Mahasiswa program studi Sistem Informasi dan program studi lain yang
mempelajari Analisis dan Perancangan Sistem, khususnya mahasiswa pemula
yang sedang mempelajari pemodelan proses menggunakan UML (*Unified
Modeling Language*). Pengguna sasaran adalah mahasiswa yang belum
terbiasa menerjemahkan deskripsi proses berbentuk narasi menjadi
*Activity Diagram*, menentukan aktivitas, alur kontrol, percabangan
(*decision*), serta alur paralel (*fork* dan *join*).

### Bagaimana Persoalan Ini Diselesaikan Sekarang?

Mahasiswa biasanya membaca studi kasus atau deskripsi proses, kemudian
mengidentifikasi aktivitas dan menyusun *Activity Diagram* secara manual
menggunakan aplikasi seperti diagrams.net (draw.io). Mahasiswa juga
memeriksa kembali diagram dengan membandingkan hasilnya terhadap materi
perkuliahan, dokumentasi UML, contoh diagram, atau meminta masukan dari
dosen dan teman.

### Mengapa Cara Sekarang Tidak Memadai?

Cara tersebut membutuhkan pemahaman notasi UML dan ketelitian dalam
menerjemahkan narasi menjadi alur aktivitas. Mahasiswa pemula sering
mengalami kesulitan menentukan urutan aktivitas, kondisi percabangan,
alur paralel, serta hubungan antarelemen. Pemeriksaan manual juga
membutuhkan waktu dan belum tentu dapat menunjukkan letak kesalahan
beserta alasan berdasarkan aturan UML. Selain itu, mahasiswa harus
berpindah antara materi pembelajaran, aplikasi pembuat diagram, dan
sumber referensi untuk memeriksa hasil pekerjaannya.

## 2. Mengapa AI Generatif

### Mengapa Persoalan Ini Tidak Cukup Diselesaikan dengan Basis Data, Formulir, atau Seperangkat Aturan Biasa?

Persoalan ini tidak cukup diselesaikan hanya dengan basis data,
formulir, atau aturan biasa karena masukan pengguna berupa narasi proses
bisnis yang memiliki variasi bahasa, susunan kalimat, istilah, dan
tingkat kelengkapan informasi. Sistem berbasis aturan dapat memeriksa
ketentuan struktural tertentu, tetapi tidak cukup fleksibel untuk
memahami berbagai bentuk deskripsi proses dan mengidentifikasi maksud
aktivitas dari bahasa alami. AI generatif diperlukan untuk membantu
menafsirkan narasi dan mengubahnya menjadi representasi aktivitas yang
terstruktur. Namun, hasil AI tetap harus diperiksa menggunakan validator
berbasis aturan agar tidak menghasilkan diagram yang bertentangan dengan
ketentuan UML.

### Apa yang Membuat Persoalan Ini Membutuhkan Kemampuan Memahami Bahasa?

Sistem perlu memahami deskripsi proses dalam bahasa alami,
mengidentifikasi aktor atau pihak yang terlibat, mengenali aktivitas,
menentukan urutan proses, serta mengidentifikasi kondisi yang
menyebabkan percabangan. Sistem juga perlu memahami hubungan
antaraktivitas dari kalimat yang mungkin tidak disusun secara teknis.
Pada fitur audit, sistem perlu menghubungkan informasi pada gambar
diagram dengan narasi atau skenario yang diberikan pengguna untuk
menemukan ketidaksesuaian antara keduanya.

## 3. Ukuran Keberhasilan

### Apa yang Menjadi Bukti Bahwa Produk Ini Berhasil?

Produk dinilai berhasil apabila mampu:

1. Mengubah narasi proses menjadi representasi *Activity Diagram* yang terstruktur dalam format JSON.
2. Mengidentifikasi elemen UML seperti *initial node*, *action*, *decision*, *merge*, *fork*, *join*, dan *final node* sesuai kebutuhan proses.
3. Menghasilkan berkas XML yang valid dan dapat dibuka menggunakan diagrams.net.
4. Memeriksa struktur diagram berdasarkan aturan UML dan memberikan temuan audit yang disertai alasan serta bukti yang dapat ditelusuri.
5. Mengidentifikasi informasi yang tidak lengkap atau ambigu dan meminta klarifikasi, bukan mengarang aktivitas maupun alur proses.
6. Memberikan status hasil pemrosesan berupa `success`, `needs_clarification`, atau `failed`.
7. Menghasilkan keluaran yang konsisten terhadap kumpulan kasus uji yang telah disiapkan.

### Siapa yang Dapat Memeriksa Output-nya Benar atau Salah?

Kebenaran output dapat diperiksa oleh dosen atau asisten dosen yang
memahami pemodelan UML, mahasiswa yang memahami materi *Activity
Diagram*, serta pengembang melalui validator otomatis. Hasil diagram
dapat diperiksa dengan membandingkan narasi awal, struktur JSON, aturan
UML, dan hasil visual yang dibuka melalui diagrams.net.

### Apa yang Terjadi Bila Output-nya Salah, dan Siapa yang Menanggungnya?

Apabila output salah, diagram dapat menggambarkan proses yang tidak
sesuai dengan kebutuhan atau mengandung kesalahan notasi dan alur
kontrol. Pengguna, yaitu mahasiswa, berisiko memperoleh pemahaman yang
keliru apabila langsung menerima hasil tanpa pemeriksaan. Oleh karena
itu, ADAPt tidak boleh menjadikan hasil AI sebagai keputusan akhir.
Sistem harus memberikan peringatan, menunjukkan bagian yang perlu
diperiksa, meminta klarifikasi apabila informasi tidak cukup, atau
menolak menghasilkan keluaran apabila validasi gagal. Tanggung jawab
untuk menyetujui dan menggunakan diagram akhir tetap berada pada
pengguna, dengan pengawasan dosen dalam konteks pembelajaran.

## 4. Dokumen Rujukan

| # | Judul | Penerbit / asal | Tahun | Halaman | Status kelayakan |
|---|---|---|---|---|---|
| 1 | *OMG Unified Modeling Language (OMG UML), Version 2.5.1* | Object Management Group (OMG) | 2017 | Bagian *Activities*, khususnya *Activity Nodes*, *Control Flows*, *Decision Nodes*, *Fork Nodes*, dan *Join Nodes* | Layak sebagai standar resmi UML dan rujukan utama validasi diagram. |
| 2 | *UML 2.5.1 Diagram Interchange Metamodel* | Object Management Group (OMG) | 2017/2018 | Metamodel UML Diagram Interchange (UMLDI), untuk memahami representasi informasi diagram | Layak sebagai dokumen resmi pendukung representasi diagram UML. |
| 3 | *Export your diagram to an XML file* | diagrams.net (draw.io) | Tidak dicantumkan | Panduan ekspor diagram ke XML, termasuk opsi ekspor dan format berkas | Layak sebagai dokumentasi resmi untuk memastikan keluaran dapat digunakan pada diagrams.net. |
| 4 | *Extensible Markup Language (XML) 1.0 (Fifth Edition)* | World Wide Web Consortium (W3C) | 2008 | Aturan sintaks XML, elemen, atribut, dan ketentuan *well-formed XML* | Layak sebagai standar resmi untuk pemeriksaan sintaks XML. |
| 5 | *The JavaScript Object Notation (JSON) Data Interchange Format (RFC 8259)* | Internet Engineering Task Force (IETF) | 2017 | Struktur data JSON, objek, array, string, angka, dan nilai | Layak sebagai standar format pertukaran data untuk struktur JSON keluaran AI. |

### Tautan Dokumen Rujukan

1.  OMG UML 2.5.1 -- [PDF
    resmi](https://www.omg.org/spec/UML/2.5.1/PDF).
2.  OMG UML 2.5.1 -- [Halaman spesifikasi dan dokumen
    pendukung](https://www.omg.org/spec/UML/2.5.1).
3.  diagrams.net -- [Export your diagram to an XML
    file](https://www.drawio.com/docs/manual/export/export-to-xml/).
4.  W3C -- [XML 1.0 Fifth Edition](https://www.w3.org/TR/xml/).
5.  IETF -- [RFC 8259 JSON Data Interchange
    Format](https://www.rfc-editor.org/rfc/rfc8259).

**Catatan kelayakan:** Dokumen nomor 1--5 merupakan kandidat rujukan
yang relevan dan berasal dari penerbit resmi. Sebelum dikumpulkan, unduh
atau simpan salinan dokumen yang akan digunakan, periksa bagian yang
benar-benar mendukung kebutuhan ADAPt, dan catat halaman PDF atau bagian
dokumentasi yang dipakai. Jangan mengisi nomor halaman berdasarkan
perkiraan.

### Konfirmasi

- [x] Seluruh dokumen sah saya pakai.
- [x] Tidak ada data pribadi orang sungguhan di dalamnya.
- [x] Sedikitnya enam pertanyaan uji saya terjawab oleh kumpulan ini.

Konfirmasi ketiga perlu dilakukan setelah kumpulan dokumen diperiksa
terhadap pertanyaan uji yang akan dibuat. Lima dokumen di atas belum
otomatis membuktikan bahwa seluruh pertanyaan uji sudah terjawab.

## 5. Uji Lima Kriteria Penolakan

1. **AI tidak dipaksakan pada persoalan deterministik --- LOLOS.** Persoalan utama ADAPt melibatkan interpretasi narasi bahasa alami dan pencocokan informasi dari gambar dengan skenario, sedangkan pemeriksaan aturan UML dan sintaks XML tetap dilakukan menggunakan validator deterministik.
2. **Output dapat dibuktikan benar atau salah --- LOLOS.** Hasil dapat diperiksa melalui kesesuaian diagram dengan narasi, aturan UML, validitas struktur JSON, dan keberhasilan berkas XML dibuka di diagrams.net.
3. **Sumber pengetahuan tersedia dan sah --- LOLOS.** ADAPt menggunakan standar resmi OMG UML, dokumentasi resmi diagrams.net, standar XML dari W3C, dan standar JSON dari IETF sebagai kandidat sumber pengetahuan.
4. **Tidak bergantung pada data pribadi nyata --- LOLOS.** Pengujian
menggunakan skenario proses buatan atau data sintetis sehingga tidak memerlukan data pribadi mahasiswa maupun individu sungguhan.
5. **Lingkupnya muat dikerjakan seorang diri selama 12 minggu --- LOLOS DENGAN PEMBATASAN.** Pengembangan difokuskan pada dua fungsi utama, yaitu pembuatan diagram dari narasi dan audit diagram, dengan jumlah elemen UML, format keluaran, serta mekanisme validasi yang dibatasi agar realistis dikerjakan dalam waktu proyek.

**Catatan:** Kriteria kelima perlu disepakati dengan dosen karena rencana lapisan pada lembar ini mencakup minggu 4--16, sedangkan kriteria penolakan menyebut batas pengerjaan 12 minggu. Lingkup harus diprioritaskan dan tidak boleh berkembang menjadi aplikasi pemodelan UML yang lengkap.

## 6. Batas yang Saya Tetapkan Sendiri

### Produk Ini Tidak Dimaksudkan untuk:

1. Menggantikan peran dosen dalam mengajarkan konsep dan notasi UML.
2. Menggantikan aplikasi diagrams.net sebagai alat utama penyuntingan diagram.
3. Menghasilkan seluruh jenis diagram UML, seperti *Use Case Diagram*, *Class Diagram*, *Sequence Diagram*, dan diagram lainnya.
4. Menjamin bahwa seluruh hasil AI selalu benar tanpa pemeriksaan pengguna.
5. Membuat keputusan bisnis atau menentukan kebijakan operasional berdasarkan diagram.
6. Menambahkan aktivitas, aktor, kondisi, atau alur proses yang tidak didukung oleh narasi maupun skenario pengguna.
7. Mengubah standar UML atau membuat aturan notasi sendiri yang bertentangan dengan dokumen rujukan resmi.

### Keputusan yang Tidak Boleh Diserahkan kepada Produk Ini

ADAPt tidak boleh menentukan sendiri kebenaran kebutuhan bisnis,
memutuskan aktivitas yang tidak dijelaskan pengguna, atau menyetujui
diagram sebagai representasi final suatu sistem tanpa pemeriksaan
manusia. Sistem juga tidak boleh menghilangkan informasi yang ambigu
dengan membuat asumsi sendiri. Apabila informasi tidak mencukupi, ADAPt
harus meminta klarifikasi atau memberikan status `needs_clarification`.

## 7. Rencana lapisan

| Blok | Yang akan saya tambahkan | Risiko terbesar |
|---|---|---|
| B — Kendali (Mgg 4–6) | Menetapkan system prompt dan instruksi produk pada `instruksi/v1.md`; membuat aturan batasan AI; menyusun format JSON keluaran; menerapkan status `success`, `needs_clarification`, dan `failed`; menambahkan validasi skema serta mekanisme penanganan masukan ambigu. | AI menghasilkan aktivitas atau alur yang tidak terdapat dalam narasi, memberikan jawaban yang tidak konsisten, atau mengabaikan batasan instruksi. |
| C — Grounding (Mgg 7–9) | Menerapkan RAG (*Retrieval-Augmented Generation*) menggunakan dokumen rujukan terkurasi, terutama OMG UML 2.5.1; memecah dokumen menjadi bagian-bagian (*chunk*) dengan metadata judul, bagian, halaman, dan sumber; menambahkan bukti rujukan pada hasil audit; menerapkan aturan agar AI tidak menebak ketika bukti tidak ditemukan. | Sistem mengambil bagian dokumen yang tidak relevan, salah menghubungkan aturan UML dengan temuan, atau memberikan rujukan yang tidak mendukung kesimpulan. |
| D — Agentic (Mgg 10–13) | Mengintegrasikan alur kerja beberapa komponen: AI untuk interpretasi narasi dan gambar, validator JSON/UML, *Graph Layout Engine* menggunakan Dagre, XML Generator, serta XML Parser dan Validator. Menambahkan mekanisme perbaikan otomatis maksimal dua kali sebelum hasil dinyatakan gagal. | Kesalahan pada satu komponen memengaruhi komponen berikutnya, perbaikan otomatis justru mengubah maksud proses, atau XML yang dihasilkan tidak sesuai dengan struktur diagram. |
| E — Kematangan (Mgg 14–16) | Melakukan pengujian integrasi dan regresi; mengevaluasi kesesuaian hasil terhadap kasus uji; memperbaiki kesalahan yang ditemukan; memastikan XML dapat dibuka di diagrams.net; menyusun dokumentasi penggunaan, batasan produk, dan hasil evaluasi berdasarkan pengujian yang benar-benar dilaksanakan. | Kasus uji belum mencakup variasi masukan yang cukup, hasil pengujian tidak konsisten, atau masih terdapat kesalahan yang belum terdeteksi saat evaluasi. |
------------------------------------------------------------------------

**Tanda tangan mahasiswa:**
................................................

**Tanggal:** ................................................

**Catatan dosen:**

................................................................................\
................................................................................

**Vonis:** DITERIMA / DITERIMA DENGAN PERBAIKAN / DITOLAK
