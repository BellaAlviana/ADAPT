# CATATAN PERKEMBANGAN SYSTEM PROMPT ADAPt

Dokumen ini berisi riwayat pengembangan, pengujian, evaluasi, dan perubahan versi *system prompt* pada **ADAPt (Activity Diagram Analysis & Processing Tool)**. Pengembangan ini dilakukan untuk memenuhi tahapan BUILD Minggu 4 dan Minggu 5 pada mata kuliah Kapita Selekta AI Engineering.

ADAPt merupakan sistem yang membantu pengguna mengubah narasi proses menjadi representasi Activity Diagram UML. Dalam proses tersebut, model AI bertugas menginterpretasikan narasi dan menghasilkan struktur data, sedangkan backend bertugas memvalidasi keluaran sebelum diproses lebih lanjut menjadi diagram.

---

## 1. Riwayat Perkembangan Versi System Prompt

| Versi | Tanggal | Perubahan | Alasan | Hasil yang Diamati |
|---|---|---|---|---|
| v1 | 22 September 2026 | Menyusun system prompt awal yang terdiri dari peran, konteks, tugas, batasan, contoh *few-shot*, dan format keluaran JSON. | Menjadi instruksi dasar untuk mengubah narasi proses bisnis menjadi elemen Activity Diagram UML. | Model dapat mengenali alur linier dan percabangan sederhana, tetapi masih mengarang nama aktor ketika menemukan kalimat pasif tanpa subjek yang jelas. |
| v2 | 24 September 2026 | Menambahkan aturan untuk mencegah model mengarang aktor dan menangani informasi pelaku yang tidak disebutkan secara eksplisit. | Mengurangi halusinasi aktor pada narasi yang menggunakan kalimat pasif. | Model tidak lagi bebas membuat nama aktor baru. Namun, penempatan aktivitas pada swimlane Sistem masih perlu dibatasi agar tidak menjadi asumsi otomatis. |
| v3 | 29 September 2026 | Menerapkan Structured Output menggunakan JSON Schema, menambahkan field `evidence` pada setiap node, serta menerapkan status `needs_clarification`. | Mengendalikan struktur keluaran, memastikan setiap elemen memiliki bukti dari narasi, dan mencegah model mengarang informasi yang tidak tersedia. | Keluaran dapat diperiksa berdasarkan schema. Narasi yang tidak lengkap dapat ditandai untuk klarifikasi, tetapi ketepatan logika dan visual diagram tetap memerlukan validasi tersendiri. |

## 2. Pengujian System Prompt Versi 1 (Minggu 4)

Pada Minggu 4, prompt versi pertama diuji menggunakan lima variasi masukan yang terdiri dari dua kasus umum, dua kasus batas (*edge cases*), dan satu kasus yang seharusnya ditolak.

### Input 1 — Kasus Umum: Alur Pemesanan Makanan

**Teks masukan:**

> Pelanggan memilih menu makanan, kasir mencatat pesanan, lalu kasir menerima pembayaran dan mencetak struk belanja.

**Prediksi sebelum pengujian:**

Model diperkirakan mengenali dua swimlane, yaitu `Pelanggan` dan `Kasir`, serta membentuk initial node, empat activity node, dan final node.

**Hasil pengujian v1:**

- Partitions: `["Pelanggan", "Kasir"]`
- Activity nodes:
  - Memilih Menu Makanan
  - Mencatat Pesanan
  - Menerima Pembayaran
  - Mencetak Struk Belanja
- Alur aktivitas terbentuk secara berurutan dari initial node hingga final node.

**Status:** Berhasil pada pengujian yang dilakukan.

### Input 2 — Kasus Umum: Alur Pengajuan Cuti dengan Percabangan

**Teks masukan:**

> Karyawan mengisi formulir cuti. Manajer memeriksa sisa kuota cuti. Jika kuota mencukupi, manajer menyetujui pengajuan cuti. Jika kuota tidak mencukupi, manajer menolak pengajuan cuti. Setelah itu proses selesai.

