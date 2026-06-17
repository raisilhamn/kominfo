## Soal 1 — Sorting Pegawai Berdasarkan Gelar Pendidikan

**Query:**
```sql
SELECT * FROM pegawai 
ORDER BY CASE gelar 
    WHEN 'SMA' THEN 1 
    WHEN 'D3' THEN 2 
    WHEN 'S1' THEN 3 
    WHEN 'S2' THEN 4 
END;
```

**Hasil (D3 < S1 < S2):**
| ID | Nama | Gelar |
|---|---|---|
| 2 | Budi Hartono | D3 |
| 5 | Taufik Hidayat | D3 |
| 4 | Dian Novita | S1 |
| 1 | Andi Pratama | S1 |
| 3 | Clara Wijaya | S2 |

---

## Soal 2 — Hitung Total Potongan Presensi Pegawai

**Query:**
```sql
SELECT
    COUNT(CASE WHEN status_hadir = 'alpa' THEN 1 END) * 100000 AS potongan_alpa,
    SUM(terlambat_menit) * 2000 AS potongan_terlambat,
    (COUNT(CASE WHEN status_hadir = 'alpa' THEN 1 END) * 100000) 
    + (SUM(terlambat_menit) * 2000) AS total_potongan
FROM presensi
WHERE YEAR(tanggal) = 2025 AND MONTH(tanggal) = 1;
```

**Hasil (Januari 2025):**
| Komponen | Perhitungan | Jumlah |
|---|---|---|
| Jumlah Alpa | 3 hari | 3 |
| Potongan Alpa | 3 × Rp 100.000 | **Rp 300.000** |
| Total Terlambat | 290 menit | 290 |
| Potongan Terlambat | 290 × Rp 2.000 | **Rp 580.000** |
| **Total Potongan** | Rp 300.000 + Rp 580.000 | **Rp 880.000** |

---

## Soal 3 — Hitung Total Lembur Pegawai

**Query:**
```sql
SELECT SUM(lembur_menit) * 1000 AS total_lembur
FROM presensi
WHERE YEAR(tanggal) = 2025 AND MONTH(tanggal) = 1;
```

**Hasil (Januari 2025):**
| Komponen | Perhitungan | Jumlah |
|---|---|---|
| Total Lembur | 435 menit | 435 |
| **Total Lembur (Rp)** | 435 × Rp 1.000 | **Rp 435.000** |

---

## Soal 4 — Hitung Gaji Bersih Pegawai

**Query:**
```sql
SELECT 
    p.nama AS Pegawai,
    j.nama_jabatan AS Jabatan,
    j.gaji_pokok AS "Gaji Pokok",
    (COALESCE(alpa.count, 0) * 100000) + (COALESCE(telat.total, 0) * 2000) AS "Total Potongan",
    COALESCE(lembur.total, 0) * 1000 AS "Total Lembur",
    j.gaji_pokok 
        - ((COALESCE(alpa.count, 0) * 100000) + (COALESCE(telat.total, 0) * 2000)) 
        + (COALESCE(lembur.total, 0) * 1000) AS "Gaji Bersih"
FROM pegawai p
JOIN jabatan j ON p.id_jabatan = j.id_jabatan
LEFT JOIN (
    SELECT id_pegawai, COUNT(*) as count 
    FROM presensi 
    WHERE status_hadir = 'alpa' AND YEAR(tanggal) = 2025 AND MONTH(tanggal) = 1 
    GROUP BY id_pegawai
) alpa ON alpa.id_pegawai = p.id_pegawai
LEFT JOIN (
    SELECT id_pegawai, SUM(terlambat_menit) as total 
    FROM presensi 
    WHERE YEAR(tanggal) = 2025 AND MONTH(tanggal) = 1 
    GROUP BY id_pegawai
) telat ON telat.id_pegawai = p.id_pegawai
LEFT JOIN (
    SELECT id_pegawai, SUM(lembur_menit) as total 
    FROM presensi 
    WHERE YEAR(tanggal) = 2025 AND MONTH(tanggal) = 1 
    GROUP BY id_pegawai
) lembur ON lembur.id_pegawai = p.id_pegawai
ORDER BY CASE p.gelar WHEN 'SMA' THEN 1 WHEN 'D3' THEN 2 WHEN 'S1' THEN 3 WHEN 'S2' THEN 4 END;
```

**Hasil (Januari 2025):**
| Pegawai | Jabatan | Gaji Pokok | Potongan | Lembur | **Gaji Bersih** |
|---|---|---|---|---|---|
| Budi Hartono | Staff IT | Rp 3.000.000 | Rp 80.000 | Rp 15.000 | **Rp 2.935.000** |
| Taufik Hidayat | Staff IT | Rp 3.000.000 | Rp 470.000 | Rp 75.000 | **Rp 2.605.000** |
| Dian Novita | Manager IT | Rp 8.000.000 | Rp 0 | Rp 90.000 | **Rp 8.090.000** |
| Andi Pratama | Programmer | Rp 4.000.000 | Rp 150.000 | Rp 105.000 | **Rp 3.955.000** |
| Clara Wijaya | Senior Programmer | Rp 6.000.000 | Rp 180.000 | Rp 150.000 | **Rp 5.970.000** |

### Detail Perhitungan per Pegawai

| Pegawai | Alpa | Terlambat (menit) | Lembur (menit) | Potongan Alpa | Potongan Terlambat | Total Potongan | Lembur (Rp) | Gaji Bersih |
|---|---|---|---|---|---|---|---|---|
| Budi Hartono | 0 | 40 | 15 | Rp 0 | Rp 80.000 | Rp 80.000 | Rp 15.000 | **Rp 2.935.000** |
| Taufik Hidayat | 1 | 185 | 75 | Rp 100.000 | Rp 370.000 | Rp 470.000 | Rp 75.000 | **Rp 2.605.000** |
| Dian Novita | 0 | 0 | 90 | Rp 0 | Rp 0 | Rp 0 | Rp 90.000 | **Rp 8.090.000** |
| Andi Pratama | 1 | 25 | 105 | Rp 100.000 | Rp 50.000 | Rp 150.000 | Rp 105.000 | **Rp 3.955.000** |
| Clara Wijaya | 1 | 40 | 150 | Rp 100.000 | Rp 80.000 | Rp 180.000 | Rp 150.000 | **Rp 5.970.000** |

**Rumus:** `Gaji Bersih = Gaji Pokok - Total Potongan + Total Lembur`

---
