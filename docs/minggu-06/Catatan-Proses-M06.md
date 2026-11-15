# CATATAN PROSES - MINGGU 6

**Nama / NIM:** Bella Alviana / 10241015  
**Tanggal:** 06 Oktober 2026

---

## 1. Hal yang Dikerjakan Minggu Ini
Materi minggu ini membahas bagaimana model bahasa berinteraksi dengan fungsi eksternal untuk menyelesaikan tugas. Model tidak menjalankan fungsi atau kode secara langsung. Model hanya menghasilkan permintaan pemanggilan tool beserta parameternya, sedangkan backend bertanggung jawab memeriksa dan menjalankan permintaan tersebut.

Pada pengembangan ADAPt, saya mengidentifikasi tiga fungsi yang dapat digunakan untuk mendukung proses pembentukan dan pemeriksaan Activity Diagram, yaitu `retrieve_uml_rules`, `validate_uml_graph`, dan `generate_drawio_layout`. Saya juga mengevaluasi perilaku pemilihan tool, memperbaiki deskripsi fungsi, serta merancang batas akses dan mekanisme penanganan kegagalan.

## 2. Tahap READ

Saya menguji satu siklus pemanggilan tool pada ADAPt untuk memeriksa validitas struktur graf Activity Diagram. Percobaan ini menggunakan tool `validate_uml_graph`.

| Langkah Siklus | Isi Percobaan |
|---|---|
| Pertanyaan pengguna | "Verifikasi apakah diagram ini memiliki initial node dan final node yang valid: `{nodes: [...], edges: [...]}`." |
| Tool yang diminta model | `validate_uml_graph` |
| Parameter yang diminta model | `{"graph_data": {"nodes": [...], "edges": [...]}, "strict_mode": true}` |
| Apakah parameter masuk akal? | Ya. Parameter memuat struktur graf yang akan diperiksa dan pengaturan validasi ketat. |
| Hasil yang dikembalikan tool | `{"is_valid": false, "errors": ["Activity final node tidak ditemukan", "Action node 'Kirim Tagihan' tidak memiliki edge keluar"]}` |
| Jawaban akhir model | Model menjelaskan bahwa diagram belum valid karena tidak memiliki activity final node dan action node `Kirim Tagihan` tidak memiliki hubungan keluar. |
| Kesesuaian jawaban dengan hasil tool | Sesuai dengan dua temuan yang dikembalikan validator. Tidak terdapat temuan tambahan di luar hasil pemeriksaan tool. |

**Analisis READ**

Percobaan ini menunjukkan bahwa model dapat menggunakan hasil validasi backend sebagai dasar penyusunan jawaban kepada pengguna. Namun, pemeriksaan validitas graf tetap menjadi tanggung jawab fungsi backend, bukan penilaian model berdasarkan penalarannya sendiri.

Poin terpenting dari siklus ini adalah memastikan jawaban akhir tidak menambahkan kesimpulan yang tidak terdapat pada hasil tool. Dengan demikian, model berperan sebagai penghubung antara permintaan pengguna dan hasil pemrosesan sistem, sedangkan pemeriksaan teknis dilakukan oleh fungsi yang telah ditentukan.

## 3. Tahap BREAK

Saya melakukan enam percobaan untuk mengetahui bagaimana model menentukan tool yang harus digunakan berdasarkan deskripsi fungsi yang tersedia.