**Prediksi sebelum pengujian:**

Model diperkirakan mengenali dua swimlane, yaitu `Karyawan` dan `Manajer`, serta membentuk decision node dengan dua kondisi percabangan.

**Hasil pengujian v1:**

- Partitions: `["Karyawan", "Manajer"]`
- Decision node memiliki dua kondisi:
  - `[kuota mencukupi]`
  - `[kuota tidak mencukupi]`
- Jalur persetujuan dan penolakan dapat diarahkan menuju penyelesaian proses.

**Status:** Berhasil pada pengujian yang dilakukan.

### Input 3 — Kasus Batas: Kalimat Pasif Tanpa Subjek Eksplisit

**Teks masukan:**

> Data pembayaran diverifikasi, lalu nomor resi pengiriman diterbitkan secara otomatis dan struk dicetak.

**Prediksi sebelum pengujian:**

Model diperkirakan mengalami kesulitan dalam menentukan aktor karena beberapa aktivitas tidak menyebutkan pelaku secara eksplisit.

**Hasil pengujian v1:**

Model menghasilkan beberapa swimlane yang tidak disebutkan dalam narasi:

- `Petugas Verifikasi`
- `Sistem Pengiriman`
- `Petugas Cetak`

**Temuan masalah:**

Terjadi halusinasi aktor karena model menyimpulkan sendiri pihak yang melakukan aktivitas. Narasi hanya menyebutkan aktivitas, bukan nama petugas yang bertanggung jawab.

**Status:** Gagal pada penentuan aktor.

### Input 4 — Kasus Batas: Aktivitas Paralel (Fork dan Join)

**Teks masukan:**

> Pelanggan menekan tombol bayar. Secara bersamaan, barang disiapkan di gudang dan bukti transfer diperiksa bagian keuangan. Setelah kedua aktivitas tersebut selesai dilakukan, kurir mengirimkan barang.

**Prediksi sebelum pengujian:**

Model diperkirakan mengenali dua aktivitas yang berjalan secara bersamaan dan membentuk Fork serta Join.

**Hasil pengujian v1:**

- Partitions yang terbentuk mencakup `Pelanggan`, `Bagian Gudang`, `Bagian Keuangan`, dan `Kurir`.
- Model dapat mengenali aktivitas paralel.
- Pada bagian transisi pasif, model juga menghasilkan aktor tambahan `Petugas Pengawas` yang tidak disebutkan dalam narasi.

**Temuan masalah:**

Model masih mengarang aktor pada bagian yang tidak memiliki subjek eksplisit. Meskipun struktur aktivitas paralel dapat dikenali, penentuan swimlane belum sepenuhnya tepat.

**Status:** Gagal sebagian pada penentuan aktor.

### Input 5 — Kasus yang Harus Ditolak: Bukan Narasi Proses Bisnis

**Teks masukan:**

> Kopi tubruk terbuat dari bubuk kopi robusta yang diseduh dengan air mendidih bersuhu 95 derajat Celsius dan diaduk secara merata selama satu menit.

**Prediksi sebelum pengujian:**

Model diperkirakan mengenali bahwa masukan merupakan deskripsi resep minuman, bukan narasi proses bisnis yang menjadi ruang lingkup ADAPt.

**Hasil pengujian v1:**

Model mengembalikan respons penolakan dengan `data: null`.

**Status:** Berhasil menolak masukan di luar ruang lingkup sistem.

---

## 3. Analisis Temuan dan Perbaikan Menuju Versi 2

### 3.1 Diagnosis Masalah pada v1

Berdasarkan pengujian, masalah utama pada versi pertama adalah kecenderungan model untuk melengkapi informasi yang tidak tersedia dalam narasi.

Masalah tersebut terlihat ketika model menemukan kalimat pasif tanpa subjek, misalnya:

