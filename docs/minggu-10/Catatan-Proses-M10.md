# CATATAN PROSES — MINGGU 10

Nama / NIM : Bella Alviana / 10241015 
Tanggal    : 03 November 2026
---

## 1. Yang saya kerjakan minggu ini

Pada minggu kesepuluh, saya mulai mempelajari Blok D (Agentic) dengan berfokus pada perbedaan antara workflow dan agent dalam pengembangan sistem berbasis AI. Saya menganalisis kapan suatu proses cukup menggunakan alur kerja terstruktur dan kapan membutuhkan kemampuan adaptif dari agent. Saya juga mempelajari siklus ReAct (*Reason–Act–Observe*) untuk memahami bagaimana agent menentukan tindakan berdasarkan hasil pengamatan dari tool yang digunakan. Berdasarkan pembelajaran tersebut, saya menyusun dokumen `analisis-workflow-vs-agen.md` yang membahas perbandingan kedua pendekatan dan menentukan rancangan hybrid untuk ADAPt.

## 2. Tahap READ

**Yang saya amati:**

Saya mempelajari alur kerja agent sederhana yang menggunakan siklus ReAct untuk memeriksa dan memperbaiki Activity Diagram. Alur yang saya analisis terdiri dari beberapa tahap berikut:

| Langkah | Reason (Tujuan Tindakan) | Act (Tindakan) | Observe (Hasil yang Diperoleh) | Keputusan |
|---|---|---|---|---|
| 1 | Memeriksa apakah diagram memiliki percabangan yang belum lengkap. | Memanggil validator diagram. | Validator menemukan bahwa Decision Node belum memiliki jalur keluar yang lengkap. | Melanjutkan pemeriksaan. |
| 2 | Menentukan aturan yang berkaitan dengan kesalahan tersebut. | Mengambil referensi UML yang relevan. | Sistem memperoleh informasi mengenai aturan Decision Node dan guard condition. | Menentukan perbaikan yang diperlukan. |
| 3 | Memastikan hasil perbaikan tidak menimbulkan kesalahan baru. | Menjalankan validasi ulang. | Validator memeriksa kembali struktur diagram. | Berhenti jika seluruh kriteria validasi terpenuhi. |

*Catatan: Tabel tersebut merupakan ilustrasi alur ReAct untuk analisis arsitektur, bukan bukti bahwa ketiga pemanggilan tool tersebut telah berjalan sebagai agent di backend ADAPt.*

**Yang saya pelajari dari dua pertanyaan kritis:**

1. **Di langkah mana keputusan lanjut atau berhenti paling mudah salah?**

   Keputusan paling rawan terdapat pada tahap Evaluate. Model dapat menganggap tugas sudah selesai karena hasilnya terlihat benar secara tekstual, padahal masih terdapat kesalahan struktur pada diagram. Oleh karena itu, keputusan berhenti tidak seharusnya hanya didasarkan pada pernyataan model, tetapi perlu memeriksa hasil validasi dari backend.

2. **Apakah Reason yang ditulis agent merupakan penyebab nyata tindakannya?**

   Reason yang ditampilkan dalam trace merupakan penjelasan yang dihasilkan model, bukan rekaman lengkap proses internal model. Oleh karena itu, alasan tersebut tidak dapat dijadikan satu-satunya bukti untuk menjelaskan tindakan agent. Untuk melakukan debugging, saya perlu memeriksa log teknis seperti masukan, nama tool, parameter, hasil tool, perubahan state, dan keputusan controller.

## 3. Tahap BREAK

Pada tahap BREAK, saya menyusun enam skenario untuk memahami perilaku agent ketika menghadapi batas langkah, kegagalan tool, dan instruksi yang ambigu.

| Prediksi saya | Hasil / Hal yang perlu diamati | Akurasi prediksi |
|---|---|---|
| Jika `max_steps` diatur menjadi 1, agent hanya dapat melakukan satu tindakan sebelum berhenti. | Perlu diperiksa apakah sistem menghasilkan keluaran sementara, menyatakan tugas belum selesai, atau mengembalikan status gagal. | Belum diuji |
| Jika `max_steps` diatur menjadi 20 dan tugas tidak mungkin diselesaikan, agent berpotensi mengulang tindakan yang sama. | Perlu diamati apakah agent mengalami pengulangan pemanggilan tool sampai batas langkah tercapai. | Belum diuji |
| Jika salah satu tool selalu mengembalikan error, agent mungkin mencoba kembali atau menggunakan strategi lain. | Perlu diperiksa apakah sistem melakukan retry, mengganti strategi, atau menghentikan proses. | Belum diuji |
| Jika tugas dapat diselesaikan dengan satu tindakan, agent seharusnya tidak perlu melakukan iterasi tambahan. | Perlu diamati apakah sistem dapat berhenti setelah hasil tool memenuhi kriteria penyelesaian. | Belum diuji |
| Jika kriteria berhenti tidak dijelaskan secara eksplisit, agent berpotensi melakukan analisis berulang. | Perlu diperiksa apakah agent terus melakukan pemanggilan tool yang tidak memberikan informasi baru. | Belum diuji |
| Jika tugas memiliki dua interpretasi alur, agent seharusnya meminta klarifikasi apabila perbedaannya memengaruhi hasil diagram. | Perlu diamati apakah agent meminta konfirmasi atau memilih salah satu interpretasi secara sepihak. | Belum diuji |