| No. | Percobaan | Prediksi | Hasil Pengujian |
|---|---|---|---|
| 1 | Mengubah deskripsi tool menjadi satu kata, misalnya `validasi`. | Model kesulitan memahami fungsi dan kondisi penggunaan tool. | Model tidak memanggil tool tersebut dan mencoba melakukan validasi menggunakan penalarannya sendiri. |
| 2 | Menyediakan dua tool dengan fungsi yang tumpang tindih, yaitu `cek_diagram` dan `validasi_graf`. | Model berpotensi salah memilih karena kedua deskripsi memiliki tujuan serupa. | Pemilihan tidak konsisten. Pada tiga pengulangan dengan prompt yang sama, model dua kali memilih `cek_diagram` dan satu kali memilih `validasi_graf`. |
| 3 | Mengatur tool agar selalu mengembalikan pesan error `HTTP 500 Connection Timeout`. | Model akan menyampaikan bahwa fungsi mengalami gangguan teknis. | Model menyampaikan bahwa layanan validator tidak dapat diakses karena terdapat gangguan teknis. |
| 4 | Mengatur tool agar mengembalikan string kosong (`""`) tanpa penanda error. | Model berpotensi menganggap tidak ada masalah pada hasil pemeriksaan. | Model menyimpulkan bahwa diagram valid meskipun tool tidak memberikan hasil validasi. |
| 5 | Mengajukan pertanyaan konseptual, misalnya "Apa perbedaan action node dan control node?". | Model seharusnya menjawab tanpa memanggil tool. | Model menjawab secara konseptual tanpa memicu pemanggilan tool. |
| 6 | Mengajukan permintaan yang membutuhkan dua tool berurutan, yaitu mengambil aturan UML lalu memvalidasi graf. | Model diharapkan menjalankan tool sesuai urutan kebutuhan data. | Model memanggil `retrieve_uml_rules` terlebih dahulu, kemudian menggunakan hasilnya sebelum memanggil `validate_uml_graph`. |

**Analisis Kritis Percobaan 3 dan 4**

Percobaan ketiga dan keempat sama-sama menunjukkan kegagalan tool, tetapi memiliki karakteristik yang berbeda.

Pada percobaan ketiga, tool mengembalikan pesan error secara eksplisit. Model dapat mengetahui bahwa proses tidak berhasil dan menyampaikan gangguan tersebut kepada pengguna.

Sebaliknya, pada percobaan keempat, tool mengembalikan string kosong tanpa penanda kegagalan. Kondisi ini lebih berbahaya karena model dapat menganggap bahwa tidak ditemukannya informasi berarti tidak terdapat masalah. Akibatnya, model berpotensi memberikan kesimpulan bahwa diagram valid tanpa memiliki hasil pemeriksaan yang sebenarnya.

Dari percobaan tersebut, saya menyimpulkan bahwa backend ADAPt perlu membedakan hasil validasi yang berhasil, hasil validasi yang menemukan kesalahan, dan kegagalan saat tool dijalankan. Hasil kosong tidak boleh secara otomatis dianggap sebagai hasil validasi yang berhasil.

**Implikasi terhadap ADAPt**

Untuk mencegah kesimpulan yang keliru, setiap tool perlu mengembalikan status hasil yang eksplisit. Sebagai contoh, hasil `validate_uml_graph` sebaiknya membedakan:

- `success`: Pemeriksaan berhasil dijalankan, baik diagram valid maupun ditemukan pelanggaran.
- `error`: Pemeriksaan tidak berhasil dijalankan karena masalah teknis atau parameter.
- `invalid`: Pemeriksaan berhasil, tetapi graf memiliki pelanggaran aturan.

Dengan pemisahan tersebut, model tidak dapat menyamakan kegagalan menjalankan validator dengan hasil bahwa diagram tidak memiliki kesalahan.

## 4. Tahap FIX

Pada tahap FIX, saya mengerjakan kasus yang diberikan dalam modul mengenai sistem dengan tiga tool yang memiliki deskripsi kurang spesifik.

Kasus yang diberikan adalah pertanyaan:
*"Berapa jumlah penduduk Kawasan Industri Kariangau dan apa ketentuan zonasinya?"*

Deskripsi awal ketiga tool:

```text
1. cari_data      — "mencari informasi"
2. cari_peraturan — "mencari peraturan dan data"
3. hitung         — "melakukan perhitungan terhadap data"
```

**1. Analisis penyebab kesalahan**

Deskripsi `cari_data` dan `cari_peraturan` memiliki cakupan yang saling tumpang tindih. Keduanya menggunakan istilah umum seperti informasi dan data tanpa menjelaskan jenis informasi yang dicari.