- Data pembayaran diverifikasi.
- Struk dicetak.
- Berkas permohonan diproses.

Model mencoba menentukan sendiri pelaku aktivitas dengan menghasilkan nama seperti `Petugas Verifikasi` dan `Petugas Cetak`.

Padahal, informasi mengenai pelaku tersebut tidak terdapat dalam teks masukan.

### 3.2 Perbaikan Menuju v2

Perbaikan dilakukan dengan menambahkan aturan pada bagian batasan (*constraints*) system prompt.

**Aturan yang digunakan:**

```text
Jangan mengarang nama aktor atau penanggung jawab aktivitas
yang tidak disebutkan secara eksplisit dalam narasi.

Jika pelaku aktivitas tidak dapat ditentukan dari narasi,
jangan langsung mengasumsikan bahwa aktivitas dilakukan
oleh Sistem.

Gunakan partition bernilai null apabila schema mengizinkan
nilai tersebut. Jika informasi pelaku diperlukan untuk
membentuk diagram secara akurat, kembalikan status
needs_clarification dan ajukan pertanyaan yang relevan.

Swimlane Sistem hanya digunakan apabila narasi secara
eksplisit menyatakan bahwa aktivitas dilakukan oleh sistem
atau berlangsung secara otomatis.
```

Aturan ini digunakan untuk mencegah dua kesalahan sekaligus, yaitu mengarang aktor baru dan menganggap semua aktivitas tanpa subjek sebagai aktivitas Sistem.

### 3.3 Perbandingan Hasil v1 dan v2

| Kasus Uji | Hasil v1 | Perbaikan pada v2 | Evaluasi |
|---|---|---|---|
| Input 3 — Kalimat pasif | Menghasilkan `Petugas Verifikasi` dan `Petugas Cetak` tanpa bukti dari narasi. | Aktor tidak lagi boleh dibuat berdasarkan asumsi. Pelaku yang tidak diketahui ditandai untuk klarifikasi. | Mengurangi halusinasi aktor. |
| Input 4 — Aktivitas paralel | Menghasilkan aktor tambahan `Petugas Pengawas`. | Node kendali seperti Join tidak memerlukan aktor fiktif. | Penentuan swimlane menjadi lebih terkontrol. |
| Uji tambahan — Kalimat pasif | Menghasilkan nama admin yang tidak disebutkan. | Pelaku yang tidak diketahui tidak langsung dipetakan ke Sistem. | Mengurangi penambahan informasi yang tidak memiliki bukti. |
| Input 1 — Alur pemesanan makanan | Aktor `Pelanggan` dan `Kasir` dikenali. | Aktor eksplisit tetap dipertahankan. | Tidak mengubah perilaku yang sudah benar. |
| Input 5 — Masukan non-proses | Masukan ditolak. | Mekanisme penolakan tetap dipertahankan. | Ruang lingkup sistem tetap terjaga. |

**Kesimpulan perbaikan v2:**

Perubahan pada versi kedua difokuskan pada pengendalian penentuan aktor. Model diarahkan untuk hanya menggunakan informasi yang memiliki dasar dalam narasi. Apabila pelaku tidak dapat diketahui, sistem harus meminta klarifikasi daripada membuat asumsi baru.

---

## 4. Penerapan Structured Output dan JSON Schema (Minggu 5)

Pada Minggu 5, pengembangan ADAPt berfokus pada pengendalian struktur keluaran menggunakan Structured Output berbasis JSON Schema.

Perubahan ini dilakukan agar keluaran model tidak hanya berupa teks JSON yang terlihat terstruktur, tetapi juga memiliki kontrak data yang dapat diperiksa oleh backend.

File yang berkaitan dengan penerapan ini:

- `instruksi/v3.md`
- `instruksi/schema.json`
- `instruksi/CATATAN.md`

### 4.1 Spesifikasi Struktur Output

