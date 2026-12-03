<?php
require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$opsiSeminar = [
    'Artificial Intelligence',
    'Web Development',
    'Cyber Security',
    'Data Analytics',
];

$id             = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$namaPeserta    = preg_replace('/\s+/', ' ', trim((string) ($_POST['nama_peserta'] ?? '')));
$nim            = trim((string) ($_POST['nim'] ?? ''));
$programStudi   = preg_replace('/\s+/', ' ', trim((string) ($_POST['program_studi'] ?? '')));
$pilihanSeminar = trim((string) ($_POST['pilihan_seminar'] ?? ''));
$alasan         = trim((string) ($_POST['alasan_mengikuti_seminar'] ?? ''));

if (!$id || $id <= 0) {
    set_flash('error', 'ID pendaftaran tidak valid.');
    header('Location: index.php#pendaftaran-seminar');
    exit;
}

$errors = [];

if ($namaPeserta === '' || mb_strlen($namaPeserta) < 2 || mb_strlen($namaPeserta) > 120) {
    $errors[] = 'Nama peserta wajib diisi (2–120 karakter).';
}

if ($nim === '' || !preg_match('/^[A-Za-z0-9._-]{4,30}$/', $nim)) {
    $errors[] = 'NIM wajib diisi dengan format yang valid (4–30 karakter).';
}

if ($programStudi === '' || mb_strlen($programStudi) < 2 || mb_strlen($programStudi) > 100) {
    $errors[] = 'Program studi wajib diisi.';
}

if (!in_array($pilihanSeminar, $opsiSeminar, true)) {
    $errors[] = 'Pilihan seminar tidak valid.';
}

if ($alasan === '' || mb_strlen($alasan) < 5) {
    $errors[] = 'Alasan mengikuti seminar wajib diisi minimal 5 karakter.';
}

if (!empty($errors)) {
    set_flash('error', implode(' ', $errors));
    header('Location: edit.php?id=' . $id);
    exit;
}

$sql  = 'UPDATE pendaftaran_seminar
         SET nama_peserta = ?, nim = ?, program_studi = ?, pilihan_seminar = ?, alasan_mengikuti_seminar = ?
         WHERE id = ?';
$stmt = $conn->prepare($sql);

if (!$stmt) {
    set_flash('error', 'Gagal menyiapkan query pembaruan data.');
    header('Location: edit.php?id=' . $id);
    exit;
}

$stmt->bind_param('sssssi', $namaPeserta, $nim, $programStudi, $pilihanSeminar, $alasan, $id);

if ($stmt->execute()) {
    set_flash('success', 'Data pendaftaran seminar berhasil diperbarui.');
} else {
    set_flash('error', 'Terjadi kesalahan saat memperbarui data.');
}

$stmt->close();
header('Location: index.php#pendaftaran-seminar');
exit;