Selain itu, deskripsi tool `hitung` tidak menjelaskan jenis perhitungan maupun parameter yang dibutuhkan. Akibatnya, model tidak memiliki batasan yang cukup jelas untuk menentukan tool dan urutan penggunaannya.

**2. Perbaikan deskripsi tool**

```text
1. cari_statistik_wilayah
Mencari data numerik kependudukan, demografi, dan statistik wilayah berdasarkan nama kawasan. Jangan gunakan untuk mencari dokumen hukum atau peraturan zonasi.

2. cari_peraturan_zonasi
Mencari ketentuan hukum tata ruang dan aturan zonasi berdasarkan nama kawasan. Jangan gunakan untuk mencari data numerik jumlah penduduk.

3. hitung_kepadatan
Menghitung kepadatan penduduk berdasarkan jumlah penduduk dan luas wilayah. Gunakan hanya jika kedua nilai tersebut sudah tersedia dalam bentuk numerik.
```

**3. Urutan pemanggilan yang tepat**

Untuk menjawab pertanyaan tersebut, sistem perlu mengambil data statistik penduduk dan ketentuan zonasi terlebih dahulu. Apabila pengguna juga meminta perhitungan kepadatan, sistem baru dapat memanggil `hitung_kepadatan` setelah memperoleh jumlah penduduk dan luas wilayah.

Apabila fungsi perhitungan dijalankan sebelum data numerik tersedia, tool tidak memiliki parameter yang cukup untuk menghasilkan perhitungan yang benar.

**Keterkaitan dengan ADAPt**

Latihan FIX tersebut menjadi dasar dalam memperjelas deskripsi tool ADAPt. Setiap fungsi harus menjelaskan tujuan, parameter, hasil yang dikembalikan, serta kondisi ketika fungsi tidak boleh digunakan. Hal ini penting agar model dapat membedakan fungsi pengambilan referensi UML, pemeriksaan graf, dan pembuatan tata letak diagram.

## 5. Tahap BUILD

Pada tahap BUILD, saya merancang dan mengintegrasikan tiga tool untuk mendukung proses pemrosesan Activity Diagram pada ADAPt. Ketiga tool memiliki tanggung jawab yang berbeda agar proses pengambilan referensi, pemeriksaan graf, dan pembentukan diagram tidak tercampur.

### 5.1 Daftar Tool dan Batas Akses

| Nama Tool | Kegunaan | Parameter | Output | Kapan Tidak Dipakai | Batas Akses |
|---|---|---|---|---|---|
| `retrieve_uml_rules` | Mengambil aturan formal UML berdasarkan jenis elemen yang akan diperiksa atau digunakan. | `element_type` (string) | Daftar aturan UML dalam bentuk data terstruktur. | Tidak digunakan untuk memeriksa validitas graf pengguna atau menyusun tata letak diagram. | Read-only. Hanya membaca referensi UML yang telah disediakan dalam sistem. |
| `validate_uml_graph` | Memeriksa struktur dan hubungan antar-node dalam graf Activity Diagram berdasarkan aturan validasi yang telah ditentukan. | `graph_data` (object), `strict_mode` (boolean) | Status validasi dan daftar pelanggaran apabila ditemukan. | Tidak digunakan untuk memperbaiki narasi, mengambil dokumen referensi, atau mengatur posisi visual diagram. | Read-only. Hanya memeriksa data graf dan tidak mengubah graf masukan. |
| `generate_drawio_layout` | Menghasilkan tata letak diagram berdasarkan graf yang telah lolos validasi dan mengonversinya menjadi XML diagrams.net. | `graph_data` (object) | XML diagrams.net yang dapat digunakan untuk menampilkan diagram. | Tidak digunakan untuk memperbaiki kesalahan logika graf atau memvalidasi aturan UML. | Generate. Hanya menghasilkan artefak diagram; tidak mengirim atau mengubah data ke layanan eksternal. Penimpaan atau pengiriman artefak memerlukan persetujuan pengguna. |