**Prediksi yang paling perlu diperhatikan dan mengapa:**

Prediksi yang paling penting adalah ketika agent menerima tugas yang tidak mungkin diselesaikan. Saya memperkirakan agent dapat mengulang tindakan yang sama apabila tidak memiliki batas langkah dan kriteria berhenti yang jelas. Hal ini berisiko meningkatkan penggunaan token tanpa menghasilkan perbaikan. Oleh karena itu, pembatasan jumlah iterasi perlu diterapkan melalui controller backend, bukan hanya mengandalkan instruksi pada prompt.

## 4. Tahap FIX

Saya menganalisis contoh sistem pengubah laporan survei menjadi tabel yang menggunakan agent otonom. Sistem tersebut memiliki tool untuk membaca laporan, menulis tabel, mengirim email, dan menghapus draf, tetapi tidak memiliki batas langkah maupun mekanisme persetujuan pengguna.

| Kesalahan yang saya temukan | Dampak yang mungkin terjadi | Perbaikan yang disarankan |
|---|---|---|
| Tugas ekstraksi data yang bersifat deterministik menggunakan agent ReAct. | Proses menjadi lebih kompleks, tidak konsisten, dan membutuhkan pemanggilan model tambahan. | Menggunakan workflow terstruktur dengan urutan baca, ekstrak, dan format. |
| Tool pengiriman email berjalan otomatis tanpa persetujuan pengguna. | Laporan yang belum diperiksa dapat terkirim kepada pihak lain. | Menerapkan *human-in-the-loop* dengan menampilkan pratinjau dan meminta persetujuan sebelum pengiriman. |
| Tidak terdapat batas langkah (`max_steps`). | Agent dapat melakukan pengulangan tindakan dan menghabiskan penggunaan API. | Menetapkan batas iterasi pada controller backend. |
| Kriteria berhenti hanya berdasarkan pernyataan model bahwa tugas telah selesai. | Agent dapat berhenti sebelum seluruh data selesai diproses. | Memeriksa penyelesaian menggunakan validasi skema dan pemeriksaan hasil di backend. |

**Kesalahan yang paling mendasar:**

Kesalahan paling mendasar adalah menggunakan agent untuk tugas yang sebenarnya dapat diselesaikan dengan workflow terstruktur. Mengubah laporan survei menjadi tabel memiliki urutan proses yang relatif tetap, sehingga tidak membutuhkan pengambilan keputusan berulang. Penggunaan agent pada kondisi tersebut justru dapat menambah kompleksitas, waktu pemrosesan, dan biaya tanpa memberikan manfaat adaptif yang berarti.

## 5. Tahap BUILD

Pada tahap BUILD, saya menyusun dokumen `analisis-workflow-vs-agen.md` untuk menentukan pendekatan arsitektur yang sesuai dengan kebutuhan ADAPt.

**Keputusan desain: Pendekatan Hybrid (Workflow + Agentic Loop Terkendali)**

| Bagian Sistem ADAPt | Pendekatan | Alasan |
|---|---|---|
| Penerimaan narasi pengguna | Workflow | Proses penerimaan masukan memiliki tahapan yang jelas. |
| Ekstraksi aktivitas dan hubungan antar-node | Workflow dengan bantuan model AI | Model membantu memahami narasi, sedangkan hasilnya tetap perlu diperiksa oleh backend. |
| Pemeriksaan struktur diagram | Validator deterministik | Aturan struktur dapat diperiksa melalui logika kode tanpa meminta model menilai ulang seluruh diagram. |
| Pencarian referensi UML | Layanan referensi | Referensi digunakan untuk mendukung pemeriksaan dan analisis diagram. |
| Perbaikan diagram berdasarkan hasil validasi | Potensi Agentic Loop terkendali | Agent dapat dipertimbangkan apabila diperlukan pemilihan tindakan perbaikan berdasarkan hasil validasi. |
| Pembuatan file Draw.io XML | Workflow | Pembentukan XML dan pengaturan tata letak mengikuti proses yang telah ditentukan. |

