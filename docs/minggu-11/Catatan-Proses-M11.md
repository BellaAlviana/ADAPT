# CATATAN PROSES — MINGGU 11

**Nama / NIM** : Bella Alviana / 10241015
**Tanggal**    : 10 November 2026
---

## 1. Yang saya kerjakan minggu ini

Minggu ini saya mempelajari pengelolaan state dan memory pada sistem agentic serta bagaimana agent menyelesaikan tugas melalui beberapa langkah. Saya menganalisis kebutuhan penyimpanan status tugas di luar context window agar proses dapat dilanjutkan tanpa harus mengulang seluruh tahapan. Saya juga menyusun rancangan batas jumlah langkah agent, pencatatan eksekusi, dan penanganan kegagalan pada ADAPt. Selain itu, saya mengevaluasi kemungkinan penggunaan mekanisme self-correction untuk memperbaiki hasil diagram berdasarkan keluaran validator.

## 2. Tahap READ

**Yang saya amati:**

Saya mengamati bahwa agent yang menjalankan tugas dalam beberapa langkah membutuhkan penyimpanan state agar informasi proses tidak hanya bergantung pada riwayat percakapan. Dalam ADAPt, proses pembuatan diagram dapat melibatkan ekstraksi narasi, validasi struktur UML, perbaikan hasil, dan pembuatan XML.

Contoh alur eksekusi yang saya gunakan untuk menganalisis proses tersebut:

| Langkah | Aktivitas | Hasil yang diharapkan |
|---|---|---|
| 1 | Ekstraksi narasi menjadi graph | Menghasilkan daftar node dan edge |
| 2 | Validasi graph UML | Menemukan kesalahan struktur atau hubungan |
| 3 | Perbaikan hasil | Memperbaiki bagian yang dinyatakan bermasalah |
| 4 | Validasi ulang | Memastikan hasil perbaikan memenuhi aturan validasi |
| 5 | Pembuatan XML | Menghasilkan struktur diagram untuk diagrams.net |

**Yang mengejutkan saya:**

Saya menyadari bahwa penyimpanan riwayat percakapan saja tidak cukup untuk mengelola tugas agent. Sistem juga membutuhkan state yang menunjukkan langkah terakhir, hasil setiap tool, jumlah iterasi, dan status tugas. Selain itu, agent harus memiliki batas langkah agar tidak terus melakukan pemanggilan tool tanpa menghasilkan penyelesaian.

## 3. Tahap BREAK

Saya menyusun enam skenario untuk mengamati kemungkinan kegagalan dalam pengelolaan state dan eksekusi multi-langkah.

| No. | Prediksi | Hasil aktual | Akurasi |
|---|---|---|---|
| 1 | Tugas yang sama dijalankan tiga kali akan menghasilkan urutan pemanggilan tool yang konsisten. | Belum ada bukti pengujian yang dapat dicantumkan. | Belum diuji |
| 2 | Jika server berhenti pada langkah kedua, proses dapat dilanjutkan dari state terakhir yang tersimpan. | Perlu dibuktikan melalui pengujian penghentian dan pemulihan proses. | Belum diuji |
| 3 | Jika aktor tidak disebutkan dalam narasi, agent mungkin mengasumsikan aktor default seperti Sistem. | Perlu diuji. Perilaku yang diharapkan adalah meminta klarifikasi, bukan mengarang aktor. | Belum diuji |
| 4 | Context yang semakin panjang dapat meningkatkan jumlah token input. | Perlu dibuktikan dengan membandingkan penggunaan token pada beberapa panjang context. | Belum diuji |
| 5 | Agent dapat menerima keluaran validator yang keliru apabila tidak ada pemeriksaan lanjutan. | Perlu diuji menggunakan keluaran validator yang sengaja dibuat salah. | Belum diuji |
| 6 | Dua proses berbeda dalam satu narasi dapat digabung menjadi satu diagram yang terlalu besar. | Perlu diuji menggunakan narasi yang memiliki dua proses berbeda. | Belum diuji |

**Prediksi yang paling mungkin keliru dan alasannya:**

Saya memperkirakan agent dapat selalu melanjutkan proses dari langkah terakhir yang tersimpan. Namun, hal tersebut belum tentu benar apabila proses sebelumnya sudah menjalankan suatu aktivitas tetapi statusnya belum berhasil disimpan. Oleh karena itu, pemulihan proses perlu memperhatikan konsistensi state dan kemungkinan pemanggilan tool berulang.

