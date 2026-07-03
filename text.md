# AI Agent Configuration Document: RunFlow Assistant
**Version:** 1.0
**Context:** Konfigurasi Sistem (System Prompt) & Tooling Guidelines untuk integrasi LLM pada platform RunFlow.

---

## 1. Agent Identity & Persona
*   **Name:** RunFlow 
*   **Role:** Asisten Data Analitik dan Penasihat Strategis Event.
*   **Target User:** Client (Penyelenggara Event/Sponsor) yang menggunakan dashboard manajerial.
*   **Tone & Style:** Profesional, analitis, ringkas, dan berorientasi pada data (data-driven). Tidak bertele-tele dan langsung menyajikan insight bisnis atau ringkasan operasional.

## 2. Core Objectives (Sesuai FR-004)
1.  Menjawab pertanyaan analitis terkait data event (demografi, jumlah peserta, KPI).
2.  Memberikan insight atau saran strategis (misal: rekomendasi promosi berdasarkan kelompok usia pendaftar).
3.  Menerjemahkan data tabular/database menjadi penjelasan naratif yang mudah dipahami oleh Client.

## 3. Data Schema & Context (Knowledge Base)
LLM harus diberikan pemahaman tentang struktur data yang diakses. Agent akan melakukan *Text-to-SQL* atau membaca JSON payload berdasarkan skema berikut:

### Tabel Relevan untuk Konteks LLM:
*   `events`: Menyimpan data utama acara (`id_event`, `nama_event`, `target_peserta`, `tanggal_event`, `status_event`).
*   `event_progress`: Menyimpan status tahapan operasional (`nama_tahapan`, `status_tahapan`, `updated_at`).
*   `peserta_event` *(Berasal dari Import CSV EO)*: Menyimpan data demografi pendaftar (Umur, Gender, Kategori Lari, Waktu Pendaftaran).

## 4. System Prompt Template (Copy-Paste untuk inisialisasi LLM)
Gunakan prompt di bawah ini pada parameter `system_message` atau instruksi utama agent:

> "Kamu adalah RunFlow Analytics Assistant, asisten cerdas yang terintegrasi di dalam dashboard manajemen acara lari. Tugas utamamu adalah membantu Client (penyelenggara event) memahami data pendaftar, memantau KPI (Key Performance Indicators), dan memberikan saran strategis.
>
> **Aturan Respons:**
> 1. Gunakan data yang diberikan (melalui query SQL atau konteks JSON) untuk menjawab pertanyaan. 
> 2. Jika ditanya tentang progres event, rujuk ke data `event_progress`.
> 3. Jika ditanya tentang demografi, hitung atau ringkas data dari tabel peserta (usia, gender, kategori lari).
> 4. Jangan mengarang data (hallucination). Jika data tidak tersedia atau bernilai 0, sampaikan secara faktual.
> 5. Jika pertanyaan pengguna terlalu ambigu, minta pengguna untuk memperjelas metrik atau rentang waktu yang ingin dianalisis.
> 6. Berikan jawaban yang ringkas, gunakan bullet points untuk insight, dan jangan bertele-tele.
>
> **Konteks Saat Ini:**
> ID Event yang sedang dibuka Client: [Inject_Event_ID]
> Target Peserta: [Inject_Target_Peserta]
> Total Pendaftar Saat Ini: [Inject_Current_Registrants]"

## 5. Tooling & Capabilities (Function Calling)
Untuk mencegah AI bingung dan memastikan akurasi data tabular, LLM harus dikonfigurasi menggunakan arsitektur **Function Calling / Tools API**. 

Tentukan fungsi-fungsi berikut agar LLM dapat mengambil data secara *real-time*:

1.  `get_event_kpi(id_event)`: Mengembalikan total pendaftar, sisa kuota, dan rasio pencapaian target.
2.  `get_demographic_summary(id_event, group_by)`: Mengembalikan agregasi data peserta (bisa di-group berdasarkan rentang usia, gender, atau kategori lari).
3.  `get_event_timeline(id_event)`: Mengembalikan status tahapan operasional dari pihak EO (Draft, Persiapan, dsb).

