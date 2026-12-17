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
