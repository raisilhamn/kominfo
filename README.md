# PT Maju Jaya Teknologi — Aplikasi Management Pegawai & Penggajian

## Struktur Database

### Tabel `jabatan`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id_jabatan` | BIGINT PK | Auto increment |
| `nama_jabatan` | VARCHAR(100) | Nama jabatan |
| `gaji_pokok` | DECIMAL(12,2) | Gaji pokok per bulan |

### Tabel `pegawai`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id_pegawai` | BIGINT PK | Auto increment |
| `nama` | VARCHAR(150) | Nama lengkap |
| `gelar` | VARCHAR(20) | SMA / D3 / S1 / S2 |
| `id_jabatan` | BIGINT FK | → `jabatan.id_jabatan` |
| `user_id` | BIGINT FK nullable | → `users.id` |

### Tabel `presensi`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id_presensi` | BIGINT PK | Auto increment |
| `id_pegawai` | BIGINT FK | → `pegawai.id_pegawai` |
| `tanggal` | DATE | Tanggal presensi |
| `status_hadir` | ENUM('hadir','alpa') | Status kehadiran |
| `jam_masuk` | TIME nullable | Jam masuk |
| `jam_keluar` | TIME nullable | Jam pulang |
| `jam_masuk_normal` | TIME | Default `09:00:00` |
| `jam_keluar_normal` | TIME | Default `17:00:00` |
| `terlambat_menit` | INT | Menit keterlambatan |
| `lembur_menit` | INT | Menit lembur |

---

## Soal 1  Sorting Pegawai Berdasarkan Gelar Pendidikan

**Urutan resmi:** `D3 < S1 < S2`

**Query:**
```sql
SELECT *
FROM pegawai
ORDER BY
    CASE gelar
        WHEN 'D3' THEN 1
        WHEN 'S1' THEN 2
        WHEN 'S2' THEN 3
        ELSE 4
    END ASC;
```

**Hasil:**

| id_pegawai | nama | gelar | id_jabatan |
|------------|------|-------|------------|
| 2 | Budi Hartono | D3 | 1 |
| 5 | Taufik Hidayat | D3 | 1 |
| 1 | Andi Pratama | S1 | 2 |
| 4 | Dian Novita | S1 | 4 |
| 3 | Clara Wijaya | S2 | 3 |

---

## Soal 2  Hitung Total Potongan Presensi Pegawai

**Rumus:**
- Potongan Alpa = `count(alpa) × Rp100.000`
- Potongan Terlambat = `sum(terlambat_menit) × Rp2.000`
- **Total Potongan = Potongan Alpa + Potongan Terlambat**

**Query (per pegawai, per bulan):**
```sql
SELECT
    p.id_pegawai,
    p.nama,
    COUNT(CASE WHEN pr.status_hadir = 'alpa' THEN 1 END) AS total_alpa,
    COALESCE(SUM(pr.terlambat_menit), 0) AS total_terlambat_menit,
    COUNT(CASE WHEN pr.status_hadir = 'alpa' THEN 1 END) * 100000 AS potongan_alpa,
    COALESCE(SUM(pr.terlambat_menit), 0) * 2000 AS potongan_terlambat,
    (COUNT(CASE WHEN pr.status_hadir = 'alpa' THEN 1 END) * 100000) +
    (COALESCE(SUM(pr.terlambat_menit), 0) * 2000) AS total_potongan
FROM pegawai p
LEFT JOIN presensi pr
    ON p.id_pegawai = pr.id_pegawai
    AND pr.tanggal >= DATE '2025-01-01'
    AND pr.tanggal < DATE '2025-02-01'
GROUP BY p.id_pegawai, p.nama
ORDER BY total_potongan DESC;
```

**Hasil (Januari 2025):**

| Pegawai | Total Alpa | Potongan Alpa | Total Terlambat (menit) | Potongan Terlambat | Total Potongan |
|---------|------------|---------------|------------------------|-------------------|----------------|
| Taufik Hidayat | 1 | Rp100.000 | 185 | Rp370.000 | **Rp470.000** |
| Clara Wijaya | 1 | Rp100.000 | 40 | Rp80.000 | **Rp180.000** |
| Andi Pratama | 1 | Rp100.000 | 25 | Rp50.000 | **Rp150.000** |
| Budi Hartono | 0 | Rp0 | 40 | Rp80.000 | **Rp80.000** |
| Dian Novita | 0 | Rp0 | 0 | Rp0 | **Rp0** |

---

## Soal 3  Hitung Total Lembur Pegawai

**Rumus:**
- Total Lembur = `sum(lembur_menit) × Rp1.000`

