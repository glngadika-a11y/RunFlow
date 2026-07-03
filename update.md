## Revisi 1: Penghapusan Role Admin & Pembaruan Antarmuka
**Berlaku untuk PRD v2.1**
**Keputusan:** Role Admin dihapus sepenuhnya untuk menyederhanakan arsitektur sistem sebagai *internal tool* tunggal. Fungsionalitas manajerial dilebur ke dalam role EO. Target pengguna sistem dipatenkan menjadi dua peran: **Client** dan **EO**.

### 1. Pembaruan Skema Database
Penghapusan role Admin berdampak pada kolom `role` di tabel `users`.

**Tabel: `users`**
| No | Attribute | Tipe Data | Keterangan |
| :--- | :--- | :--- | :--- |
| 1 | id_user (PK) | INT | Auto Increment, Primary Key pengguna |
| 2 | email | VARCHAR | Email pengguna |
| 3 | password | VARCHAR | Password terenkripsi |
| 4 | role | ENUM | **Diperbarui:** Hanya berisi `'Client'` dan `'EO'` |
| 5 | status_akun | ENUM | 'Aktif', 'Nonaktif' |
| 6 | created_at | DATETIME | Waktu mendaftar |

*(Catatan: Fitur pendaftaran Client baru dan melihat daftar pengguna sepenuhnya dipindahkan ke dalam akses Dashboard EO).*

---

### 2. Pembaruan Spesifikasi Desain (UI/UX & Komponen Fitur)

Detail antarmuka diperbarui untuk mengakomodasi navigasi yang lebih baik, kemudahan akses fitur inti, dan *awareness* terhadap status operasional.

#### A. Halaman Dashboard Analitik & Event (Sisi Client)
Tujuan: Memfasilitasi Client untuk memantau event, mengajukan event baru, dan berinteraksi dengan AI.

**Komponen Fitur & Navigasi Baru:**
*   **Tombol CTA "Ajukan Event Baru":** Ditempatkan secara statis di pojok kanan atas layar, sejajar dengan *header* "Dashboard Saya" agar mudah dijangkau kapan saja (Mendukung FR-002).
*   **Akses LLM Assistant (Floating Action Button):** Tombol *floating* di pojok kanan bawah layar berbentuk *icon chat/AI*. Saat diklik, akan memunculkan *pop-up chat* interaktif untuk *query* data analitik (Mendukung FR-004).
*   **Navigasi Sidebar Tambahan:**
    *   **Dashboard** (Beranda utama KPI & Ringkasan).
    *   **Semua Event** (Melihat *history* dan *timeline tracker* event yang sedang berjalan).
    *   **Ruang Obrolan** (Akses cepat untuk bertukar pesan dengan tim EO).

#### B. Dashboard Manajemen Event (Sisi EO)
Tujuan: Menyediakan *command center* tunggal bagi tim EO untuk mengelola semua klien, mengontrol *timeline*, dan memanajemen data mentah.

**Komponen Fitur & Navigasi Baru:**
*   **Highlight Request Baru (Notification Badge):** Indikator angka berwarna merah pada *sidebar* atau *tab* khusus bernama **"Antrean Masuk"**. Berfungsi sebagai pengingat visual agar EO segera memproses status *Pending* (Approve/Reject) dari Client (Mendukung FR-008).
*   **Search & Filter Engine:** Ditempatkan tepat di atas tabel "Semua Event".
    *   **Kolom Pencarian:** Mencari berdasarkan nama event atau nama Client.
    *   **Dropdown Filter:** Menyaring tabel berdasarkan Status (Pending, In Progress, Done) atau Tanggal Pelaksanaan.
*   **Kelengkapan Navigasi Sidebar:**
    *   **Dashboard** (Beranda metrik utama EO).
    *   **Manajemen Event** (Antrean pengajuan dan kontrol status event).
    *   **Data Peserta** (Halaman khusus untuk mengunggah dan mengelola file CSV/Excel pendaftar).
    *   **Pesan Klien** (Modul komunikasi internal).
    *   **Daftar Pengguna** (Modul manajemen akun klien; warisan dari fungsi Admin).