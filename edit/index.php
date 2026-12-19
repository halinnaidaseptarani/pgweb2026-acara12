<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'temanggung_db';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Koneksi database gagal: ' . $conn->connect_error);
}

$row = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id     = (int) $_GET['id'];
    $result = $conn->query("SELECT * FROM mata_air WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Titik Mata Air - Kabupaten Temanggung</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            padding: 32px 20px;
        }

        .card {
            max-width: 560px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
            padding: 26px 28px;
        }

        h2 {
            font-size: 19px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 5px;
        }

        input[type="text"] {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13.5px;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #2563eb;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-submit {
            background: #2563eb;
            color: #ffffff;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: #1d4ed8;
        }

        .btn-back {
            display: inline-block;
            text-decoration: none;
            background: #e2e8f0;
            color: #334155;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        #informasi {
            margin-top: 12px;
            font-size: 12.5px;
            color: #b91c1c;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>Edit Data Titik Mata Air</h2>

        <?php if ($row): ?>
            <form action="edit.php" method="POST" onsubmit="return validateForm()">
                <input type="hidden" name="id" value="<?= htmlspecialchars($row['id']) ?>" />

                <div class="form-group">
                    <label for="nama_desa">Nama Desa</label>
                    <input type="text" id="nama_desa" name="nama_desa" value="<?= htmlspecialchars($row['nama_desa']) ?>" required />
                </div>

                <div class="form-group">
                    <label for="nama_mata">Nama Mata Air</label>
                    <input type="text" id="nama_mata" name="nama_mata" value="<?= htmlspecialchars($row['nama_mata']) ?>" required />
                </div>

                <div class="form-group">
                    <label for="kecamatan">Kecamatan</label>
                    <input type="text" id="kecamatan" name="kecamatan" value="<?= htmlspecialchars($row['kecamatan']) ?>" required />
                </div>

                <div class="form-group">
                    <label for="point_x">Longitude (Point X)</label>
                    <input type="text" id="point_x" name="point_x" value="<?= htmlspecialchars($row['point_x']) ?>" required />
                </div>

                <div class="form-group">
                    <label for="point_y">Latitude (Point Y)</label>
                    <input type="text" id="point_y" name="point_y" value="<?= htmlspecialchars($row['point_y']) ?>" required />
                </div>

                <div class="actions">
                    <button type="submit" class="btn-submit">Simpan Perubahan</button>
                    <a href="../index.php" class="btn-back">Batal</a>
                </div>
            </form>
        <?php else: ?>
            <p style="margin-bottom:14px;">Data tidak ditemukan atau ID tidak valid.</p>
            <a href="../index.php" class="btn-back">Kembali ke Halaman Utama</a>
        <?php endif; ?>

        <p id="informasi"></p>
    </div>

    <script>
        function validateForm() {
            const lng = parseFloat(document.getElementById('point_x').value);
            const lat = parseFloat(document.getElementById('point_y').value);
            const info = document.getElementById('informasi');

            if (Number.isNaN(lng) || Number.isNaN(lat)) {
                info.textContent = 'Longitude (Point X) dan Latitude (Point Y) harus berupa angka.';
                return false;
            }
            info.textContent = '';
            return true;
        }
    </script>
</body>

</html>
<?php $conn->close(); ?>