const navToggle = document.getElementById("navToggle");
const navMenu = document.getElementById("navMenu");
const contactForm = document.getElementById("contactForm");
const navMenuSelector = document.querySelector("#navMenu");
const jenisPesan = document.querySelector('input[name="jenis_pesan"]:checked');
if (!jenisPesan) {
    // Proses validasi ketika jenis pesan belum dipilih.
}
const topikDipilih = document.querySelectorAll('input[name="minat"]:checked');
if (topikDipilih.length === 0) {
    // Proses validasi ketika belum ada topik yang dipilih.
}
const namaInput = document.getElementById("nama");
const emailInput = document.getElementById("email");
const semesterInput = document.getElementById("semester");
const nama = namaInput.value;
const email = emailInput.value;
const semester = semesterInput.value;
const formFeedback = document.getElementById("formFeedback");
if (topikDipilih.length === 0) {
    // Proses validasi ketika belum ada topik yang dipilih.
    formFeedback.textContent = "Silahkan pilih minimal satu topik terlebih dahulu.";
} else if (!nama || !email || !semester) {
    formFeedback.textContent = "Lengkap data nama, email, dan semester.";
} else {
    formFeedback.textContent = "Form berhasil divalidasi.";   
}
const isOpen = navMenu.classList.toggle("nav-open");








