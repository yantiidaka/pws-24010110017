# REST API Wilayah

- Nama: Rahmayanti Daka
- NIM: 24010110017

## Perhitungan nomor provinsi

Dua digit terakhir NIM = 17. (17 mod 38) + 1 = 18, yaitu **Nusa Tenggara Barat** (kode 52).

## Endpoint

Semua URL diawali `/api`.

| Method | URL | Keterangan |
| --- | --- | --- |
| GET | /cities | Daftar kota |
| GET | /provinces/{province}/cities | Daftar kota di satu provinsi |
| GET | /cities/{city} | Detail kota |
| POST | /cities | Tambah kota |
| PUT, PATCH | /cities/{city} | Ubah kota |
| DELETE | /cities/{city} | Hapus kota |
| GET | /districts | Daftar kecamatan |
| GET | /cities/{city}/districts | Daftar kecamatan di satu kota |
| GET | /districts/{district} | Detail kecamatan |
| POST | /districts | Tambah kecamatan |
| PUT, PATCH | /districts/{district} | Ubah kecamatan |
| DELETE | /districts/{district} | Hapus kecamatan |


## Tugas 3: JWT dan Hak Akses

| Endpoint | Tanpa token | user | operator | admin |
|---|---|---|---|---|
| GET provinces, cities, districts | 401 | 200 | 200 | 200 |
| POST, PUT, PATCH, DELETE provinces | 401 | 403 | 403 | boleh |
| POST, PUT, PATCH, DELETE cities dan districts | 401 | 403 | boleh | boleh |
| POST restore cities dan districts | 401 | 403 | 403 | boleh |

### Restore berhasil (200)

```json
{"data":{"id":5,"province_id":1,"code":"99.99","name":"KotaUji","created_at":"2026-12-25T06:55:29.000000Z","updated_at":"2026-12-25T06:55:29.000000Z"}}
```

### Restore ditolak (409)

```json
{"message":"Province is deleted."}
```