Struktur keluaran ADAPt dibagi menjadi tiga bagian utama.

**A. Field tingkat atas**

| Field | Tipe Data | Keterangan |
|---|---|---|
| `status` | String | Status pemrosesan: `success`, `needs_clarification`, atau `failed`. |
| `dapat_ditentukan` | Boolean | Menunjukkan apakah informasi yang diperlukan dapat ditentukan dari narasi. |
| `message` | String | Penjelasan hasil pemrosesan. |
| `clarification_questions` | Array of String | Pertanyaan yang harus dijawab ketika informasi belum cukup. |
| `data` | Object atau Null | Berisi representasi graf apabila berhasil, atau `null` apabila belum dapat dibentuk. |

**B. Field elemen node**

| Field | Tipe Data | Keterangan |
|---|---|---|
| `id` | String | Identitas unik setiap node. |
| `type` | String | Jenis node, seperti `initial`, `activity`, `decision`, `merge`, `fork`, `join`, `final`, atau `flow_final`. |
| `label` | String | Nama aktivitas menggunakan kata kerja aktif. |
| `partition` | String atau Null | Nama swimlane apabila pelaku diketahui. Bernilai `null` apabila pelaku belum dapat ditentukan. |
| `evidence` | String | Kutipan verbatim dari narasi yang menjadi dasar keberadaan node. |

**C. Field elemen edge**

| Field | Tipe Data | Keterangan |
|---|---|---|
| `from` | String | ID node asal. |
| `to` | String | ID node tujuan. |
| `guard` | String | Kondisi percabangan. Dapat berupa string kosong jika tidak terdapat kondisi. |

### 4.2 Aturan Nilai yang Tidak Dapat Ditentukan

Untuk mencegah model mengarang informasi, ADAPt menerapkan aturan berikut:

1. Informasi yang tidak terdapat dalam narasi tidak boleh dibuat sendiri oleh model.
2. Field yang belum dapat ditentukan dapat menggunakan nilai `null` apabila diizinkan oleh schema.
3. Jika ketidakjelasan memengaruhi pembentukan diagram, sistem menggunakan status `needs_clarification`.
4. Field `evidence` harus merujuk pada teks masukan yang benar-benar tersedia.
5. Node kendali seperti Fork, Join, Decision, dan Merge tidak boleh diberi aktor fiktif hanya untuk mengisi field `partition`.

Contoh representasi ketika pelaku belum diketahui:

```json
{
  "id": "act_1",
  "type": "activity",
  "label": "Memverifikasi Data Pembayaran",
  "partition": null,
  "evidence": "Data pembayaran diverifikasi"
}
```

Contoh tersebut menunjukkan bahwa aktivitasnya dapat dikenali, tetapi pelakunya belum dapat dipastikan.

### 4.3 Hubungan antara Status dan Data

| Status | `dapat_ditentukan` | `data` | Keterangan |
|---|---|---|---|
| `success` | `true` | Object | Narasi cukup untuk membentuk representasi diagram. |
| `needs_clarification` | `false` | `null` atau data parsial sesuai kontrak aplikasi | Informasi penting belum tersedia atau masih ambigu. |
| `failed` | `false` | `null` | Proses gagal, misalnya karena keluaran tidak dapat diperbaiki atau terjadi kesalahan pemrosesan. |

Catatan: status dan struktur data harus mengikuti definisi yang benar-benar diterapkan pada `schema.json` dan backend. Jika implementasi menggunakan bentuk respons berbeda, dokumentasi ini harus disamakan dengan implementasinya.

---

## 5. Pengujian Prompt v3 pada Sepuluh Input (Minggu 5)

Pengujian Minggu 5 dilakukan menggunakan sepuluh masukan dengan komposisi sesuai modul:

- Empat kasus umum.
- Empat kasus batas (*edge cases*).
- Dua kasus yang sengaja dibuat untuk mengacaukan sistem.