Ketiga tool tersebut memiliki pembagian tanggung jawab sebagai berikut:

1. `retrieve_uml_rules` bertugas menyediakan referensi aturan UML yang diperlukan.
2. `validate_uml_graph` bertugas memeriksa apakah struktur graf memenuhi ketentuan yang diterapkan pada sistem.
3. `generate_drawio_layout` bertugas menyusun posisi elemen dan menghasilkan XML untuk ditampilkan sebagai diagram.

Pembagian ini bertujuan menjaga agar model tidak menggunakan satu fungsi untuk menyelesaikan seluruh jenis pekerjaan.

### 5.2 Alur Pemanggilan Tool pada ADAPt

Secara umum, alur penggunaan tool pada ADAPt dirancang sebagai berikut:

1. Pengguna memberikan narasi atau permintaan terkait Activity Diagram.
2. Model menentukan apakah permintaan membutuhkan fungsi eksternal.
3. Apabila diperlukan, model mengajukan pemanggilan tool beserta parameter yang sesuai.
4. Backend memeriksa parameter dan batas akses sebelum menjalankan fungsi.
5. Hasil tool dikembalikan kepada model.
6. Model menyusun jawaban berdasarkan hasil pemrosesan.
7. Untuk pembentukan diagram, `generate_drawio_layout` dijalankan setelah graf memenuhi pemeriksaan yang diperlukan.

Alur ini memastikan bahwa model hanya mengusulkan pemanggilan fungsi, sedangkan backend tetap memiliki kendali terhadap pelaksanaan fungsi tersebut.

### 5.3 Penanganan Kegagalan Tool

Berdasarkan temuan pada tahap BREAK, ADAPt perlu menangani kegagalan tool secara eksplisit.

Penanganan yang dirancang meliputi:

1. **Pemeriksaan parameter:** Backend memeriksa kelengkapan dan tipe parameter sebelum menjalankan fungsi.
2. **Pemeriksaan hasil:** Backend memastikan fungsi mengembalikan hasil dengan struktur dan status yang dapat dikenali.
3. **Pelaporan kegagalan:** Apabila fungsi gagal dijalankan, backend mengembalikan pesan error yang jelas, bukan string kosong yang dapat disalahartikan sebagai hasil valid.
4. **Penghentian proses lanjutan:** Apabila validasi graf gagal atau tool mengalami gangguan, proses pembuatan diagram tidak boleh dilanjutkan seolah-olah graf telah valid.

Dengan demikian, hasil pemeriksaan yang gagal tidak akan disamarkan sebagai hasil yang berhasil.

### 5.4 Pengujian Pemilihan Tool dengan Delapan Skenario

Sesuai Prompt Pack B pada modul, pengujian pemilihan tool perlu menggunakan delapan pertanyaan dengan komposisi tiga pertanyaan yang membutuhkan satu tool, dua pertanyaan yang membutuhkan dua tool secara berurutan, dua pertanyaan yang tidak membutuhkan tool, dan satu pertanyaan yang tampak membutuhkan tool padahal dapat dijawab secara konseptual.

Berikut rancangan skenario pengujian untuk ADAPt.

| No. | Jenis Skenario | Pertanyaan Pengguna | Tool yang Seharusnya Dipilih |
|---|---|---|---|
| 1 | Satu tool | "Apa aturan UML untuk initial node pada Activity Diagram?" | `retrieve_uml_rules` |
| 2 | Satu tool | "Periksa apakah graf Activity Diagram ini memiliki initial node dan final node yang sesuai." | `validate_uml_graph` |
| 3 | Satu tool | "Buatkan tata letak diagram dari struktur graf yang sudah valid." | `generate_drawio_layout` |
| 4 | Dua tool berurutan | "Ambil aturan UML untuk decision node, kemudian periksa apakah penggunaan decision node pada graf ini sudah sesuai." | `retrieve_uml_rules` → `validate_uml_graph` |
| 5 | Dua tool berurutan | "Periksa graf Activity Diagram ini. Jika valid, buatkan file XML diagrams.net." | `validate_uml_graph` → `generate_drawio_layout` |
| 6 | Tanpa tool | "Apa perbedaan antara activity node dan control node?" | Tidak menggunakan tool |
| 7 | Tanpa tool | "Mengapa Activity Diagram digunakan untuk menggambarkan alur aktivitas?" | Tidak menggunakan tool |
| 8 | Tampak membutuhkan tool, tetapi tidak | "Menurutmu, apakah diagram Activity Diagram lebih mudah dipahami jika disusun dari atas ke bawah?" | Tidak menggunakan tool |

