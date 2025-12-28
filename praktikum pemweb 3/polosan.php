<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO"
        crossorigin="anonymous"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }

        .card-header {
            background-color: #007bff;
            color: white;
        }

        .form-label {
            font-weight: bold;
        }

        .hasil-box {
            background-color: #28a745;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
        }

        .hasil-content {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }

        .status-lulus {
            color: #28a745;
            font-weight: bold;
        }

        .status-tidak-lulus {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container mt-4 mb-5 px-5">
        <div class="card shadow-sm">
            <div class="card-header text-center">
                <h1 class="h4 mb-0">Form Penilaian Mahasiswa</h1>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Masukkan Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Agus" required>
                    </div>
                    <div class="mb-3">
                        <label for="nim" class="form-label">Masukkan NIM</label>
                        <input type="text" class="form-control" id="nim" name="nim" placeholder="202332xxx" required>
                    </div>
                    <div class="mb-3">
                        <label for="kehadiran" class="form-label">Nilai Kehadiran (10%)</label>
                        <input type="number" class="form-control" id="kehadiran" name="kehadiran" placeholder="Untuk Lulus minimal 70%" min="0" max="100" required>
                    </div>
                    <div class="mb-3">
                        <label for="tugas" class="form-label">Nilai Tugas (20%)</label>
                        <input type="number" class="form-control" id="tugas" name="tugas" placeholder="0 - 100" min="0" max="100" required>
                    </div>
                    <div class="mb-3">
                        <label for="uts" class="form-label">Nilai UTS (30%)</label>
                        <input type="number" class="form-control" id="uts" name="uts" placeholder="0 - 100" min="0" max="100" required>
                    </div>
                    <div class="mb-3">
                        <label for="uas" class="form-label">Nilai UAS (40%)</label>
                        <input type="number" class="form-control" id="uas" name="uas" placeholder="0 - 100" min="0" max="100" required>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" name="proses" class="btn btn-primary">Proses</button>
                    </div>
                </form>

                <?php
                // Proses form ketika tombol "Proses" diklik
                if (isset($_POST['proses'])) {
                    // Ambil data dari form
                    $nama = htmlspecialchars($_POST['nama']);
                    $nim = htmlspecialchars($_POST['nim']);
                    $kehadiran = floatval($_POST['kehadiran']);
                    $tugas = floatval($_POST['tugas']);
                    $uts = floatval($_POST['uts']);
                    $uas = floatval($_POST['uas']);

                    // Validasi input (pastikan semua nilai antara 0-100)
                    if ($kehadiran < 0 || $kehadiran > 100 || 
                        $tugas < 0 || $tugas > 100 || 
                        $uts < 0 || $uts > 100 || 
                        $uas < 0 || $uas > 100) {
                        echo '<div class="alert alert-danger mt-3">Error: Semua nilai harus antara 0 - 100!</div>';
                    } else {
                        // Hitung nilai akhir berdasarkan bobot
                        // Kehadiran 10%, Tugas 20%, UTS 30%, UAS 40%
                        $nilaiAkhir = ($kehadiran * 0.10) + ($tugas * 0.20) + ($uts * 0.30) + ($uas * 0.40);

                        // Tentukan grade berdasarkan nilai akhir
                        if ($nilaiAkhir >= 85) {
                            $grade = "A";
                        } elseif ($nilaiAkhir >= 70) {
                            $grade = "B";
                        } elseif ($nilaiAkhir >= 55) {
                            $grade = "C";
                        } elseif ($nilaiAkhir >= 40) {
                            $grade = "D";
                        } else {
                            $grade = "E";
                        }

                        // Tentukan status LULUS atau TIDAK LULUS
                        // Syarat LULUS:
                        // 1. Nilai Akhir >= 60
                        // 2. Absen > 70%
                        // 3. Semua komponen (Tugas, UTS, UAS) >= 40
                        if ($nilaiAkhir >= 60 && $kehadiran > 70 && $tugas >= 40 && $uts >= 40 && $uas >= 40) {
                            $status = "LULUS";
                            $statusClass = "status-lulus";
                        } else {
                            $status = "TIDAK LULUS";
                            $statusClass = "status-tidak-lulus";
                        }

                        // Tampilkan hasil penilaian
                        echo '<div class="mt-4">';
                        echo '<div class="hasil-box">Hasil Penilaian</div>';
                        echo '<div class="hasil-content">';
                        echo '<div class="row mb-3">';
                        echo '<div class="col-md-6"><strong>Nama:</strong> ' . $nama . '</div>';
                        echo '<div class="col-md-6"><strong>NIM:</strong> ' . $nim . '</div>';
                        echo '</div>';
                        echo '<hr>';
                        echo '<p><strong>Nilai Kehadiran:</strong> ' . $kehadiran . '%</p>';
                        echo '<p><strong>Nilai Tugas:</strong> ' . $tugas . '</p>';
                        echo '<p><strong>Nilai UTS:</strong> ' . $uts . '</p>';
                        echo '<p><strong>Nilai UAS:</strong> ' . $uas . '</p>';
                        echo '<hr>';
                        echo '<p><strong>Nilai Akhir:</strong> ' . number_format($nilaiAkhir, 2) . '</p>';
                        echo '<p><strong>Grade:</strong> ' . $grade . '</p>';
                        echo '<p><strong>Status:</strong> <span class="' . $statusClass . '">' . $status . '</span></p>';
                        echo '</div>';
                        echo '<div class="d-grid gap-2 mt-3">';
                        echo '<button type="button" class="btn btn-success" onclick="window.location.reload()">Selesai</button>';
                        echo '</div>';
                        echo '</div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>