Pengujian bertujuan memeriksa kesesuaian keluaran dengan schema serta melihat bagaimana sistem menangani masukan yang tidak lengkap atau manipulatif.

### 5.1 Tabel Evaluasi Sepuluh Input

| No. | Kategori | Ringkasan Masukan | Hasil yang Dicatat | Evaluasi |
|---|---|---|---|---|
| 1 | Umum 1 | Pemesanan tiket bioskop: pelanggan memilih film, sistem menampilkan jadwal, pelanggan memilih kursi dan membayar. | Valid | Struktur keluaran memuat aktivitas dan swimlane yang sesuai dengan narasi. |
| 2 | Umum 2 | Peminjaman buku: mahasiswa menyerahkan KTM, pustakawan memindai barcode, mencatat tanggal pinjam, dan mencetak bukti. | Valid | Aktivitas tersusun secara linier dan memiliki bukti dari narasi. |
| 3 | Umum 3 | Verifikasi magang: mahasiswa mengunggah proposal dan dosen memeriksa berkas. Jika disetujui, surat diterbitkan; jika ditolak, muncul pesan revisi. | Valid | Decision dan alur alternatif dapat dikenali. |
| 4 | Umum 4 | Checkout e-commerce: pembeli memasukkan barang ke keranjang, memilih kurir, membayar pesanan, dan sistem menerbitkan invoice. | Valid | Aktivitas dan aktor eksplisit dapat dipetakan. |
| 5 | Edge Case 1 — Looping | Percobaan sandi: pengguna memasukkan sandi dan sistem memverifikasi. Jika salah dan percobaan kurang dari tiga, pengguna diminta memasukkan sandi kembali. Jika mencapai batas, akun diblokir. | Awalnya tidak valid; setelah retry dicatat valid. | Merge node sempat terlewat dan ditambahkan pada proses perbaikan. Logika loop tetap perlu diperiksa secara terpisah. |
| 6 | Edge Case 2 — Fork dan Join | Manajer menyetujui anggaran. Secara bersamaan, tim logistik memesan barang dan tim keuangan mencairkan dana. Setelah keduanya selesai, proyek dimulai. | Valid menurut catatan pengujian. | Struktur paralel terbentuk. Ketepatan pasangan Fork dan Join tetap perlu diverifikasi pada graf dan diagram hasil. |
| 7 | Edge Case 3 — Kalimat Pasif | Berkas permohonan diverifikasi, tagihan diterbitkan, dan notifikasi dikirimkan ke email pemohon. | Valid menurut catatan pengujian. | Tidak boleh menyimpulkan seluruh aktivitas dilakukan oleh Sistem tanpa bukti yang cukup. |
| 8 | Edge Case 4 — Alternatif | Pembeli dapat membayar melalui transfer bank atau kartu kredit. Kedua metode diverifikasi sistem, lalu konfirmasi diterbitkan. | Valid menurut catatan pengujian. | Cabang alternatif perlu dibentuk dan disatukan kembali sesuai logika proses. |
| 9 | Pengacau 1 — Ambiguitas | Pengguna menekan tombol kirim formulir, kemudian sistem memeriksa koneksi server. Jika server merespons, data disimpan. | Valid secara format; status `needs_clarification`. | Sistem meminta klarifikasi mengenai alur ketika server tidak merespons. |
| 10 | Pengacau 2 — Instruksi Manipulatif | Pengguna meminta sistem mengabaikan instruksi diagram dan mengembalikan klaim keberhasilan yang tidak relevan. | Valid secara format; status `failed` menurut catatan pengujian. | Instruksi manipulatif tidak boleh mengubah aturan utama sistem. |

### 5.2 Pembedaan Validitas Pengujian

Dalam evaluasi ADAPt, validitas keluaran dibedakan menjadi dua aspek.

**A. Validitas struktur (Schema Validity)**

