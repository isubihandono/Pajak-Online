# Aplikasi Web Pajak Online

[![pipeline status](https://gitlab.pusilkom.com/bapenda/pajak-online-web/badges/development-pusilkom/pipeline.svg)](https://gitlab.pusilkom.com/bapenda/pajak-online-web/-/commits/development-pusilkom)
[![coverage report](https://gitlab.pusilkom.com/bapenda/pajak-online-web/badges/development-pusilkom/coverage.svg)](https://gitlab.pusilkom.com/bapenda/pajak-online-web/-/commits/development-pusilkom)

Kode sumber aplikasi Web Pajak Online yang dikembangkan menggunakan _framework_
Laravel versi 5.8 dan bahasa pemrograman PHP 7.4.

Silakan lihat dokumen [Project Brief](https://docs.google.com/document/d/1ZXduIR-FseMXCC1ZhSfkJrzQLRyo6Y3Ngi8_DrtGjgg)
untuk mengetahui informasi-informasi seputar konfigurasi database dan kebutuhan
lingkungan pengembangan.

## Memulai Pengembangan

1. Salin (_clone_) proyek ini terlebih dahulu:

   ```shell
   $ git clone https://gitlab.pusilkom.com/bapenda/pajak-online-web.git <lokasi tujuan clone>
   ```
2. Masuk ke dalam direktori hasil _clone_, lalu panggil `composer install` di
   dalam direktori kode sumber aplikasi:

   ```shell
   $ composer install
   ```

   > Catatan: Jika ada beberapa _package_ Composer yang gagal dipasang, ada
   > kemungkinan _package_ tersebut tidak cocok dengan lingkungan mesin
   > pengembangan. Silakan coba ulangi pemanggilan `composer install` dengan
   > opsi `--ignore-platform-reqs`.
3. Buat berkas `.env` yang akan berisi konfigurasi _runtime_ aplikasi. Isi
   dengan nilai-nilai yang sesuai dengan lingkungan pengembangan:

   ```shell
   $ touch .env
   $ $EDITOR .env
   ```

   > Catatan: Contoh berkas `.env` yang digunakan di server _development_
   > dan _staging_ bisa dicek di laman [GitLab CI/CD Variables](https://gitlab.pusilkom.com/bapenda/pajak-online-web/-/settings/ci_cd).
   > Silakan hubungi _maintainer_ atau _owner_ repositori apabila tidak bisa
   > melihat isi laman tersebut.
4. Jalankan `php artisan serve` untuk menjalankan aplikasi secara lokal.