**Query (per pegawai, per bulan):**
```sql
SELECT
    p.id_pegawai,
    p.nama,
    COALESCE(SUM(pr.lembur_menit), 0) AS total_lembur_menit,
    COALESCE(SUM(pr.lembur_menit), 0) * 1000 AS total_lembur_rupiah
FROM pegawai p
LEFT JOIN presensi pr
    ON p.id_pegawai = pr.id_pegawai
    AND pr.tanggal >= DATE '2025-01-01'
    AND pr.tanggal < DATE '2025-02-01'
GROUP BY p.id_pegawai, p.nama
ORDER BY total_lembur_rupiah DESC;
```

**Hasil (Januari 2025):**

| Pegawai | Total Lembur (menit) | Total Lembur (Rp) |
|---------|---------------------|-------------------|
| Clara Wijaya | 150 | Rp150.000 |
| Andi Pratama | 105 | Rp105.000 |
| Dian Novita | 90 | Rp90.000 |
| Taufik Hidayat | 75 | Rp75.000 |
| Budi Hartono | 15 | Rp15.000 |

---

## Soal 4  Hitung Gaji Bersih Pegawai

**Rumus:**
- Gaji Bersih = `gaji_pokok - total_potongan + total_lembur`

**Query:**
```sql
SELECT
    p.nama AS pegawai,
    j.nama_jabatan AS jabatan,
    j.gaji_pokok,
    COALESCE(pot.total_potongan, 0) AS total_potongan,
    COALESCE(lem.total_lembur, 0) AS total_lembur,
    j.gaji_pokok
        - COALESCE(pot.total_potongan, 0)
        + COALESCE(lem.total_lembur, 0) AS gaji_bersih
FROM pegawai p
JOIN jabatan j ON p.id_jabatan = j.id_jabatan
LEFT JOIN (
    SELECT
        id_pegawai,
        (COUNT(*) FILTER (WHERE status_hadir = 'alpa') * 100000) +
        (COALESCE(SUM(terlambat_menit), 0) * 2000) AS total_potongan
    FROM presensi
    WHERE tanggal >= DATE '2025-01-01'
      AND tanggal < DATE '2025-02-01'
    GROUP BY id_pegawai
) pot ON p.id_pegawai = pot.id_pegawai
LEFT JOIN (
    SELECT
        id_pegawai,
        COALESCE(SUM(lembur_menit), 0) * 1000 AS total_lembur
    FROM presensi
    WHERE tanggal >= DATE '2025-01-01'
      AND tanggal < DATE '2025-02-01'
    GROUP BY id_pegawai
) lem ON p.id_pegawai = lem.id_pegawai
ORDER BY gaji_bersih DESC;
```

**Hasil (Januari 2025):**

| Pegawai | Jabatan | Gaji Pokok | Total Potongan | Total Lembur | **Gaji Bersih** |
|---------|---------|------------|----------------|--------------|-----------------|
| Dian Novita | Manager IT | Rp8.000.000 | Rp0 | Rp90.000 | **Rp8.090.000** |
| Clara Wijaya | Senior Programmer | Rp6.000.000 | Rp180.000 | Rp150.000 | **Rp5.970.000** |
| Andi Pratama | Programmer | Rp4.000.000 | Rp150.000 | Rp105.000 | **Rp3.955.000** |
| Budi Hartono | Staff IT | Rp3.000.000 | Rp80.000 | Rp15.000 | **Rp2.935.000** |
| Taufik Hidayat | Staff IT | Rp3.000.000 | Rp470.000 | Rp75.000 | **Rp2.605.000** |

### Detail Perhitungan per Pegawai

| Pegawai | Alpa | Terlambat (menit) | Lembur (menit) | Potongan Alpa | Potongan Terlambat | Total Potongan | Lembur (Rp) | Gaji Bersih |
|---------|------|-------------------|----------------|---------------|-------------------|----------------|-------------|-------------|
| Budi Hartono | 0 | 40 | 15 | Rp0 | Rp80.000 | Rp80.000 | Rp15.000 | **Rp2.935.000** |
| Taufik Hidayat | 1 | 185 | 75 | Rp100.000 | Rp370.000 | Rp470.000 | Rp75.000 | **Rp2.605.000** |
| Dian Novita | 0 | 0 | 90 | Rp0 | Rp0 | Rp0 | Rp90.000 | **Rp8.090.000** |
| Andi Pratama | 1 | 25 | 105 | Rp100.000 | Rp50.000 | Rp150.000 | Rp105.000 | **Rp3.955.000** |
| Clara Wijaya | 1 | 40 | 150 | Rp100.000 | Rp80.000 | Rp180.000 | Rp150.000 | **Rp5.970.000** |

---