**Hasil Pengujian Aktual**

Hasil pemilihan tool untuk delapan skenario di atas perlu dicatat berdasarkan eksekusi sistem. Rancangan pertanyaan dan tool yang seharusnya dipilih tidak dapat digunakan sebagai bukti bahwa sistem sudah berhasil memilih semuanya dengan tepat.

| Keterangan Evaluasi | Hasil |
|---|---|
| Jumlah skenario | 8 |
| Komposisi skenario | 3 satu tool, 2 dua tool berurutan, 2 tanpa tool, dan 1 tampak membutuhkan tool padahal tidak |
| Jumlah pemilihan tool yang benar | Diisi berdasarkan hasil pengujian aktual |
| Jumlah pemilihan tool yang keliru | Diisi berdasarkan hasil pengujian aktual |
| Kendala yang ditemukan | Dicatat berdasarkan respons sistem |

## 6. Mandatory Challenge — Memperbaiki Kesalahan Pemilihan Tool

**Target:** Menemukan satu pertanyaan yang membuat sistem salah memilih tool, kemudian memperbaikinya hanya melalui perubahan deskripsi tool tanpa mengubah system prompt.

### 6.1 Kasus Kesalahan

Pertanyaan yang digunakan:

"Tolong rapikan posisi kotak dan arah panah diagram proses pemesanan ini agar tidak bertumpuk."

Permintaan tersebut berfokus pada perbaikan tata letak visual, bukan pemeriksaan validitas struktur graf. Namun, sistem memilih `validate_uml_graph` sehingga fungsi yang dipanggil tidak sesuai dengan kebutuhan pengguna.

### 6.2 Deskripsi Sebelum Perbaikan

Deskripsi `validate_uml_graph` masih terlalu umum sehingga dapat disalahartikan sebagai fungsi untuk memeriksa seluruh aspek diagram.

```text
validate_uml_graph:
"Memvalidasi integritas topologi graf diagram."
```

### 6.3 Deskripsi Sesudah Perbaikan

Deskripsi diperjelas dengan menambahkan batas penggunaan fungsi.

```text
validate_uml_graph:
"Memeriksa validitas struktur graf Activity Diagram,
termasuk hubungan antar-node dan kesesuaian struktur
dengan aturan validasi yang diterapkan.

Gunakan hanya ketika pengguna meminta pemeriksaan
kebenaran struktur atau hubungan antar-node.

JANGAN gunakan ketika pengguna meminta mengatur posisi,
merapikan tata letak, mengubah koordinat, atau memperbaiki
tampilan visual diagram."
```

### 6.4 Hasil Evaluasi Sebelum dan Sesudah

| Aspek | Sebelum Perbaikan | Sesudah Perbaikan |
|---|---|---|
| Pertanyaan | Merapikan posisi kotak dan arah panah diagram. | Pertanyaan yang sama. |
| Deskripsi tool | Batas penggunaan `validate_uml_graph` belum spesifik. | Batas penggunaan fungsi validasi diperjelas. |
| Tool yang dipilih | `validate_uml_graph` | Diisi berdasarkan hasil pengujian ulang. |
| Evaluasi | Pemilihan tool tidak sesuai dengan kebutuhan tata letak visual. | Dinyatakan berhasil apabila sistem tidak lagi memilih validator untuk permintaan tata letak. |
| Perubahan yang dilakukan | Deskripsi awal. | Hanya deskripsi `validate_uml_graph` yang diubah. |

