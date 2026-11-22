# ANALISIS PERBANDINGAN: WORKFLOW VS AGENT

## Studi Kasus Multi-Step Task: Diagnostik dan Perbaikan Iteratif Activity Diagram pada Sistem ADAPt

## 1. Identifikasi Tugas Banyak Langkah (*Multi-Step Task*) di Ranah ADAPt

### 1.1 Gambaran Umum Sistem ADAPt

ADAPt (*Activity Diagram Analysis & Processing Tool*) merupakan sistem berbasis generative AI yang dirancang untuk membantu mahasiswa pemula dalam membuat dan memeriksa Activity Diagram berdasarkan konsep UML (*Unified Modeling Language*).

ADAPt memiliki dua fungsi utama:

1. **Generator**, yaitu membantu mengubah deskripsi proses bisnis berbentuk narasi menjadi Activity Diagram. Alur yang dirancang meliputi pemahaman narasi, pembentukan struktur diagram dalam format JSON, validasi struktur, pengaturan tata letak menggunakan Dagre, dan pembentukan XML yang dapat dibuka melalui diagrams.net.
2. **Auditor**, yaitu membantu menganalisis Activity Diagram berdasarkan gambar, narasi proses bisnis, dan referensi yang relevan. Hasil analisis dirancang untuk memuat temuan, lokasi kesalahan, bukti, aturan yang menjadi dasar pemeriksaan, dan rekomendasi perbaikan.

Dalam pengembangan ADAPt, tidak semua permasalahan dapat diselesaikan melalui satu kali pemanggilan model AI. Salah satu permasalahan yang membutuhkan beberapa tahapan adalah pemeriksaan diagram yang memiliki kesalahan saling berkaitan dan memerlukan validasi ulang setelah perbaikan.

### 1.2 Tugas Multi-Step yang Dipilih

**Nama tugas: Multi-Step Activity Diagram Diagnosis, Rule Grounding, and Iterative Repair**

Tugas ini merupakan rancangan pengembangan lanjutan pada fungsi Auditor ADAPt. Tujuannya adalah menganalisis kesalahan Activity Diagram, mencari dasar aturan yang relevan, mengusulkan perbaikan, dan melakukan pemeriksaan ulang terhadap hasil perbaikan.

Sebagai contoh, mahasiswa mengunggah diagram proses pemesanan barang pada sistem e-commerce. Diagram tersebut memiliki beberapa kemungkinan masalah, seperti node yang tidak terhubung, kondisi percabangan yang belum jelas, atau penggunaan Fork dan Join yang kurang tepat.

Untuk menangani permasalahan tersebut, sistem perlu melakukan beberapa tahapan berikut.

| Tahap | Aktivitas | Tujuan |
|---|---|---|
| 1. Diagnosis Struktur | Memeriksa node, edge, hubungan antaraktivitas, serta struktur percabangan dan konkurensi | Menemukan kemungkinan kesalahan struktur diagram |
| 2. Pemeriksaan Konsistensi Label | Memeriksa kejelasan dan konsistensi penamaan Action Node | Mengidentifikasi label aktivitas yang ambigu atau kurang sesuai |
| 3. Rule Grounding | Mengambil referensi UML dan sumber pendukung yang relevan dengan temuan | Memastikan rekomendasi memiliki dasar yang dapat diperiksa |
| 4. Penyusunan Perbaikan | Mengusulkan perubahan pada node, edge, guard condition, atau hubungan antaraktivitas | Menghasilkan draf perbaikan berdasarkan temuan |
| 5. Validasi Ulang | Menjalankan pemeriksaan kembali terhadap struktur hasil perbaikan | Mengetahui apakah kesalahan yang diperiksa sudah diperbaiki atau masih ditemukan |

Pemeriksaan konsistensi label merupakan pedoman kualitas penulisan, bukan persyaratan formal UML bahwa setiap Action Node harus selalu menggunakan kata kerja aktif transitif berawalan `meN-`. KBBI dapat digunakan sebagai sumber untuk memeriksa makna dan bentuk kata, sedangkan aturan struktur Activity Diagram harus mengacu pada standar UML yang relevan.

### 1.3 Alasan Membutuhkan Banyak Langkah

Tugas tersebut membutuhkan beberapa tahapan karena hasil suatu proses dapat memengaruhi keputusan pada proses berikutnya.

