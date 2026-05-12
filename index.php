<?php
// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "sistem_kereta");

// Ambil semua data jadwal
$sql = "SELECT * FROM jadwal_kereta ORDER BY waktu_berangkat ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Kereta Api Indonesia</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f26522 0%, #ed1c24 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 50px 20px;
            margin: 0;
        }

        h1 { color: white; margin-bottom: 30px; text-shadow: 2px 2px 4px rgba(0,0,0,0.2); }

        /* Gaya Glassmorphism buat Tabel */
        .glass-container {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 20px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 1000px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: white;
        }

        th {
            text-align: left;
            border-bottom: 2px solid rgba(255, 255, 255, 0.5);
            padding: 15px;
            font-weight: 600;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .btn-pesan {
            background-color: #ffffff;
            color: #f26522;
            padding: 8px 20px;
            text-decoration: none;
            border-radius: 20px;
            font-weight: bold;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-pesan:hover {
            background-color: #2c3e50;
            color: white;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

    <h1>Pilih Jadwal Keberangkatan</h1>

    <div class="glass-container">
        <table>
            <thead>
                <tr>
                    <th>Kereta</th>
                    <th>Keberangkatan</th>
                    <th>Tujuan</th>
                    <th>Waktu Berangkat</th>
                    <th>Waktu Tiba</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <strong><?php echo $row['nama_kereta']; ?></strong><br>
                                <small><?php echo $row['kelas']; ?></small>
                            </td>
                            <td><?php echo $row['stasiun_asal']; ?></td>
                            <td><?php echo $row['stasiun_tujuan']; ?></td>
                            <td><?php echo date('H:i', strtotime($row['waktu_berangkat'])); ?></td>
                            <td><?php echo date('H:i', strtotime($row['waktu_tiba'])); ?></td>
                            <td>
                                <!-- Lempar ID Jadwal ke halaman pesan -->
                                <a href="form_pesan.php?id=<?php echo $row['id_jadwal']; ?>" class="btn-pesan">Pesan Tiket</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align:center;">Jadwal tidak ditemukan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>