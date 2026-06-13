-- Jalankan ini di phpMyAdmin untuk fix data lama yang status_banjirnya kosong
USE smartflood_sensor;

UPDATE monitoring 
SET status_banjir = CASE
    WHEN tinggi_air <= 50 THEN 'Aman'
    WHEN tinggi_air <= 100 THEN 'Waspada'
    ELSE 'Bahaya'
END
WHERE status_banjir IS NULL OR status_banjir = '';

-- Verifikasi hasilnya
SELECT id, lokasi_sungai, tinggi_air, status_banjir FROM monitoring;