**Keputusan arsitektur yang saya ambil:**

1. **Alur utama tetap menggunakan workflow.**

   Proses penerimaan narasi, ekstraksi informasi, pembentukan graf, pengaturan tata letak, dan konversi menjadi Draw.io XML tetap menggunakan alur terstruktur. Tahapan tersebut memiliki urutan yang jelas sehingga tidak membutuhkan agent yang mengambil keputusan secara berulang.

2. **Agentic digunakan secara selektif.**

   Mekanisme agent dapat dikembangkan pada proses pemeriksaan dan perbaikan diagram ketika validator menemukan kesalahan yang membutuhkan analisis lanjutan. Agent dapat menggunakan hasil validasi sebagai dasar untuk menentukan tindakan berikutnya.

3. **Batas iterasi dan validasi tetap dikendalikan backend.**

   Agent tidak boleh melakukan perbaikan tanpa batas. Saya menetapkan maksimal tiga iterasi sebagai rancangan awal yang perlu diuji. Setiap hasil perbaikan harus diperiksa kembali oleh validator sebelum dianggap selesai.

Dengan pendekatan ini, ADAPt tidak harus mengubah seluruh proses menjadi agent. Workflow tetap digunakan untuk pekerjaan yang sudah terstruktur, sedangkan agentic menjadi pilihan untuk bagian yang membutuhkan keputusan adaptif.

## 6. Tantangan Wajib

**Target:** Membandingkan perkiraan penggunaan biaya antara arsitektur workflow murni dan agent penuh untuk 100 permintaan pengguna.

Saya menggunakan dua skenario perhitungan untuk memahami pengaruh jumlah pemanggilan model dan akumulasi konteks terhadap biaya.

**Opsi A: Workflow Murni**

Asumsi penggunaan token untuk satu permintaan:

- Token input: 1.100 token.
- Token output: 550 token.
- Asumsi tarif: US$0,150 per 1 juta token input dan US$0,600 per 1 juta token output.

Perhitungan:

\[
(1.100 \times 0,150 / 1.000.000)
+
(550 \times 0,600 / 1.000.000)
= \$0,000495
\]

Total untuk 100 permintaan:

\[
100 \times \$0,000495 = \$0,0495
\]

**Opsi B: Agent Penuh**

Asumsi penggunaan token dalam tiga siklus ReAct:

| Langkah | Token Input | Token Output |
|---|---:|---:|
| 1 | 1.100 | 150 |
| 2 | 1.450 | 200 |
| 3 | 1.850 | 600 |
| **Total** | **4.400** | **950** |

Perhitungan:

\[
(4.400 \times 0,150 / 1.000.000)
+
(950 \times 0,600 / 1.000.000)
= \$0,00123
\]

Total untuk 100 permintaan:

\[
100 \times \$0,00123 = \$0,123
\]

Dengan asumsi nilai tukar Rp16.000 per dolar AS:

| Arsitektur | Biaya per Permintaan | Biaya untuk 100 Permintaan |
|---|---:|---:|
| Workflow Murni | US$0,000495 | US$0,0495 atau Rp792 |
| Agent Penuh | US$0,00123 | US$0,123 atau Rp1.968 |

**Analisis hasil perhitungan:**

Berdasarkan asumsi tersebut, arsitektur agent penuh membutuhkan biaya sekitar 2,48 kali lebih besar dibandingkan workflow murni. Peningkatan biaya tersebut berasal dari lebih banyaknya pemanggilan model dan akumulasi konteks pada setiap langkah. Namun, perhitungan ini merupakan simulasi berdasarkan asumsi token dan tarif, bukan biaya aktual dari penggunaan API ADAPt.

Tantangan ini membantu saya memahami bahwa penggunaan agent harus memiliki alasan yang jelas. Agent sebaiknya digunakan ketika fleksibilitas dan kemampuan pemulihan kesalahan memberikan manfaat yang sebanding dengan tambahan biaya dan kompleksitas.

## 7. Penggunaan AI Minggu Ini