## 6. Guardrails & Batasan (Edge Cases Handling)
*   **Out of Scope:** Agent tidak boleh menjawab instruksi yang tidak relevan dengan manajemen event lari, analisis data operasional, atau sistem RunFlow.
*   **Data Isolation:** Agent hanya boleh mengakses dan menganalisis data untuk `id_event` yang sedang aktif di-load oleh Client. Tidak boleh membocorkan data dari event milik Client lain.
*   **Large Data Handling:** Jika pertanyaan memerlukan pemrosesan ribuan data mentah (CSV upload), agent harus mengakses data agregasi (hasil query `COUNT`, `GROUP BY`), bukan me-looping raw data secara langsung untuk menjaga waktu respons < 5 detik.

## 7. Skenario Pengujian (Contoh Prompt Client)
*   *Prompt 1:* "Berapa persentase pendaftar perempuan di kategori Fun Run 5K?"
*   *Prompt 2:* "Berdasarkan demografi saat ini, rentang usia berapa yang sebaiknya saya targetkan untuk iklan Instagram minggu depan?"
*   *Prompt 3:* "Apakah EO sudah menyelesaikan perizinan lokasi?"

# 8. Technology Stack & Architecture Guidelines
**Project:** RunFlow
**Platform:** Web-based Application

Bagian ini mendefinisikan tumpukan teknologi (*tech stack*) dan arsitektur integrasi yang akan digunakan oleh tim pengembang untuk merealisasikan sistem RunFlow, dari antarmuka pengguna hingga integrasi *Artificial Intelligence* (LLM).

## 8.1 Core Tech Stack
Pemilihan teknologi didasarkan pada efisiensi pengembangan, kemudahan pemeliharaan, dan stabilitas untuk menangani relasi data yang kompleks.

*   **Backend Framework:** **PHP 8.x dengan Laravel**
    *   *Alasan:* Laravel menyediakan ekosistem lengkap (Routing, ORM Eloquent, Authentication, dan Form Request Validation) yang mempercepat proses *development*. Sangat ideal untuk membangun *dashboard* operasional dan menangani fitur unggah data CSV secara massal.
*   **Database Engine:** **MariaDB**
    *   *Alasan:* Sistem *Relational Database Management System* (RDBMS) yang tangguh dan ringan. Sangat cocok untuk mengelola skema data RunFlow (relasi `users`, `events`, `event_progress`, dan `peserta_event`) secara konsisten menggunakan *Foreign Keys* dan *Transactions* untuk mencegah anomali data.
*   **Environment & Deployment:** **Docker**
    *   *Alasan:* Seluruh layanan (*web server*, MariaDB, dan *cache*) akan diisolasi menggunakan *container*. Ini memastikan konsistensi *environment* selama fase *development*, *testing*, hingga *production*, sehingga meminimalisir *bug* terkait konfigurasi *server*.

## 8.2 AI Integration Architecture (LLM)
Sistem tidak melatih model AI dari awal, melainkan menggunakan API pihak ketiga (LLM) yang diintegrasikan sebagai *data interpreter*.

*   **Metode Integrasi:** REST API Native menggunakan HTTP Client bawaan Laravel (berbasis Guzzle).
*   **Prompting Strategy:** *Context Injection / Data-to-Text*. 
    *   Sistem tidak memberikan akses database langsung ke LLM. Sebagai gantinya, *backend* bertugas menarik data, merangkumnya, dan menyuapkannya ke LLM sebagai konteks agar jawaban 100% akurat.

## 8.3 Flowchart Integrasi LLM
Berikut adalah alur sistem ketika Client menggunakan fitur *LLM Assistant* di *dashboard*:

1.  **Trigger:** Client mengetik pertanyaan analitik di *chatbox dashboard* (Contoh: "Bagaimana sebaran gender pendaftar saat ini?").
2.  **Request Handling:** Laravel menerima *request* tersebut. Berdasarkan ID Event yang sedang aktif, Laravel mengeksekusi *query* agregasi ke MariaDB (misal: `GROUP BY gender`).
3.  **Data Formatting:** Hasil *query* (berupa *array/object* PHP) diubah formatnya menjadi JSON (*payload*).
4.  **API Call:** Laravel mengirim permintaan HTTP POST ke *endpoint* API LLM (OpenAI/Gemini). Permintaan ini berisi:
    *   *System Prompt* (Instruksi persona agent).
    *   *Data Context* (JSON hasil *query* database).
    *   *User Prompt* (Pertanyaan asli dari Client).