Sebagai contoh, sistem tidak dapat langsung menyusun rekomendasi perbaikan sebelum mengetahui jenis kesalahan yang ditemukan. Apabila terdapat kesalahan pada hubungan Decision Node dan Merge Node, sistem perlu memeriksa struktur graf dan aturan UML yang relevan terlebih dahulu.

Setelah perubahan diusulkan, diagram perlu diperiksa kembali. Perbaikan pada satu bagian juga dapat memengaruhi hubungan dengan node lainnya.

Oleh karena itu, tugas ini sesuai digunakan untuk membandingkan pendekatan Workflow dan Agent.

---

## 2. Perancangan Dua Bentuk Arsitektur

### 2.1 Bentuk A: Workflow Tetap (*Deterministic Workflow*)

Workflow merupakan pendekatan yang memiliki urutan proses, aturan perpindahan, dan kondisi eksekusi yang ditentukan oleh pengembang. Setiap komponen menjalankan tanggung jawab yang telah ditetapkan.

Dalam ADAPt, pendekatan workflow sesuai untuk proses yang memiliki tahapan jelas dan dapat diperiksa menggunakan aturan deterministik.

#### Diagram Alur Workflow

```text
┌──────────────────────────────────────────────┐
│ INPUT: Gambar Diagram + Narasi + Referensi   │
└──────────────────────┬───────────────────────┘
                       │
                       ▼
┌──────────────────────────────────────────────┐
│ LANGKAH 1: Penerimaan dan Pemeriksaan Input  │
│ Validasi format dan kelengkapan input        │
└──────────────────────┬───────────────────────┘
                       │
                       ▼
┌──────────────────────────────────────────────┐
│ LANGKAH 2: Analisis Diagram oleh AI          │
│ Identifikasi aktivitas, node, dan alur       │
└──────────────────────┬───────────────────────┘
                       │
                       ▼
┌──────────────────────────────────────────────┐
│ LANGKAH 3: Validasi dan Pemeriksaan Aturan   │
│ Pemeriksaan struktur serta referensi         │
└──────────────────────┬───────────────────────┘
                       │
                       ▼
┌──────────────────────────────────────────────┐
│ LANGKAH 4: Penyusunan Temuan dan Rekomendasi │
│ Menghasilkan laporan audit                   │
└──────────────────────┬───────────────────────┘
                       │
                       ▼
┌──────────────────────────────────────────────┐
│ LANGKAH 5: Penyajian Hasil                   │
│ Laporan temuan dan usulan perbaikan          │
└──────────────────────────────────────────────┘
```

#### Karakteristik Workflow

1. Urutan proses ditentukan oleh pengembang.
2. Setiap tahapan memiliki tanggung jawab dan keluaran yang jelas.
3. Kondisi percabangan dan pengulangan dapat ditentukan melalui aturan program.
4. Hasil validasi dapat digunakan untuk menentukan apakah proses dilanjutkan, diulang, atau dihentikan.
5. Pengujian lebih mudah dilakukan karena alur eksekusi dapat dirancang dan diuji secara terstruktur.

Workflow tidak berarti seluruh proses harus berjalan lurus tanpa pengulangan. Pengembang tetap dapat membuat mekanisme retry dan validasi ulang. Perbedaannya adalah keputusan alur tersebut telah ditentukan melalui aturan program, bukan dipilih secara dinamis oleh model AI.

### 2.2 Bentuk B: Agent Otonom (*ReAct-Based Agent*)

Agent merupakan pendekatan ketika model AI dapat menentukan tindakan berikutnya berdasarkan konteks, instruksi, dan hasil observasi dari tindakan sebelumnya.

Pada studi kasus ADAPt, agent dirancang untuk membantu proses diagnosis dan perbaikan Activity Diagram melalui siklus ReAct.

ReAct merupakan pendekatan yang menggabungkan proses penalaran yang dinyatakan model dengan tindakan melalui tool dan pengamatan terhadap hasil tindakan tersebut.

#### Tool yang Diusulkan

Tool berikut merupakan rancangan untuk pengembangan agent ADAPt, bukan pernyataan bahwa seluruh tool telah tersedia dan terintegrasi pada implementasi saat ini.