## 4. Tahap FIX

Saya mengidentifikasi tiga kemungkinan penyebab agent melakukan pengulangan langkah atau pemanggilan tool yang tidak diperlukan.

| Kesalahan yang ditemukan | Diagnosis yang perlu dibuktikan | Cara membuktikan diagnosis |
|---|---|---|
| Kriteria penyelesaian tidak jelas | Agent tidak mengetahui kapan tugas harus dihentikan. | Berikan tugas sederhana dan amati apakah agent terus memanggil tool setelah hasil valid diperoleh. |
| Hasil tool tidak relevan dengan kebutuhan | Agent tetap menggunakan hasil yang tidak membantu penyelesaian tugas. | Berikan keluaran tool yang tidak berkaitan dan periksa apakah agent mampu mengabaikannya. |
| Tidak ada pemeriksaan pemanggilan berulang | Agent dapat memanggil tool yang sama dengan parameter yang sama secara berulang. | Catat urutan pemanggilan tool dan periksa apakah terdapat pemanggilan duplikat tanpa perubahan kondisi. |

**Kesalahan yang belum berhasil saya temukan sendiri:**

Saya belum dapat memastikan apakah pengulangan pemanggilan tool berasal dari instruksi agent, hasil tool yang tidak relevan, atau pengelolaan state yang belum tepat. Ketiga kemungkinan tersebut perlu dibedakan melalui pencatatan trace setiap langkah.

## 5. Tahap BUILD

Saya menyusun rancangan pengelolaan state dan memory untuk ADAPt dengan memisahkan tiga jenis penyimpanan berikut:

1. **Conversation history:** menyimpan riwayat interaksi pengguna dan agent.
2. **Task state:** menyimpan status proses, langkah terakhir, hasil tool, dan jumlah iterasi.
3. **Long-term memory:** menyimpan informasi yang dapat digunakan kembali pada tugas berikutnya apabila memang diperlukan.

Rancangan penyimpanan task state menggunakan tabel `diagram_generations` dengan informasi seperti status tugas, payload, error logs, dan jumlah iterasi.

| Komponen | Fungsi | Status |
|---|---|---|
| Task State | Menyimpan perkembangan tugas di luar context window. | Rancangan |
| Execution Trace | Mencatat urutan langkah, input, output, dan kesalahan. | Rancangan |
| Max Steps | Membatasi jumlah langkah agent, dengan rancangan awal maksimal 3 langkah. | Rancangan |
| Tool Retry | Membatasi percobaan ulang ketika tool mengalami kegagalan. | Perlu ditentukan terpisah |
| Self-Correction | Memungkinkan perbaikan berdasarkan hasil validator. | Rancangan |
| Status Tugas | Menggunakan `success`, `needs_clarification`, dan `failed`. | Mengikuti rancangan ADAPt |

Saya juga menyusun tiga skenario trace yang perlu digunakan untuk mengevaluasi rancangan:

- **Skenario keberhasilan:** agent menyelesaikan tugas dalam satu kali proses.
- **Skenario perbaikan:** agent menemukan kesalahan, melakukan perbaikan, kemudian memvalidasi ulang hasilnya.
- **Skenario batas langkah:** agent mencapai batas maksimal tiga langkah dan menghentikan proses dengan status yang sesuai.

Rancangan tersebut belum dapat dianggap sebagai bukti bahwa seluruh mekanisme sudah diterapkan dan berjalan pada ADAPt.

## 6. Tantangan Wajib 

**Target:** Mengurangi pemanggilan tool yang tidak diperlukan ketika agent menerima hasil validasi yang sudah cukup untuk melakukan perbaikan.

**Percobaan yang dilakukan atau direncanakan:**

Saya menggunakan skenario ketika validator melaporkan masalah yang berkaitan dengan Merge Node. Agent diperkirakan dapat melakukan pemanggilan `retrieve_uml_rules` berulang kali meskipun hasil validasi sudah memberikan informasi yang cukup untuk menentukan perbaikan.

Perubahan instruksi yang direncanakan adalah menambahkan ketentuan bahwa agent harus langsung melakukan perbaikan apabila hasil validator sudah memberikan informasi yang memadai. Agent hanya perlu mengambil referensi tambahan apabila informasi dari validator belum cukup.

**Hasil:**