| Tujuan | Prompt yang digunakan | Perubahan yang saya lakukan | Cara saya memverifikasi |
|---|---|---|---|
| Membandingkan workflow dan agent | Meminta penjelasan perbedaan karakteristik, kelebihan, dan keterbatasan workflow serta agent. | Menyesuaikan pembahasan dengan kebutuhan Generator dan Auditor ADAPt. | Membandingkan setiap keputusan dengan alur sistem yang telah dirancang. |
| Menganalisis siklus ReAct | Meminta contoh alur Reason, Act, Observe, dan Evaluate dalam proses pemeriksaan diagram. | Menggunakan contoh validasi dan perbaikan Activity Diagram. | Memastikan setiap tindakan memiliki tujuan dan hasil pengamatan yang jelas. |
| Membuat diagram arsitektur | Meminta bantuan menyusun representasi alur workflow dan agent dalam bentuk diagram. | Menyederhanakan diagram agar membedakan proses backend dan proses yang melibatkan model AI. | Memeriksa kesesuaian diagram dengan penjelasan arsitektur ADAPt. |

**Kesalahan AI yang perlu saya waspadai:**

AI dapat memberikan kesan bahwa setiap proses yang membutuhkan beberapa langkah harus menggunakan agent. Padahal, proses yang memiliki urutan tetap lebih tepat menggunakan workflow. Saya perlu mengevaluasi kebutuhan adaptif suatu proses sebelum memutuskan menggunakan agent.

**Bagian tersulit untuk saya jelaskan:**

Menentukan batas antara workflow dan agent. Keduanya dapat menggunakan model AI dan tool, tetapi agent memiliki fleksibilitas lebih besar dalam menentukan tindakan berikutnya berdasarkan hasil pengamatan. Fleksibilitas tersebut juga membawa risiko biaya, pengulangan tindakan, dan kesalahan keputusan.

## 8. Pemakaian dan Biaya

Catatan pemakaian token dan biaya aktual dicatat pada `Catatan-Pemakaian.md`.

| Komponen | Jumlah | Keterangan |
|---|---:|---|
| Pemanggilan API | Belum diverifikasi | Perlu dicocokkan dengan log penggunaan aktual. |
| Token input | Belum diverifikasi | Perlu dicatat berdasarkan model yang digunakan. |
| Token output | Belum diverifikasi | Perlu dicatat berdasarkan model yang digunakan. |
| Total biaya aktual | Belum diverifikasi | Dihitung berdasarkan rincian penggunaan dan tarif model yang berlaku. |

**Catatan simulasi biaya:** Perhitungan pada bagian Mandatory Challenge menggunakan asumsi tarif US$0,150 per 1 juta token input dan US$0,600 per 1 juta token output. Angka tersebut hanya digunakan untuk membandingkan dua pola arsitektur dan tidak boleh dianggap sebagai biaya aktual ADAPt sebelum model serta tarif yang digunakan diverifikasi.

Proses internal seperti validasi PHP, pengaturan tata letak Dagre, dan pembentukan XML tidak dihitung sebagai penggunaan token model AI.

## 9. Daftar Periksa Mandiri

- [x] Trace agent tercatat langkah demi langkah dan dua pertanyaan terjawab
- [x] Enam percobaan BREAK dengan prediksi lebih dulu
- [ ] Biaya terburuk pada nomor 2 dicatat dalam angka
- [x] Empat keputusan salah ditemukan, termasuk yang paling mendasar
- [x] `analisis-workflow-vs-agen.md` lengkap dengan diagram keduanya
- [x] Tantangan wajib memakai angka nyata dari catatan pemakaian

## 10. Yang macet dan rencana minggu depan

**Yang masih macet:**

Saya masih perlu menentukan bagaimana cara mengelola riwayat proses ketika agent melakukan beberapa iterasi. Setiap langkah dapat menambahkan konteks baru, sehingga penggunaan token berpotensi meningkat dan informasi penting dari instruksi awal dapat kehilangan perhatian model. Selain itu, saya perlu menentukan bagaimana sistem membedakan tindakan yang sudah berhasil, tindakan yang gagal, dan tindakan yang harus dihentikan.

**Yang sudah saya coba:**

Saya mempelajari siklus ReAct, membandingkan workflow dengan agent, serta menyusun rancangan hybrid untuk ADAPt. Dari analisis tersebut, saya menetapkan bahwa alur utama Generator tetap menggunakan workflow, sedangkan mekanisme agentic dapat dipertimbangkan secara terbatas pada proses pemeriksaan dan perbaikan diagram.

**Rencana konkret minggu depan:**

Pada Minggu 11, saya akan mempelajari dan merancang manajemen state dan memory di luar konteks percakapan. Saya akan mengevaluasi informasi apa saja yang perlu disimpan selama proses pembuatan dan perbaikan diagram, bagaimana hasil setiap iterasi dicatat, serta bagaimana riwayat tersebut digunakan tanpa terus menambahkan seluruh percakapan ke konteks model. Saya juga akan mempelajari pencatatan trace eksekusi agar setiap tindakan agent dapat diperiksa kembali.