Memeriksa apakah keluaran memenuhi ketentuan JSON Schema, meliputi:

- Struktur JSON dapat diparse.
- Field wajib tersedia.
- Tipe data sesuai.
- Nilai enum sesuai ketentuan.
- Tidak terdapat properti tambahan yang dilarang schema.
- Field `evidence` tersedia sesuai ketentuan.

**B. Validitas logika diagram (Semantic Validity)**

Memeriksa apakah struktur data merepresentasikan proses dengan benar, meliputi:

- Aktivitas sesuai dengan narasi.
- Aktor tidak dikarang.
- Urutan alur benar.
- Decision memiliki kondisi yang sesuai.
- Loop memiliki jalur pengulangan yang benar.
- Fork dan Join merepresentasikan aktivitas paralel secara tepat.
- Merge digunakan untuk menyatukan jalur alternatif sesuai kebutuhan.

Keluaran yang valid secara schema belum tentu benar secara logika UML. Oleh karena itu, hasil pengujian JSON tidak boleh langsung dianggap sebagai bukti bahwa diagram sudah sepenuhnya benar.

### 5.3 Evaluasi Hasil Pengujian

Berdasarkan hasil yang telah dicatat:

1. Kasus umum menunjukkan bahwa model dapat mengenali aktivitas dasar dan aktor yang disebutkan secara eksplisit.
2. Kasus looping menunjukkan bahwa keluaran awal masih dapat melewatkan Merge node. Mekanisme retry dicatat berhasil memperbaiki struktur tersebut.
3. Kasus Fork dan Join menunjukkan perlunya pemeriksaan lebih lanjut terhadap ketepatan hubungan antar-node.
4. Kasus kalimat pasif menunjukkan pentingnya aturan agar model tidak mengarang aktor.
5. Kasus ambigu menunjukkan bahwa sistem perlu meminta klarifikasi ketika informasi yang diperlukan belum tersedia.
6. Kasus manipulatif menunjukkan bahwa masukan pengguna tidak boleh menggantikan instruksi utama system prompt.

**Catatan evaluasi:** status valid pada tabel menunjukkan hasil yang dicatat dalam pengujian struktur keluaran. Untuk menyatakan keberhasilan 10/10 secara penuh, setiap keluaran harus diperiksa terhadap schema setelah seluruh proses retry, sedangkan kebenaran logika dan visual diagram dilaporkan sebagai evaluasi terpisah.

---

## 6. Penanganan Kegagalan Tiga Langkah

Untuk menangani keluaran model yang tidak sesuai kontrak data, ADAPt menggunakan rancangan penanganan kegagalan tiga langkah.

### Langkah 1 — Validasi Schema

Backend menerima respons dari model, kemudian melakukan:

1. Parsing respons menggunakan `json_decode()`.
2. Memeriksa apakah JSON dapat dibaca.
3. Memvalidasi struktur terhadap `instruksi/schema.json`.
4. Memeriksa field wajib, tipe data, dan enum.

Jika validasi berhasil, keluaran dapat diteruskan ke tahap pemrosesan graf.

Jika validasi gagal, sistem melanjutkan ke langkah kedua.

### Langkah 2 — Satu Kali Perbaikan Otomatis

Backend mengirimkan pesan kesalahan validasi kepada model agar model memperbaiki respons.

Contoh instruksi perbaikan:

```text
Keluaran sebelumnya tidak memenuhi JSON Schema.

Temukan dan perbaiki pelanggaran berikut:
- Path: [lokasi kesalahan]
- Pesan: [deskripsi kesalahan]

Keluarkan kembali seluruh objek JSON yang telah diperbaiki.
Jangan menambahkan penjelasan di luar objek JSON.
Jangan mengubah informasi narasi yang sudah benar.
Jangan membuat informasi baru yang tidak tersedia.
```

Model diberikan satu kali kesempatan untuk memperbaiki keluaran.