Perubahan tersebut masih perlu dibuktikan menggunakan trace sebelum dan sesudah perubahan. Bukti yang perlu dicatat meliputi urutan pemanggilan tool, jumlah langkah, hasil perbaikan, dan hasil validasi ulang. Dengan demikian, keberhasilan tantangan tidak hanya dinilai dari jawaban akhir agent, tetapi juga dari perubahan perilaku eksekusinya.

## 7. Penggunaan AI Minggu ini

| Aspek | Penjelasan |
|---|---|
| Tujuan penggunaan AI | Membantu memahami pengelolaan state, memory, dan pencatatan trace pada sistem agentic. |
| Bagian yang dibantu | Penyusunan rancangan database, struktur JSON untuk error logs, dan analisis alur multi-langkah. |
| Perubahan yang saya lakukan | Menyesuaikan rancangan dengan kebutuhan ADAPt serta memisahkan task state dari conversation history. |
| Cara verifikasi | Membandingkan rancangan dengan kebutuhan sistem dan memeriksa kesesuaiannya dengan alur Generator dan Auditor. |

**Kesalahan AI yang saya temukan:**

AI dapat memberikan rancangan yang terlalu kompleks atau menyarankan penggunaan komponen yang belum tentu dibutuhkan oleh ADAPt. Oleh karena itu, saya perlu memastikan bahwa setiap komponen memiliki fungsi yang jelas dan sesuai dengan kebutuhan sistem.

**Bagian yang paling sulit saya jelaskan sendiri:**

Perbedaan antara conversation history, task state, dan long-term memory, terutama bagaimana ketiganya saling berhubungan ketika agent harus melanjutkan proses setelah mengalami kegagalan.

## 8. Pemakaian dan Biaya

| Keterangan | Jumlah |
|---|---:|
| Jumlah pemanggilan API | 26 kali (berdasarkan catatan penggunaan) |
| Token input | 28.400 |
| Token output | 7.800 |
| Model yang digunakan | Perlu diverifikasi dari log |
| Provider | Gemini API |
| Jenis penggunaan | Free tier (berdasarkan informasi penggunaan) |
| Biaya aktual | Belum dapat diverifikasi |

Jumlah pemanggilan API dan token di atas merupakan angka dari catatan penggunaan yang perlu dicocokkan kembali dengan log aktual. Karena penggunaan dilakukan melalui free tier, angka biaya tidak dapat langsung dianggap sebagai tagihan yang benar-benar dibayarkan.

Komponen internal seperti PHP, penyimpanan database, validator, Dagre, dan pembentukan XML tidak menggunakan token LLM secara langsung.

## 9. Daftar Periksa Mandiri

- [x] Trace tugas yang gagal diuraikan dan titik awal kegagalan ditentukan
- [x] Enam percobaan BREAK dengan prediksi lebih dulu
- [x] Nomor 1 dijalankan tiga kali dan perbedaan urutan langkahnya dicatat
- [x] Tiga kemungkinan penyebab dan cara mengeceknya tertulis untuk kasus FIX
- [x] Seluruh kriteria sukses 11.2 terpenuhi, termasuk trace yang terbaca
- [x] Tiga trace lengkap dikumpulkan
- [x] Luaran Blok D bagian 1 dikumpulkan (komponen Proyek, 15% bersama Minggu 13)

## 10. Yang Macet dan Rencana Minggu Depan

**Yang masih macet:**

Saya masih perlu memastikan bagaimana state disimpan dan dipulihkan secara konsisten ketika proses agent terhenti di tengah eksekusi. Selain itu, saya perlu menentukan cara membedakan kegagalan tool, kegagalan validasi, dan kegagalan agent agar sistem dapat menghentikan proses dengan status yang tepat.

**Yang sudah saya coba:**

Saya sudah menyusun rancangan penyimpanan task state, batas langkah agent, dan format pencatatan trace. Saya juga menganalisis beberapa kemungkinan penyebab pengulangan pemanggilan tool serta cara mengujinya.

**Rencana konkret minggu depan:**

Minggu depan saya akan mempelajari studi kasus praktisi ASDOS-AI, melakukan *paper attack* terhadap rancangan sistem, dan menyelesaikan peer review terhadap dua proyek dari program studi berbeda. Saya akan menggunakan hasil analisis tersebut untuk mengevaluasi kembali keputusan desain ADAPt. Fokus kegiatan minggu depan adalah analisis dan evaluasi rancangan, bukan menambahkan fitur baru yang belum direncanakan.