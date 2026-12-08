# PWD-KK1020-2611510009
pada pertemuan ke-2, saya:

1. menyiapkan artefak pertemuan-01 sebagai baseline pertemuan-02, hasilnya pada pertemuan-02 halaman masih sama dengan pertemuan-01

2. menambah formulir pada section#contact, adapun formulir yang ditambahkan belum ada styling. Saya sudah menguji mengklik label yang aktif adalah objek form inputnya. Saya pun melakukan submit tanpa mengisi objek input. Pada aplikasinya meminta harus mengisi objek yang masih kosong terlebih dahulu.

3. Menambahkan styling dengan `style` sebelum `head`

4. membuat berkas baru  bernama `style.css` untuk memisahkan elemen `style` dari `index.html` ke dalam berkas `style.css`. lalu saya memindahkan seluruh aturan CSS yang terdapat dalam elemen `style` yang ada di dalam `index.html` ke berkas `style.css`. lalu saya meletakkan elemen `link` setelah elemen `meta` pada bagian `head` di dalam `index.html`

5. mengatur Box Model dengan menerapkan pada elemen halaman yang dikembangkan pada artefak pertemuan sebelumnya.yaitu pengaturan padding, border dan margin didalam berkas `style.css`.

6. Menambahkan Header, section, formulir dan footer dengan mengatur padding, border dan margin.

7. Menerapkan Flexbox pada navigasi pertemuan sebelumnya. menambahkan `nav ul` sebagai Flex Container untuk mengatur susunan elemen navigasi.

8. Menjadikan `main` sebagai Grid Container, menentukan tata letak dua kolom, mengatur jarak antar-Grid item menggunakan gap, serta menempatkan bagian kontak pada seluruh lebar Grid menggunakan `Grid-column`.

9. Menambahkan `media query`. main masih menggunakan dua kolom secara langsung, pada tahap ini aturan tersebut diubah sehingga satu kolom menjadi kondisi dasar sedangkan dua kolom ditempatkan sebagai perubahan pada media query. Didalam `@media` diterapkan ketika lebar viewport mencapai minimal 768px, pada kondisi tersebut main menggunakan dua kolom dengan ukuran yang sama.

10. Penyesuaian Navigasi dan Contact pada Viewport lebih lebar. Saya sudah menguji viewport lebih sempit yang dimana Navigasi Beranda, Tentang, dan kontak  tersusun vertikal dan pada bagian Home, tentang saya dan contact tersusun satu kolom. dan saya sudah juga menguji viewport lebih lebar, navigasi beranda, tentang saya dan kontak tersusun dalam dua kolom. dan bagian kontak membentang dari kolom pertama hingga kolom terakhir.

11. Pada saat saya memvalidasi `style.css` melalui `W3C` CSS Validation Service; tampilan yang muncul 2 error dibarisan 144 dan 201, perbaikan yang saya lakukan adalah pada baris 144 value error, karena pada tulisan background-color terdapat tanda titik dua (2x), dan dibaris 201 saya lebih meletakkan tanda kurung kurawal diakhirnya. Setelah saya melakukan perbaikan dan memvalidasi kembali tidak ditemukan galat lagi.

12. Menambahkan elemen <`script`> pada HTML, dan membuat berkas `script.js` diluar `index.html`. lalu menghubungkan `script.js` dengan `index.html`. terus saya menjalankan dan menguji halaman, langkah serta hasil pengujian aktual (termasuk penghapusan kode uji sementara dan pengecekan ulang Console).

13. Menambahkan id di berkas `index.html`, lalu mengujinya di Console, awalnya null karena id="navToggle" dan id="navMenu" belum diisi di berkas `index.html`. Setelah diisi dan disimpan akhirnya berhasil.

14. pada saat salah satu radio button jenis pesan dipilih, melalui Console terdapat null. saya melakukan perubahan dan pangujian jenis_pesan.

15. di tahap ini sebenarnya hasilnya tidak null, hanya pada radio button pada elemen pertanyaan tidak saya klik sehingga tidak terbaca jeni_pesan. setelah saya klik lingkar kecil di pertanyaan sehingga lingkaran kecil menjadi biru lalu saya coba lagi uji melalui console dn hasilnya tidak null dan mengarah ke pertanyaan.

16. sekarang memilih beberapa elemen dengan querySelectorAll(). saya menambahkan properti length di `script.js`. lalu saya melakukan pengujian terlihat saat belum ada checbox yang dicentang, perintah mengembalikan NodeList [], dan pada saat checkbox dicentang, perintah mengembalikan elemen yang dipilih. NodeList [input#minat-css].

17. saya akan menguji teks pada kolom nama, email, dan semester. terlebih dahulu saya menambahkan properti 
const namaInput = document.getElementById("nama");
const nama = namaInput.value;
const emailInput = documentElementById("email");
cosnt semesterInput = documentElementById("semester");
const email = emailInput.value;
const semester = semesterInput.value;
setelah saya menambahkan properti tersebut saya melakukan pengujian. yang dimana pada saat melakukan pengujian di console terdapat error dikarenakan penulisan semester pada `index.html` tidak sama pada saat saya menulis di `script.js`. lalu saya lakukan perbaikan dan hasilnya berhasil. pada saat saya ketik nama, email, semester di radio button. dan saya lalu menguji di console berhasil.

18. saya menambahkan elemen <p id="formFeedback> di `index.html`, lalu mengatur logika di `script.js`untuk mengambil elemen dengan document.getElementById("formFeedback") lalu ubah atau kosongkan isinya memakai .textContent. lalu di `index.html` buka DevTools lalu jalan Console dengan mengetik document.getElementById("formFeedback").textContent = "Pesan pengujian DOM."; dan hasilnya teks tampil dielemen formback. lalu menghapu teks ; denganmengetik element document.getElementById("formFeedback").textContent = ""; maka hasilnya teks kosong.

19. Perubahan berkas di `style.css`yaitu saya menambahkan aturan #navMenu.nav-open untuk mengatur tampilan menu saat class nav-open aktif. lalu di `script.js` saya memperbaiki deklarsi/ penugasan variabel navMenu serta mengelola class nav-open menggunakan classList.dan di `index.html` saya memastikan elemen navigasi <ul id="navMenu"> tersedia untuk bisa diakses melalui DOM. lalu menguji dengan membuka browser dengan menjalankan perintah di console DevTools: `navMenu.classList.contains("nav-open")` menghasilkan `true`. dilanjutkan `navMenu.classList.toggle("nav-open")` yang menghasilkan `false`. kemudian halaman di reload untuk mengembalikan kondisi awal.