| Nama Tool | Fungsi | Keluaran yang Diharapkan |
|---|---|---|
| `validate_uml_graph` | Memeriksa struktur graf Activity Diagram | Status validasi dan daftar pelanggaran |
| `retrieve_uml_rules` | Mengambil aturan UML yang relevan dengan temuan | Potongan referensi dan metadata sumber |
| `modify_diagram_element` | Mengusulkan atau menerapkan perubahan pada salinan struktur diagram | Struktur diagram hasil perubahan |
| `inspect_edge_connectivity` | Memeriksa hubungan dan keterhubungan antar-node | Informasi hubungan node dan edge |

Tool validasi dan pemeriksaan hubungan graf sebaiknya menggunakan kode backend deterministik. Model AI berperan dalam menentukan tindakan yang diperlukan, memahami temuan, dan menyusun usulan perbaikan berdasarkan hasil tool.

#### Diagram Siklus ReAct

```text
┌──────────────────────────────────────────────┐
│ INPUT: Tugas Diagnosis dan Perbaikan Diagram │
└──────────────────────┬───────────────────────┘
                       │
                       ▼
┌──────────────────────────────────────────────┐
│ STATE AWAL                                   │
│ Iterasi = 0                                  │
│ Batas Iterasi = 3 (Rancangan Awal)           │
└──────────────────────┬───────────────────────┘
                       │
                       ▼
              ┌──────────────────┐
              │ 1. REASON        │
              │ Menentukan       │
              │ tindakan berikut │
              └────────┬─────────┘
                       │
                       ▼
              ┌──────────────────┐
              │ 2. ACT           │
              │ Meminta tool     │
              │ dijalankan       │
              └────────┬─────────┘
                       │
                       ▼
              ┌──────────────────┐
              │ 3. OBSERVE       │
              │ Menerima hasil   │
              │ pemanggilan tool │
              └────────┬─────────┘
                       │
                       ▼
              ┌──────────────────┐
              │ 4. EVALUATE      │
              │ Memeriksa hasil  │
              │ dan kondisi stop │
              └────────┬─────────┘
                       │
                       ▼
              ┌────────────────────────┐
              │ Apakah hasil valid dan │
              │ memenuhi kriteria?     │
              └───────────┬────────────┘
                          │
               ┌──────────┴──────────┐
               │                     │
              YA                    TIDAK
               │                     │
               ▼                     ▼
     ┌──────────────────┐  ┌────────────────────┐
     │ Hasil diteruskan │  │ Iterasi < 3 dan   │
     │ untuk pemeriksaan│  │ masih bisa dicoba?│
     └────────┬─────────┘  └─────────┬──────────┘
              │                      │
              │              ┌───────┴────────┐
              │              │                │
              │             YA               TIDAK
              │              │                │
              │              ▼                ▼
              │       Kembali ke REASON  Hentikan proses
              │                          dan laporkan
              │                          kegagalan/
              │                          klarifikasi
              ▼
┌──────────────────────────────────────────────┐
│ OUTPUT: Draf Hasil Audit/Perbaikan           │
│ dengan Status Validasi dan Bukti Pemeriksaan │
└──────────────────────────────────────────────┘
```

#### Karakteristik Agent

1. Model dapat memilih tool berdasarkan hasil observasi sebelumnya.
2. Jumlah tindakan dapat berbeda sesuai tingkat kompleksitas tugas.
3. Hasil pemanggilan tool dapat memengaruhi tindakan berikutnya.
4. Agent dapat mencoba strategi perbaikan alternatif apabila hasil sebelumnya belum memenuhi kriteria.
5. Proses harus memiliki batas iterasi, aturan penghentian, dan pengamanan agar tidak melakukan tindakan berulang tanpa tujuan.

Tahap *Evaluate* pada diagram merupakan mekanisme evaluasi dan kontrol yang dirancang untuk sistem. Tahap ini tidak harus dipahami sebagai komponen baku yang selalu terpisah dalam setiap implementasi ReAct.

---

## 3. Matriks Perbandingan Workflow dan Agent

Perbandingan dilakukan berdasarkan lima dimensi yang relevan dengan pengembangan ADAPt.

