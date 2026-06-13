# SmartFlood Sensor - Sistem Monitoring Banjir

## Cara Instalasi & Menjalankan

### 1. Setup Backend PHP

1. **Copy folder** `smartflood_sensor` ke `C:/xampp/htdocs/`
2. **Buka XAMPP**, jalankan Apache dan MySQL
3. **Import Database:**
   - Buka `http://localhost/phpmyadmin`
   - Buat database baru: `smartflood_sensor`
   - Import file `config/schema.sql`
4. **Akses website:** `http://localhost/smartflood_sensor`

### 2. Struktur Project
```
smartflood_sensor/
├── index.php              ← Router utama
├── .htaccess              ← URL routing
├── config/
│   ├── database.php       ← Koneksi database
│   └── schema.sql         ← SQL untuk buat tabel
├── Controllers/
│   ├── AuthController.php
│   ├── DashboardController.php
│   └── MonitoringController.php
├── Models/
│   ├── UserModel.php
│   └── MonitoringModel.php
├── Views/
│   ├── auth/login.php
│   ├── auth/register.php
│   ├── dashboard/index.php
│   ├── monitoring/index.php
│   ├── monitoring/create.php
│   ├── monitoring/edit.php
│   └── layouts/
├── Assets/css/main.css    ← CSS utama
├── Uploads/               ← Folder upload foto
├── api/
│   ├── index.php          ← API router
│   └── monitoring.php     ← API handler
└── react-frontend/        ← React frontend
```

### 3. Endpoint RESTful API

Uji via Postman:

| Method | URL | Keterangan |
|--------|-----|------------|
| GET | `http://localhost/smartflood_sensor/api/monitoring` | Semua data |
| GET | `http://localhost/smartflood_sensor/api/monitoring/{id}` | Detail data |
| POST | `http://localhost/smartflood_sensor/api/monitoring` | Tambah data |
| PUT | `http://localhost/smartflood_sensor/api/monitoring/{id}` | Update data |
| DELETE | `http://localhost/smartflood_sensor/api/monitoring/{id}` | Hapus data |

**Body POST/PUT (JSON):**
```json
{
  "user_id": 1,
  "lokasi_sungai": "Sungai Citarum",
  "waktu_pengukuran": "2024-01-15 08:30:00",
  "tinggi_air": 75,
  "deskripsi": "Air mulai naik akibat hujan deras"
}
```

### 4. Setup React Frontend (Opsional)

Pastikan Node.js terinstall, lalu:
```bash
cd react-frontend
npm install
npm start
```
React berjalan di `http://localhost:3000` dan terhubung ke API PHP.

### 5. Logika Status Banjir

Status ditentukan otomatis berdasarkan tinggi air:
- **0 – 50 cm** → ✅ Aman
- **51 – 100 cm** → ⚠️ Waspada  
- **> 100 cm** → 🚨 Bahaya

### 6. Fitur

- ✅ Login & Registrasi dengan Session
- ✅ Dashboard dengan statistik & grafik
- ✅ CRUD Data Monitoring
- ✅ Upload foto (jpg/jpeg/png)
- ✅ Status banjir otomatis dari logika PHP
- ✅ RESTful API (GET/POST/PUT/DELETE)
- ✅ React Frontend terhubung ke API
- ✅ Responsive UI dengan Bootstrap 5
- ✅ MVC Architecture
