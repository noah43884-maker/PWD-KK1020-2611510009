<?php
require_once __DIR__ . '/config/db.php';
$flash = get_flash();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    set_flash('error', 'ID pendaftaran tidak valid.');
    header('Location: index.php#pendaftaran-seminar');
    exit;
}

$stmt = $conn->prepare(
    'SELECT id, nama_peserta, nim, program_studi, pilihan_seminar, alasan_mengikuti_seminar
     FROM pendaftaran_seminar
     WHERE id = ?
     LIMIT 1'
);
if (!$stmt) {
    set_flash('error', 'Gagal menyiapkan query ambil data.');
    header('Location: index.php#pendaftaran-seminar');
    exit;
}

$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    set_flash('error', 'Data pendaftaran tidak ditemukan.');
    header('Location: index.php#pendaftaran-seminar');
    exit;
}

$opsiSeminar = [
    'Artificial Intelligence',
    'Web Development',
    'Cyber Security',
    'Data Analytics',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pendaftaran Seminar</title>
</head>
<body>
    <h1>Edit Pendaftaran Seminar Teknologi</h1>
    <p><a href="index.php#pendaftaran-seminar">&larr; Kembali</a></p>

    <?php if ($flash !== null): ?>
        <div class="flash flash-<?= e($flash['type']) ?>">
            <?= e($flash['message']) ?>
        </div>
    <?php endif; ?>

    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">

        <div>
            <label for="nama_peserta">Nama Peserta</label><br>
            <input type="text" id="nama_peserta" name="nama_peserta" value="<?= e($data['nama_peserta']) ?>" required>
        </div>

        <div>
            <label for="nim">NIM</label><br>
            <input type="text" id="nim" name="nim" value="<?= e($data['nim']) ?>" required>
        </div>

        <div>
            <label for="program_studi">Program Studi</label><br>
            <input type="text" id="program_studi" name="program_studi" value="<?= e($data['program_studi']) ?>" required>
        </div>

        <div>
            <label for="pilihan_seminar">Pilihan Seminar</label><br>
            <select id="pilihan_seminar" name="pilihan_seminar" required>
                <?php foreach ($opsiSeminar as $opsi): ?>
                    <option value="<?= e($opsi) ?>" <?= $data['pilihan_seminar'] === $opsi ? 'selected' : '' ?>>
                        <?= e($opsi) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="alasan_mengikuti_seminar">Alasan Mengikuti Seminar</label><br>
            <textarea id="alasan_mengikuti_seminar" name="alasan_mengikuti_seminar" rows="4" required><?= e($data['alasan_mengikuti_seminar']) ?></textarea>
        </div>

        <br>
        <button type="submit">Simpan Perubahan</button>
    </form>
</body>
</html>