| Dimensi Evaluasi | Workflow | Agent | Analisis pada ADAPt |
|---|---|---|---|
| 1. Predictability | Urutan kontrol ditentukan oleh pengembang sehingga lebih mudah diprediksi | Urutan tindakan dan jumlah pemanggilan tool dapat berubah sesuai hasil observasi | Workflow lebih sesuai untuk proses validasi dan pembentukan XML, sedangkan agent dapat digunakan untuk diagnosis yang memerlukan keputusan adaptif |
| 2. Biaya Token dan Inferensi | Dapat lebih hemat jika hanya membutuhkan sedikit pemanggilan LLM | Dapat membutuhkan lebih banyak pemanggilan LLM karena adanya beberapa siklus tindakan dan observasi | Agent berpotensi memiliki biaya lebih tinggi karena konteks dan jumlah inferensi dapat bertambah |
| 3. Testability | Lebih mudah diuji melalui unit testing dan integration testing dengan alur yang terstruktur | Memerlukan pengujian tambahan terhadap pemilihan tool, urutan tindakan, hasil observasi, dan kondisi penghentian | Pengujian agent perlu dilengkapi dengan pencatatan trace agar kesalahan dapat ditelusuri |
| 4. Failure Handling | Mengikuti jalur kegagalan, retry, atau fallback yang ditentukan pengembang | Dapat memilih tindakan alternatif berdasarkan hasil tool | Agent berpotensi lebih adaptif, tetapi tetap dapat salah memilih tindakan atau mengulang proses |
| 5. Kualitas Hasil | Kualitas bergantung pada aturan, validasi, prompt, dan kemampuan model yang digunakan | Dapat memperbaiki hasil secara bertahap melalui observasi dan validasi ulang | Agent dapat membantu meningkatkan kualitas hasil, tetapi tidak menjamin seluruh kesalahan semantik dapat ditemukan |

### 3.1 Analisis Perbandingan

Berdasarkan kelima dimensi tersebut, workflow dan agent memiliki keunggulan yang berbeda.

Workflow lebih sesuai untuk pekerjaan yang memiliki aturan tetap dan hasil yang dapat diperiksa secara deterministik. Dalam ADAPt, proses validasi struktur, pengaturan tata letak, dan pembentukan XML lebih tepat dikerjakan melalui workflow dan komponen backend.

Sementara itu, agent lebih sesuai untuk pekerjaan yang membutuhkan pemilihan tindakan berdasarkan hasil pemeriksaan sebelumnya. Contohnya adalah menganalisis beberapa temuan Auditor, menentukan referensi yang perlu dicari, serta menyusun usulan perbaikan secara bertahap.

Meskipun demikian, agent tidak otomatis lebih baik daripada workflow. Penggunaan agent menambah kompleksitas pengujian, potensi kesalahan pemanggilan tool, biaya inferensi, dan waktu eksekusi.

---

## 4. Keputusan Arsitektur yang Dipilih dan Trade-Off

### 4.1 Arsitektur yang Dipilih: Hybrid Workflow dengan Sub-rutin Agentic Terkendali

Berdasarkan analisis di atas, rancangan yang dipilih untuk pengembangan ADAPt adalah arsitektur hybrid.

Arsitektur ini mempertahankan workflow sebagai alur utama, sementara kemampuan agent digunakan secara terbatas pada pekerjaan yang membutuhkan keputusan adaptif.

Pertimbangan pemilihan arsitektur tersebut adalah:

1. Proses utama ADAPt memiliki tahapan yang jelas dan dapat dikerjakan oleh komponen deterministik.
2. Pemeriksaan struktur UML membutuhkan hasil yang konsisten dan dapat ditelusuri.
3. Analisis kesalahan dan penyusunan rekomendasi terkadang membutuhkan pemahaman konteks serta pencarian referensi.
4. Perbaikan diagram dapat membutuhkan beberapa kali pemeriksaan agar perubahan tidak menimbulkan kesalahan baru.
5. Penggunaan agent secara terbatas dapat mengurangi risiko biaya dan kompleksitas dibandingkan menjadikan seluruh sistem sebagai agent otonom.

### 4.2 Rancangan Alur Hybrid