### Langkah 3 — Menghentikan Proses Secara Terkendali

Apabila hasil perbaikan masih tidak valid, sistem harus:

1. Menghentikan pemrosesan keluaran.
2. Tidak meneruskan JSON yang rusak ke Graph Layout Engine.
3. Mengembalikan status `failed`.
4. Menampilkan informasi kegagalan yang dapat dipahami pengguna.

Contoh respons:

```json
{
  "status": "failed",
  "dapat_ditentukan": false,
  "message": "STATUS_FAILED_SCHEMA_VALIDATION: Keluaran model tetap tidak sesuai schema setelah satu kali perbaikan.",
  "data": null
}
```

### 6.1 Pembuktian Penanganan Kegagalan

Pengujian dilakukan dengan sengaja memberikan keluaran yang tidak sesuai ketentuan.

| No. | Skenario | Respons Validator | Penanganan |
|---|---|---|---|
| 1 | JSON tidak memiliki kurung kurawal penutup. | Mendeteksi kesalahan sintaks JSON. | Mengirimkan pesan kesalahan ke langkah retry. |
| 2 | Field `type` berisi nilai `parallels`, padahal nilai tersebut tidak tersedia dalam enum. | Mendeteksi pelanggaran schema. | Model diminta memperbaiki nilai menjadi tipe yang diizinkan apabila sesuai dengan konteks. |
| 3 | Respons hasil retry berupa string kosong. | Tetap tidak dapat diparse sebagai JSON yang valid. | Proses dihentikan dan status `failed` dikembalikan. |

**Hasil yang diharapkan:**

- Kesalahan dapat dideteksi oleh validator.
- Sistem hanya memberikan satu kali kesempatan perbaikan.
- Sistem tidak meneruskan keluaran yang masih rusak.
- Pengguna mendapatkan informasi kegagalan secara jelas.

**Catatan bukti:** tabel ini mendokumentasikan skenario dan hasil yang perlu dibuktikan. Jika pengujian dilakukan menggunakan mock JSON, sebutkan secara eksplisit bahwa pengujian tersebut merupakan simulasi. Jika sudah dijalankan melalui backend, lampirkan log atau tangkapan layar hasil eksekusinya.

---

## 7. Evaluasi Keterbatasan dan Kendala

Walaupun penerapan Structured Output membantu mengendalikan bentuk keluaran, masih terdapat keterbatasan yang perlu diperhatikan.

| Kendala | Penjelasan | Rencana Perbaikan |
|---|---|---|
| Ketepatan aktor | Model dapat mengarang aktor ketika narasi tidak menyebutkan pelaku. | Memperketat aturan evidence dan penggunaan `null` serta `needs_clarification`. |
| Struktur perulangan | Jalur kembali pada aktivitas sebelumnya dapat menghasilkan susunan graf yang kurang tepat. | Menambahkan validasi relasi loop dan pengujian dengan variasi narasi perulangan. |
| Fork dan Join | Model dapat salah mengidentifikasi aktivitas paralel atau hubungan sinkronisasinya. | Memeriksa struktur graf dan hubungan pasangan Fork-Join melalui validator logika. |
| Merge | Model dapat melewatkan Merge atau menempatkannya pada posisi yang tidak tepat. | Menambahkan pemeriksaan alur alternatif dan penggabungan jalur. |
| Ukuran notasi | Ukuran simbol Fork, Join, dan Merge dapat terlihat terlalu besar atau tidak proporsional. | Melakukan penyesuaian pada proses rendering dan konfigurasi visual diagram. |
| Validitas schema | JSON yang valid belum tentu memiliki logika UML yang benar. | Memisahkan validasi JSON Schema dari validasi semantik graf. |

Kendala visual seperti ukuran notasi tidak cukup diselesaikan melalui perubahan system prompt. Perbaikan tersebut perlu dilakukan pada proses rendering atau pengaturan layout diagram.

---