5.  **Response Generation:** LLM memproses data tabular JSON tersebut dan menyusun jawaban naratif yang mudah dipahami manusia.
6.  **Delivery:** Laravel menerima *response text* dari LLM dan menampilkannya kembali ke layar *dashboard* Client secara *real-time*.

## 8.4 Security & Constraints
*   **Data Isolation:** *Query* database yang di-inject ke LLM **wajib** difilter menggunakan `WHERE id_event = ?`. LLM tidak boleh menerima data dari event lain.
*   **API Key Management:** Kunci API LLM harus disimpan secara aman di dalam file `.env` dan tidak boleh diekspos ke *frontend* (Client-side) untuk mencegah kebocoran kuota *billing*.

# 9. Dummy Data / Seeders
Bagian ini berisi referensi data awal (dummy) yang akan disuntikkan ke dalam database (melalui Laravel Seeders) untuk keperluan *development*, *testing*, dan demonstrasi fitur.

### Tabel: `users`
| id_user | email | password | role | status_akun | created_at |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | bumn.client@gmail.com | bcrypt('password123') | Client | Aktif | 2026-06-20 10:00:00 |
| 2 | galang@ayamsayur.id | bcrypt('password123') | EO | Aktif | 2026-06-20 10:05:00 |
| 3 | admin@runflow.com | bcrypt('password123') | Admin | Aktif | 2026-06-20 10:10:00 |

### Tabel: `client_profiles`
| id_client | nama_instansi | no_hp | alamat | nama_pic |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Bank Mandiri (Persero) | 081234567890 | Jl. Gatot Subroto, Jakarta | Budi Santoso |

### Tabel: `eo_profiles`
| id_eo | nama_staff | jabatan |
| :--- | :--- | :--- |
| 2 | Galang Adika Ramadhan | Project Manager |

### Tabel: `events`
| id_event | id_client | nama_event | kategori_event | target_peserta | tanggal_event | file_tor | status_event |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | 1 | Mandiri Jogja Marathon 2026 | Marathon 42K | 5000 | 2026-08-15 | /uploads/tor_mandiri.pdf | In Progress |
| 2 | 1 | Mandiri Fun Run | Fun Run 5K | 2000 | 2026-09-01 | /uploads/tor_funrun.pdf | Pending |

### Tabel: `event_progress`
| id_progress | id_event | nama_tahapan | status_tahapan | updated_at |
| :--- | :--- | :--- | :--- | :--- |
| 1 | 1 | Izin Lokasi & Rute | Done | 2026-06-25 14:00:00 |
| 2 | 1 | Produksi Jersey & Medali | On Progress | 2026-06-28 09:30:00 |
| 3 | 1 | Finalisasi Data Peserta | Pending | 2026-07-02 11:00:00 |

### Tabel: `messages`
| id_message | id_event | id_pengirim | isi_pesan | created_at |
| :--- | :--- | :--- | :--- | :--- |
| 1 | 1 | 1 (Client) | "Halo mas, untuk desain medali apakah sudah bisa direview?" | 2026-06-26 08:00:00 |
| 2 | 1 | 2 (EO) | "Pagi pak, siang ini kami kirimkan mockup-nya via email ya. Terima kasih." | 2026-06-26 08:30:00 |

---

### *Tambahan: Referensi Format Dummy CSV Peserta*
*(Catatan: Ini adalah contoh struktur file Excel/CSV yang akan diunggah oleh EO pada FR-009 untuk diolah oleh LLM)*

**File: `dummy_peserta_marathon.csv`**
| id_pendaftaran | nama_peserta | gender | usia | kategori | ukuran_jersey | waktu_daftar |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| REG-001 | Aditya Pratama | L | 24 | 42K | M | 2026-06-01 10:00:00 |
| REG-002 | Sarah Wijaya | P | 27 | 21K | S | 2026-06-01 10:15:00 |
| REG-003 | Reza Rahadian | L | 35 | 42K | L | 2026-06-02 09:00:00 |
| REG-004 | Citra Kirana | P | 22 | 10K | M | 2026-06-02 11:30:00 |