```text
┌─────────────────────────────────────────────┐
│ INPUT: Diagram + Narasi + Referensi         │
└──────────────────────┬──────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────┐
│ WORKFLOW UTAMA                              │
│ Pemeriksaan Input dan Analisis Awal         │
└──────────────────────┬──────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────┐
│ VALIDASI BACKEND                            │
│ Pemeriksaan Struktur dan Aturan UML         │
└──────────────────────┬──────────────────────┘
                       │
                       ▼
              ┌──────────────────┐
              │ Hasil Pemeriksaan│
              │ Sudah Memadai?   │
              └────────┬─────────┘
                       │
              ┌────────┴─────────┐
              │                  │
             YA                TIDAK
              │                  │
              ▼                  ▼
      ┌───────────────┐  ┌─────────────────────┐
      │ Laporan Audit │  │ SUB-RUTIN AGENTIC   │
      │ atau Hasil    │  │ Diagnosis Lanjutan  │
      └───────┬───────┘  │ dan Usulan Perbaikan│
              │          └──────────┬──────────┘
              │                     │
              │                     ▼
              │          ┌─────────────────────┐
              │          │ Grounding Referensi │
              │          │ dan Usulan Perbaikan│
              │          └──────────┬──────────┘
              │                     │
              │                     ▼
              │          ┌─────────────────────┐
              │          │ Validasi Ulang oleh │
              │          │ Backend             │
              │          └──────────┬──────────┘
              │                     │
              │              ┌──────┴──────┐
              │              │             │
              │            VALID       BELUM VALID
              │              │             │
              │              ▼             ▼
              │          Hasil Draf    Cek Batas
              │          Perbaikan     Iterasi
              │              │             │
              └──────────────┴─────────────┘
                             │
                             ▼
┌─────────────────────────────────────────────┐
│ OUTPUT: Hasil Audit dan Draf Perbaikan      │
│ untuk Diperiksa dan Disetujui Pengguna      │
└─────────────────────────────────────────────┘
```

### 4.3 Batasan Sub-rutin Agentic

Agar agent tidak bertindak tanpa kendali, rancangan ini menetapkan batasan berikut:

| Batasan | Ketentuan |
|---|---|
| Batas iterasi | Maksimal 3 iterasi sebagai nilai awal yang akan dievaluasi |
| Dasar perbaikan | Temuan validator, narasi pengguna, dan referensi yang relevan |
| Pemeriksaan ulang | Setiap perubahan harus melewati validasi backend |
| Penghentian | Proses dihentikan apabila hasil valid, batas iterasi tercapai, atau terjadi kegagalan teknis |
| Ketidakcukupan informasi | Agent harus meminta klarifikasi atau menyatakan bukti tidak mencukupi |
| Perlindungan berkas | Perbaikan dilakukan pada salinan atau draf, bukan menimpa berkas asli tanpa persetujuan |
| Persetujuan pengguna | Pengguna tetap memeriksa dan menentukan apakah hasil perbaikan diterima |

Status hasil juga harus dibedakan:

- `success`: proses berhasil diselesaikan dan pemeriksaan yang ditentukan telah terpenuhi.
- `needs_clarification`: sistem membutuhkan informasi tambahan dari pengguna.
- `failed`: proses gagal secara teknis atau tidak dapat diselesaikan dalam batas yang ditentukan.

Status `success` tidak berarti diagram telah terbukti benar secara keseluruhan. Status tersebut hanya menyatakan bahwa proses dan pemeriksaan yang ditetapkan telah berhasil dijalankan.

### 4.4 Trade-Off yang Diterima

Pemilihan arsitektur hybrid memiliki beberapa konsekuensi.

**1. Biaya Inferensi**

Penggunaan agent dapat meningkatkan jumlah pemanggilan model dan konsumsi token. Oleh karena itu, agent hanya digunakan apabila pekerjaan membutuhkan analisis lanjutan atau perbaikan adaptif.

**2. Latensi**

Proses yang memerlukan beberapa siklus inferensi dapat membutuhkan waktu lebih lama dibandingkan proses satu kali pemanggilan model.

**3. Kompleksitas Pengembangan**

Pengembang perlu menangani pengelolaan state, pemanggilan tool, validasi hasil, pencatatan trace, dan kondisi penghentian.

**4. Pengendalian Hasil**

Meskipun agent dapat menyusun perbaikan, hasilnya tetap perlu dibandingkan dengan narasi dan diperiksa menggunakan validator serta persetujuan pengguna.

Dengan demikian, tambahan kompleksitas agent diterima hanya apabila manfaatnya terhadap proses diagnosis dan perbaikan dapat dibuktikan melalui pengujian.

---

## 5. Komponen ADAPt yang Tetap Menggunakan Workflow

Tidak semua komponen ADAPt perlu dijadikan agent. Komponen yang memiliki aturan jelas dan dapat dijalankan secara deterministik sebaiknya tetap menggunakan kode backend.