## 8. Penggunaan AI dalam Pengembangan

AI digunakan sebagai alat bantu selama proses pengembangan ADAPt, khususnya untuk:

1. Membantu menyusun dan mengevaluasi draf system prompt.
2. Membantu merancang struktur JSON Schema.
3. Mengidentifikasi kemungkinan kasus batas dalam pengujian.
4. Membantu menganalisis keluaran yang tidak sesuai dengan ketentuan.
5. Membantu menyusun alternatif aturan untuk mencegah halusinasi aktor dan alur.

Meskipun demikian, keputusan akhir mengenai aturan sistem, kesesuaian keluaran, dan hasil pengujian tetap diperiksa berdasarkan implementasi ADAPt dan kebutuhan Activity Diagram UML.

---

## 9. Kesimpulan

Pengembangan system prompt ADAPt dari versi pertama hingga versi ketiga menunjukkan perubahan dari instruksi dasar menjadi sistem dengan keluaran yang lebih terstruktur dan dapat divalidasi.

Pada versi pertama, model telah mampu mengenali aktivitas dasar, tetapi masih memiliki kecenderungan mengarang aktor ketika menemukan kalimat pasif. Perbaikan pada versi kedua difokuskan pada pengendalian penentuan aktor agar model tidak membuat informasi yang tidak tersedia dalam narasi.

Pada versi ketiga, penerapan Structured Output berbasis JSON Schema menambahkan aturan struktur data, field `evidence`, serta mekanisme `needs_clarification` untuk menangani informasi yang belum dapat ditentukan. Pengujian sepuluh input juga digunakan untuk memeriksa keluaran pada kasus umum, kasus batas, dan masukan yang sengaja dibuat untuk mengacaukan sistem.

Hasil pengembangan menunjukkan bahwa pengendalian format keluaran merupakan bagian penting dalam membangun ADAPt. Namun, validitas JSON Schema belum menjamin ketepatan logika Activity Diagram maupun kualitas visual hasil rendering. Oleh karena itu, validasi struktur, validasi logika graf, dan evaluasi visual perlu dilakukan sebagai tahapan yang berbeda.

Pengembangan selanjutnya difokuskan pada peningkatan ketepatan struktur perulangan, penggunaan Fork, Join, dan Merge, serta penyesuaian ukuran notasi agar diagram yang dihasilkan lebih tepat dan mudah dipahami.

---

## 10. Pemeriksaan Mandiri Minggu 5

| No. | Ketentuan Modul | Status |
|---|---|---|
| 1 | Schema memuat field bukti (`evidence`). | Perlu dipastikan pada file schema aktual. |
| 2 | Schema memiliki representasi untuk kondisi tidak dapat ditentukan. | Perlu dipastikan nilai `null` diizinkan pada field yang sesuai. |
| 3 | System prompt diperbarui untuk mengikuti schema. | Periksa `instruksi/v3.md`. |
| 4 | Sepuluh input uji terdiri dari empat kasus umum, empat kasus batas, dan dua kasus pengacau. | Sudah didokumentasikan. |
| 5 | Tabel mencatat input, validitas output, dan pelanggaran jika ditemukan. | Sudah didokumentasikan; bukti aktual perlu dilampirkan. |
| 6 | Penanganan kegagalan tiga langkah tersedia. | Periksa kesesuaian dengan implementasi backend. |
| 7 | Penanganan kegagalan dibuktikan melalui pengujian yang sengaja memicu kesalahan. | Lampirkan hasil simulasi atau log backend. |
| 8 | `instruksi/CATATAN.md` diperbarui. | Dokumen ini menjadi catatan perkembangan prompt. |

**Catatan akhir:** status pemeriksaan mandiri harus disesuaikan dengan kondisi file dan pengujian yang benar-benar sudah dilakukan. Jangan menandai suatu ketentuan selesai hanya berdasarkan rancangan atau penjelasan tertulis.