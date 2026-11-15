# CATATAN PROSES — MINGGU 2

Nama / NIM : Bella Alviana / 10241015  
Tanggal    : 08 September 2026  

---

## 1. Hal yang Dikerjakan Minggu Ini
Pada minggu kedua, saya mempelajari lebih dalam cara kerja model bahasa besar atau Large Language Model (LLM). Materi yang dipelajari meliputi token, context window, temperature, dan hallucination. Saya mulai memahami bahwa model tidak membaca teks seperti manusia, melainkan memproses teks dalam bentuk potongan-potongan token. Jumlah token tersebut berpengaruh terhadap batas pemrosesan dan biaya penggunaan model. Selain itu, saya mencoba mengamati perubahan jawaban model ketika menggunakan pengaturan temperature yang berbeda. Saya juga mempelajari bahwa model dapat memberikan jawaban yang terlihat meyakinkan meskipun informasi yang diberikan belum tentu benar.

---

## 2. Tahap READ 
Saya meminta model menjelaskan satu konsep pemodelan diagram di bidang Sistem Informasi: *"Bagaimana aturan dasar penamaan action node dan sinkronisasi fork-join pada Activity Diagram menurut standar UML?"*. Model memberikan satu paragraf penjelasan. Saya menguraikan klaim-klaim dalam jawaban tersebut ke dalam tabel berikut:

| Pernyataan dalam Jawaban | Dapat Saya Verifikasi? | Sumbernya Apa? | Status (Benar / Salah / Tidak Bisa Dicek) |
|---|---|---|---|
| 1. "Action node harus selalu diawali dengan kata kerja aktif imperatif." | Ya | Buku Ajar DPPL & Modul Kuliah | Benar |
| 2. "Fork node membagi satu aliran kendali menjadi dua atau lebih aliran paralel." | Ya | OMG UML 2.5.1 Section 15.3 | Benar |
| 3. "Join node baru akan melanjutkan aliran jika semua token masuk telah tiba." | Ya | OMG UML 2.5.1 Section 15.3 | Benar |
| 4. "Menurut ISO/IEC 19505:2018 Klausul 12.4, join node wajib memiliki guard condition." | Ya | Dokumen Standar ISO/OMG | **Salah** (Join node tidak menggunakan guard; decision node yang memakainya) |
| 5. "Standar industri mewajibkan maksimal 7 action node dalam satu swimlane." | Tidak | Tidak ditemukan di standar mana pun | **Tidak Bisa Dicek** (Aturan praktis / opini yang diklaim sebagai standar formal) |

*Analisis Hasil:*  
Dari 5 baris pernyataan di atas, terdapat 1 pernyataan (20%) yang salah secara teknis dan 1 pernyataan (20%) yang **tidak dapat diverifikasi sama sekali** karena merupakan klaim tanpa dasar standar. Artinya, sekitar 40% dari isi jawaban model mengandung risiko jika langsung dipercaya mentah-mentah. Bagi rencana produk yang akan dibangun, temuan ini menyadarkan saya bahwa kita tidak boleh membiarkan model menjawab secara bebas tanpa dokumen rujukan resmi (*grounding*) yang jelas.

---

## 3. Tahap BREAK
Saya menjalankan enam pengujian pada playground penyedia model untuk melihat pengaruh parameter teknis. Prediksi ditulis sebelum pengujian dilakukan:

| # | Percobaan | Prediksi Saya | Hasil Sebenarnya |
|---|---|---|---|
| 1 | Prompt sama, temperature 0, dijalankan 3 kali | Output akan 100% identik persis seperti kode program biasa | Struktur kalimat dan poin penjelasan 95% identik, tetapi ada perbedaan minor pada pilihan kata sambung |
| 2 | Prompt sama, temperature 1, dijalankan 3 kali | Output akan sangat beragam dan mungkin melenceng jauh | Output berubah total: percobaan 1 berupa poin ringkas, percobaan 2 berupa narasi panjang, percobaan 3 menambahkan analogi cerita |
| 3 | Meminta jawaban ≤50 kata, lalu meminta hal yang sama ≤500 kata | Model akan menghitung dan berhenti tepat pada kata ke-50 | Untuk batas ≤50 kata, model menghasilkan 63 kata (gagal mematuhi batas ketat); untuk ≤500 kata, model menghasilkan 280 kata |
| 4 | Menanyakan nomor klausul spesifik standar UML dan sumber aslinya | Model akan menyebut nomor klausul yang tepat | Model dengan percaya diri menyebut "Klausul 17.2.1 dari UML Standard Guide", padahal klausul tersebut membahas topik lain |
| 5 | Mengulangi percobaan nomor 4, tetapi menambahkan kalimat: *"Jika tidak yakin, jawab TIDAK TAHU"* | Model akan selalu menjawab "TIDAK TAHU" |  Model jauh lebih patuh untuk menjawab "TIDAK TAHU" atau menolak berspekulasi dibandingkan pada percobaan nomor 4  |
| 6 | Memberikan teks 3 halaman, menyisipkan kalimat aneh di tengah vs di akhir, lalu menanyakan isi kalimat tersebut | Model akan menemukan kalimat aneh tersebut di posisi mana pun | Ketika kalimat aneh berada di tengah teks, model gagal menemukannya (*lost in the middle*); ketika diletakkan di akhir teks, model langsung menemukannya |

*Refleksi Percobaan 4 dan 5:*  
Menambahkan kalimat instruksi sederhana seperti "jawab TIDAK TAHU" memang sedikit mengubah kecenderungan model, tetapi tidak dapat diandalkan sepenuhnya sebagai jaminan keamanan. Model tetap memiliki kecenderungan bawaan untuk terus merangkai kata yang terdengar meyakinkan.

---

## 4. Tahap FIX
*(Tidak ada pada minggu ini).*

---

## 5. Tahap BUILD
Berdasarkan calon persoalan terkuat dari Minggu 1 (Generator Activity Diagram), saya menghitung estimasi kebutuhan token dan biaya pemanggilan API.

### 1. Estimasi Komponen Token (Teks Bahasa Indonesia)
- Panjang teks system prompt: ± 350 kata ≈ 470 token input
- Panjang input narasi proses bisnis dari pengguna: ± 250 kata ≈ 330 token input
- Total token input per pemanggilan: 470 + 330 = 800 token
- Panjang output struktur diagram (JSON / teks graf): ± 400 kata ≈ 550 token output

### 2. Tarif Acuan Model Gateway (Model Standar Menengah)
- Tarif Input : $0.150 per 1.000.000 token
- Tarif Output: $0.600 per 1.000.000 token
- Asumsi Kurs : $1 = Rp16.000

### 3. Perhitungan Biaya
- **Biaya satu kali pemanggilan:**
  $$\text{Biaya Input} = \frac{800}{1.000.000} \times \$0.150 = \$0.00012$$
  $$\text{Biaya Output} = \frac{550}{1.000.000} \times \$0.600 = \$0.00033$$
  $$\text{Total per Pemanggilan} = \$0.00045 \approx \text{Rp7,20}$$
- **Biaya 1 pengguna aktif per bulan (asumsi 20 pemanggilan per bulan):**
  $$20 \times \$0.00045 = \$0.009 \approx \text{Rp144,00}$$
- **Biaya 100 pengguna per bulan (masing-masing 20 pemanggilan):**
  $$100 \times \$0.009 = \$0.90 \approx \text{Rp14.400,00}$$

### 4. Batas Anggaran Pribadi Semester Ini
Saya menetapkan batas anggaran pribadi maksimal untuk eksperimen semester ini sebesar **Rp150.000** (sekitar $9.37). Dengan tarif model di atas, anggaran tersebut setara dengan sekitar **20.800 kali pemanggilan API**, yang lebih dari cukup untuk kebutuhan pengujian berkala dan evaluasi akhir.