| Komponen | Pendekatan | Alasan |
|---|---|---|
| Validasi Struktur UML (`UmlValidatorService.php`) | Workflow / kode deterministik | Pemeriksaan struktur node, edge, guard, dan hubungan diagram dapat dinyatakan melalui aturan program |
| Pengaturan Layout (Dagre) | Workflow / algoritma deterministik | Perhitungan posisi node dan edge lebih sesuai dilakukan oleh algoritma tata letak graf |
| XML Builder | Workflow / kode deterministik | Pembentukan XML harus mengikuti struktur dan format yang dapat diperiksa |
| XML Parser dan Validator | Workflow / kode deterministik | Memeriksa apakah XML dapat dibaca dan memiliki struktur yang sesuai |
| Penyimpanan State dan Riwayat | Workflow / database | Status proses dan riwayat audit perlu disimpan secara konsisten |
| Analisis Narasi dan Gambar | AI multimodal | Membutuhkan pemahaman bahasa dan informasi visual |
| Pengambilan Referensi | Rancangan Document Retriever / RAG | Direncanakan untuk menyediakan sumber aturan bagi pemeriksaan. Implementasi kode saat ini masih berupa katalog aturan statis dan pencocokan pola/kata kunci; vector retrieval dan integrasi dinamis ke Auditor belum terverifikasi. |
| Pemilihan Tindakan Perbaikan | Agent (rancangan lanjutan) | Dapat menentukan tindakan berdasarkan temuan dan hasil observasi sebelumnya |

### 5.1 Alasan Mempertahankan Komponen Deterministik

**A. Validasi Struktur UML**

Pemeriksaan seperti node yang tidak terhubung, hubungan edge yang tidak sesuai, atau guard condition yang belum lengkap dapat diperiksa melalui aturan backend.

Penggunaan model AI untuk menggantikan seluruh validasi tersebut berpotensi menimbulkan hasil yang tidak konsisten. Oleh karena itu, validator tetap menjadi komponen utama untuk memeriksa aturan yang telah didefinisikan.

**B. Pengaturan Layout**

Dagre digunakan untuk membantu menentukan posisi node dan hubungan antaraktivitas. Perhitungan koordinat dan tata letak tidak perlu diserahkan kepada agent karena dapat dilakukan menggunakan algoritma graf.

**C. Pembentukan XML**

XML diagrams.net sebaiknya dibentuk menggunakan builder atau template backend agar struktur berkas lebih konsisten. Model AI tidak perlu menghasilkan koordinat dan seluruh XML secara bebas.

**D. Penyimpanan State**

Status proses, hasil audit, dan riwayat perubahan sebaiknya dikelola melalui database. Penyimpanan tersebut memungkinkan sistem menelusuri proses tanpa bergantung sepenuhnya pada riwayat percakapan model.

Perlu diperhatikan bahwa loop pada Activity Diagram merupakan struktur yang dapat digunakan secara sah. Validator tidak boleh menganggap semua siklus graf sebagai kesalahan. Pemeriksaan harus mempertimbangkan konteks dan aturan UML yang relevan.

---

## 6. Tantangan Wajib: Analisis Perbandingan Biaya Workflow dan Agent

### 6.1 Tujuan Perhitungan

Tantangan ini bertujuan membandingkan potensi konsumsi token dan biaya antara workflow satu kali pemanggilan model dengan rancangan agent yang menggunakan beberapa siklus ReAct.

Perhitungan dilakukan menggunakan asumsi token untuk simulasi arsitektur, bukan menggunakan klaim bahwa jumlah token tersebut sudah menjadi hasil pengukuran aktual ADAPt.

### 6.2 Asumsi Simulasi

Untuk menjaga perbandingan tetap konsisten, digunakan asumsi berikut:

- Jumlah permintaan: 100 permintaan.
- Workflow: satu kali pemanggilan model untuk setiap permintaan.
- Agent: tiga kali pemanggilan model untuk setiap permintaan.
- Token dihitung sebagai total input dan output dari seluruh pemanggilan model.
- Pemanggilan validator, Dagre, XML builder, dan database tidak dihitung sebagai token LLM.
- Tarif berikut merupakan **tarif ilustratif**, bukan tarif resmi model tertentu dan bukan bukti tagihan aktual.

