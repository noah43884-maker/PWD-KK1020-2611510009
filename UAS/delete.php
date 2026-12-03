<?php
require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#pendaftaran-seminar');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    set_flash('error', 'ID pendaftaran tidak valid untuk dihapus.');
    header('Location: index.php#pendaftaran-seminar');
    exit;
}

$stmt = $conn->prepare('DELETE FROM pendaftaran_seminar WHERE id = ?');
if (!$stmt) {
    set_flash('error', 'Gagal menyiapkan query penghapusan data.');
    header('Location: index.php#pendaftaran-seminar');
    exit;
}

$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        set_flash('success', 'Data pendaftaran seminar berhasil dihapus.');
    } else {
        set_flash('error', 'Data pendaftaran tidak ditemukan atau sudah dihapus.');
    }
} else {
    set_flash('error', 'Terjadi kesalahan saat menghapus data.');
}

$stmt->close();
header('Location: index.php#pendaftaran-seminar');
exit;