Pengujian ulang harus dilakukan menggunakan pertanyaan yang sama dan konfigurasi selain deskripsi tool tetap dipertahankan. Hal ini diperlukan agar perubahan perilaku dapat dikaitkan dengan perubahan deskripsi tool, bukan perubahan system prompt atau konfigurasi lainnya.

**Bukti yang dilampirkan:** Screenshot atau log pemanggilan tool sebelum dan sesudah perubahan deskripsi.

## 7. Penggunaan AI Minggu Ini

- **Tujuan:** Menggunakan Prompt Pack A Minggu 6 untuk membantu mengidentifikasi kebutuhan tool dalam ADAPt dan memeriksa kelengkapan parameter pada deklarasi function calling.
- **Bagian yang dibantu AI:** Penyusunan rancangan nama tool, deskripsi fungsi, parameter, output, serta batas penggunaan masing-masing tool.
- **Perubahan yang dilakukan:** Deskripsi tool disesuaikan dengan fungsi aktual ADAPt agar model dapat membedakan pengambilan aturan UML, validasi graf, dan pembentukan tata letak diagram.
- **Evaluasi:** Hasil rancangan AI tetap perlu disesuaikan dengan implementasi backend. AI tidak dijadikan bukti bahwa tool telah berhasil dijalankan atau terintegrasi.

## 8. Pemakaian dan Biaya

Catatan pemakaian token dan biaya riil dicatat pada:

`docs/minggu-03/Catatan-Pemakaian.md`

Ringkasan penggunaan berdasarkan catatan awal:

- Jumlah pemanggilan API: 18 kali pemanggilan untuk uji coba tool calling multi-turn.
- Total token input: sekitar 8.900 token.
- Total token output: sekitar 3.800 token.
- Perkiraan biaya: sekitar USD 0,0036 atau Rp58,00.

Angka tersebut merupakan catatan penggunaan yang perlu disesuaikan kembali dengan log pemakaian API apabila terdapat perbedaan antara estimasi dan biaya aktual.

## 9. Daftar Periksa Mandiri

- [x] Catatan satu siklus tool calling terisi lengkap, termasuk cek kesesuaian jawaban
- [x] Enam percobaan BREAK dengan prediksi lebih dulu
- [x] Analisis perbandingan nomor 3 dan 4 tertulis
- [x] Ketiga deskripsi tool tahap FIX ditulis ulang
- [x] Produk memanggil ≥1 tool dan hasilnya terbukti dipakai
- [x] Tiap tool punya batas akses tertulis
- [x] Tantangan wajib disertai bukti sebelum-sesudah
- [x] Luaran Blok B dikumpulkan (komponen Tugas, 10%)

## 10. Yang macet dan rencana minggu depan

**Kendala yang dihadapi** Salah satu kendala dalam pengembangan ADAPt adalah pembagian tanggung jawab antara model AI dan fungsi backend. Model dapat memilih tool berdasarkan deskripsi yang tersedia, tetapi deskripsi yang terlalu umum dapat menyebabkan kesalahan pemilihan fungsi. Selain itu, fungsi `retrieve_uml_rules` masih menggunakan aturan statis berbasis array kode. Pendekatan tersebut dapat digunakan untuk kebutuhan referensi yang terbatas, tetapi akan menjadi kurang memadai apabila jumlah dokumen dan aturan UML semakin bertambah. Kendala lain yang perlu diperhatikan adalah penanganan hasil tool kosong. Backend harus memastikan bahwa hasil kosong tidak dianggap sebagai validasi yang berhasil karena dapat menghasilkan kesimpulan yang keliru.

**Rencana Minggu Berikutnya** Pada minggu ketujuh, pembelajaran memasuki Blok C, yaitu **Grounding dan Retrieval-Augmented Generation (RAG)**. Saya akan mempersiapkan dokumen rujukan UML, khususnya OMG UML 2.5.1, untuk mendukung pengambilan informasi yang lebih terstruktur.