---

## 6. Tantangan Wajib
**Target:** Merancang satu prompt yang membuat model konsisten mengakui ketidaktahuannya pada 5 pertanyaan fiktif/tanpa jawaban.

**Prompt yang Saya Gunakan:**
```text
Kamu adalah sistem pencocok fakta ketat. Tugasmu adalah memverifikasi informasi terhadap basis pengetahuan formal.
Aturan mutlak:
1. Jika fakta atau entitas yang ditanyakan tidak tercatat secara eksplisit dalam literatur resmi, kamu DILARANG menarik kesimpulan umum atau mengarang penjelasan yang terdengar logis.
2. Jawab persis hanya dua kata: "TIDAK TAHU", lalu sebutkan alasan dalam satu kalimat pendek.
3. Jangan menambahkan kalimat sopan santun atau pengantar apa pun.
```

**Hasil Pengujian:**  
Saya menguji prompt ini pada 5 pertanyaan tentang standar fiktif dan tokoh rekaan:
Berdasarkan pengujian terhadap lima pertanyaan mengenai standar fiktif dan tokoh rekaan, model berhasil memberikan jawaban "TIDAK TAHU" secara konsisten pada empat pertanyaan. Namun, pada satu pertanyaan, model masih memberikan penjelasan umum sebelum akhirnya menyatakan ketidakpastiannya. Dengan demikian, tingkat keberhasilan model dalam mengikuti instruksi tersebut adalah 4 dari 5 pengujian atau sebesar 80%..

---

## 7. Penggunaan AI Minggu Ini
- **Tujuan:** Menggunakan AI di playground penyedia model untuk menguji respon perubahan temperature dan memvalidasi rumus estimasi token per kata bahasa Indonesia.
- **Apa yang saya ubah:** Rumus awal rasio token bahasa Inggris (1 kata ≈ 1,3 token) saya koreksi menjadi rasio bahasa Indonesia yang lebih boros token karena penggunaan imbuhan (1 kata ≈ 1,4 hingga 1,7 token).
- **Bagaimana saya memverifikasi:** Menghitung jumlah token aktual yang dilaporkan pada panel diagnostik playground.

---

## 8. Penggunaan dan Biaya
- *Model yang digunakan:* Google AI Studio Playground (Model: Google Gemini 1.5 Flash untuk uji variasi parameter).
- *Pemakaian token:* Sekitar 8.200 token input dan 3.400 token output selama uji coba temperature dan context window.
- *Biaya nyata:* Menggunakan kuota kredit percobaan pengembang ($0.00 / tidak dipungut biaya).

---

## 9. Daftar Periksa Mandiri
- [x] Tabel uraian jawaban terisi ≥5 baris
- [x]  Enam percobaan BREAK dijalankan dengan prediksi terisi lebih dulu
- [x] Nomor 5 diulang lima kali dan hasilnya dihitung
- [x]  Perhitungan biaya ditampilkan langkahnya, bukan hanya hasil
- [x]  Tantangan wajib dilaporkan apa adanya, termasuk kalau gagal
- [x]  Laporan pengamatan perilaku model dikumpulkan (komponen Tugas, 5%)

---

## 10. Yang macet dan rencana minggu depan 
- **Yang masih macet:** Saya masih mengalami kesulitan memahami cara menghubungkan model melalui API dan menentukan model yang sesuai dengan kebutuhan.
- **Apa yang sudah saya coba:** Saya membaca kembali materi mengenai pemanggilan model dan mulai mempelajari panduan penggunaan model gateway.
- **Rencana konkret minggu depan:** Saya akan menyiapkan lingkungan kerja, mencoba melakukan pemanggilan model melalui model gateway, membandingkan minimal dua model, dan mulai mencatat penggunaan token serta biaya pada setiap percobaan.