| Parameter | Workflow | Agent |
|---|---:|---:|
| Input per permintaan | 450 token | 2.650 token |
| Output per permintaan | 250 token | 570 token |
| Jumlah pemanggilan model | 1 kali | 3 kali |
| Jumlah permintaan | 100 | 100 |

### 6.3 Rumus Perhitungan

Biaya penggunaan model dihitung menggunakan rumus:

```text
Biaya Input =
(Token Input / 1.000.000) × Tarif Input

Biaya Output =
(Token Output / 1.000.000) × Tarif Output

Total Biaya =
Biaya Input + Biaya Output

Biaya 100 Permintaan =
Total Biaya per Permintaan × 100
```

Untuk contoh simulasi, digunakan tarif ilustratif:

- Tarif input: USD 0,075 per satu juta token.
- Tarif output: USD 0,30 per satu juta token.
- Asumsi kurs: USD 1 = Rp16.000.

Tarif tersebut hanya digunakan untuk menunjukkan cara perhitungan dan tidak boleh dianggap sebagai harga model API yang sedang digunakan.

### 6.4 Skenario 1: Workflow

Asumsi konsumsi setiap permintaan:

- Input: 450 token.
- Output: 250 token.

Perhitungan:

```text
Biaya Input =
(450 / 1.000.000) × USD 0,075
= USD 0,00003375

Biaya Output =
(250 / 1.000.000) × USD 0,30
= USD 0,000075

Total Biaya per Permintaan =
USD 0,00003375 + USD 0,000075
= USD 0,00010875

Biaya 100 Permintaan =
100 × USD 0,00010875
= USD 0,010875

Dalam Rupiah =
USD 0,010875 × Rp16.000
= Rp174
```

### 6.5 Skenario 2: Agent dengan Tiga Siklus ReAct

Asumsi konsumsi setiap permintaan:

| Siklus | Aktivitas | Input | Output |
|---|---|---:|---:|
| 1 | Diagnosis awal dan pemanggilan validator | 500 | 120 |
| 2 | Pemeriksaan referensi dan usulan perbaikan | 850 | 150 |
| 3 | Validasi ulang dan penyusunan hasil | 1.300 | 300 |
| **Total** | | **2.650** | **570** |

Perhitungan:

```text
Biaya Input =
(2.650 / 1.000.000) × USD 0,075
= USD 0,00019875

Biaya Output =
(570 / 1.000.000) × USD 0,30
= USD 0,000171

Total Biaya per Permintaan =
USD 0,00019875 + USD 0,000171
= USD 0,00036975

Biaya 100 Permintaan =
100 × USD 0,00036975
= USD 0,036975

Dalam Rupiah =
USD 0,036975 × Rp16.000
= Rp591,60
```

### 6.6 Hasil Perbandingan

| Parameter | Workflow | Agent |
|---|---:|---:|
| Total input 100 permintaan | 45.000 token | 265.000 token |
| Total output 100 permintaan | 25.000 token | 57.000 token |
| Biaya simulasi | Rp174,00 | Rp591,60 |
| Rasio biaya | 1 kali | Sekitar 3,4 kali |

Berdasarkan asumsi simulasi tersebut, agent membutuhkan biaya sekitar 3,4 kali lebih besar dibandingkan workflow.

Selisih biaya simulasi:

```text
Rp591,60 - Rp174,00 = Rp417,60
```

Perbedaan tersebut terjadi karena rancangan agent menggunakan beberapa kali pemanggilan model dan membawa konteks dari hasil tindakan sebelumnya.

### 6.7 Analisis Hasil

Hasil simulasi menunjukkan bahwa penggunaan agent memiliki potensi biaya inferensi yang lebih tinggi dibandingkan workflow. Akan tetapi, biaya yang lebih besar belum tentu menghasilkan kualitas yang lebih baik.

Manfaat agent perlu dibuktikan melalui pengujian, misalnya:

1. Jumlah kesalahan yang berhasil ditemukan.
2. Jumlah rekomendasi yang sesuai dengan referensi.
3. Jumlah perbaikan yang berhasil melewati validasi ulang.
4. Jumlah iterasi yang dibutuhkan.
5. Waktu penyelesaian proses.
6. Jumlah kesalahan baru yang muncul setelah perbaikan.

Dengan demikian, keputusan penggunaan agent tidak hanya didasarkan pada biaya, tetapi juga pada peningkatan kualitas dan efektivitas proses.

**Catatan:** Untuk menghitung biaya aktual ADAPt, diperlukan model ID yang benar-benar digunakan, jumlah token input dan output dari log pemakaian, tarif resmi model pada periode penggunaan, serta informasi tingkat layanan atau free tier. Model Gemini 1.5 Flash yang tercantum dalam catatan lama tidak dapat digunakan sebagai acuan API aktif pada November 2026 karena model tersebut telah dihentikan. Angka dalam bagian ini tetap merupakan simulasi, bukan laporan tagihan atau pengukuran aktual.

---

## 7. Rencana Pengujian dan Evaluasi Arsitektur

Agar keputusan penggunaan workflow dan agent dapat dipertanggungjawabkan, rancangan ini perlu diuji melalui beberapa skenario.

| No. | Skenario Pengujian | Tujuan | Hasil yang Diharapkan |
|---|---|---|---|
| 1 | Diagram sederhana dengan satu alur aktivitas | Memeriksa kemampuan menyelesaikan tugas sederhana | Proses selesai tanpa tindakan berulang yang tidak diperlukan |
| 2 | Diagram dengan Decision Node tanpa guard condition | Memeriksa kemampuan menemukan kesalahan percabangan | Validator mengidentifikasi masalah dan agent dapat mengusulkan perbaikan yang relevan |
| 3 | Diagram dengan Fork dan Join | Memeriksa hubungan aktivitas paralel | Hubungan Fork dan Join diperiksa sesuai aturan UML |
| 4 | Diagram dengan node terisolasi | Memeriksa kemampuan diagnosis struktur | Node yang tidak terhubung dapat ditemukan |
| 5 | Referensi tidak mencukupi | Memeriksa kemampuan grounding dan abstention | Sistem menyatakan bukti belum mencukupi dan tidak mengarang aturan |
| 6 | Perbaikan tidak berhasil setelah batas iterasi | Memeriksa kondisi penghentian | Sistem berhenti dan memberikan status kegagalan atau kebutuhan klarifikasi |

### 7.1 Metrik Evaluasi

Pengujian dapat menggunakan metrik berikut:

| Metrik | Keterangan |
|---|---|
| Detection Rate | Proporsi kesalahan yang berhasil ditemukan sistem |
| Repair Success Rate | Proporsi usulan perbaikan yang berhasil melewati validasi ulang |
| Grounding Accuracy | Ketepatan referensi yang digunakan untuk mendukung temuan |
| Iteration Count | Jumlah siklus yang dibutuhkan untuk menyelesaikan tugas |
| Token Consumption | Jumlah token input dan output yang digunakan |
| Execution Time | Waktu yang diperlukan dari awal hingga hasil akhir |
| False Positive | Temuan kesalahan yang sebenarnya bukan pelanggaran terhadap aturan yang diperiksa |

Metrik tersebut merupakan rencana evaluasi. Nilai hasil pengujian baru dapat diisi setelah skenario benar-benar dijalankan dan bukti hasilnya dicatat.

---

## 8. Kesimpulan

Berdasarkan analisis perbandingan, workflow dan agent memiliki karakteristik yang berbeda dan tidak harus digunakan secara terpisah dalam pengembangan ADAPt.

Workflow lebih sesuai untuk proses yang membutuhkan urutan tetap, validasi deterministik, dan keluaran yang konsisten. Komponen seperti validator UML, Dagre, XML builder, XML parser, serta penyimpanan state tetap lebih tepat dijalankan melalui kode backend.

Sementara itu, agent dapat digunakan untuk pekerjaan yang membutuhkan pemilihan tindakan berdasarkan hasil observasi, seperti diagnosis lanjutan, pencarian referensi, dan penyusunan usulan perbaikan secara iteratif.

Oleh karena itu, arsitektur hybrid dipilih sebagai rancangan pengembangan ADAPt. Workflow tetap menjadi alur utama, sedangkan agent digunakan secara terbatas dengan batas iterasi, validasi backend, pencatatan proses, dan persetujuan pengguna.

Rancangan ini diharapkan dapat memberikan keseimbangan antara keterkendalian sistem, fleksibilitas analisis AI, efisiensi biaya, dan kualitas hasil. Namun, efektivitas rancangan tersebut tetap perlu dibuktikan melalui pengujian terhadap skenario yang telah ditentukan.

---

