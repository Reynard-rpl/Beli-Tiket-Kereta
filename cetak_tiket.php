<?php
// 1. Koneksi ke Database
$conn = new mysqli("localhost", "root", "", "sistem_kereta");

// 2. Ambil Kode Booking
$kode = $_GET['kode'] ?? '';

// 3. Tarik data pemesanan dan jadwal
$sql = "SELECT p.*, j.* FROM pemesanan_tiket p 
        JOIN jadwal_kereta j ON p.id_jadwal = j.id_jadwal 
        WHERE p.kode_booking = '$kode'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Data tiket tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tiket Kereta - <?php echo $kode; ?></title>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #dfe6e9; padding: 20px; margin: 0; }
        .nav-buttons { max-width: 800px; margin: 0 auto 20px auto; display: flex; justify-content: space-between; }
        .btn { padding: 12px 25px; border-radius: 8px; cursor: pointer; font-weight: bold; text-decoration: none; border: none; }
        .btn-print { background: #f26522; color: white; }
        .btn-back { background: #2d3436; color: white; }

        .ticket-wrapper {
            background: white; max-width: 800px; margin: 0 auto 20px auto;
            border-left: 10px solid #f26522; border-radius: 12px;
            padding: 30px; position: relative; box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            box-sizing: border-box;
        }

        .header { 
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px; 
        }
        .logo { color: #f26522; font-weight: 900; font-size: 24px; font-style: italic; }
        .boarding-text { font-weight: bold; color: #2d3436; letter-spacing: 3px; }

        .info-grid { display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px; }
        
        .section-label { font-size: 11px; color: #b2bec3; text-transform: uppercase; font-weight: bold; margin-bottom: 5px; display: block; }
        .data-text { font-size: 16px; font-weight: bold; color: #2d3436; display: block; }
        .booking-code { font-size: 28px; color: #d63031; letter-spacing: 2px; }

        /* Styling Kursi & Gerbong */
        .seat-info-container {
            background: #f8f9fa; border-radius: 10px; padding: 15px;
            display: flex; justify-content: space-around; text-align: center;
            border: 1px solid #eee; margin-top: 20px;
        }
        .seat-item { flex: 1; }
        .seat-item:first-child { border-right: 1px solid #ddd; }
        .big-info { font-size: 22px; color: #f26522; font-weight: 900; }

        .barcode-container { margin-top: 30px; text-align: right; }
        .barcode-svg { width: 160px; height: 50px; }

        @media print {
            .nav-buttons { display: none; }
            body { background: white; padding: 0; }
            .ticket-wrapper { box-shadow: none; border: 1px solid #ddd; border-left: 10px solid #f26522; page-break-inside: avoid; }
        }
    </style>
</head>
<body>

    <div class="nav-buttons">
        <a href="index.php" class="btn btn-back">&larr; KEMBALI KE JADWAL</a>
        <button onclick="window.print()" class="btn btn-print">CETAK / SIMPAN PDF</button>
    </div>

    <?php while($row = $result->fetch_assoc()): 
        // Memecah data "EKS-1 / 12" menjadi Gerbong dan Nomor Kursi
        $kursi_raw = $row['nomor_kursi']; // Contoh: "EKS-1 / 12"
        $parts = explode(" / ", $kursi_raw);
        $gerbong = $parts[0] ?? '-';
        $no_kursi = $parts[1] ?? '-';
    ?>
    <div class="ticket-wrapper">
        <div class="header">
            <div class="logo">KAI ACCESS</div>
            <div class="boarding-text">BOARDING PASS</div>
        </div>

        <div class="info-grid">
            <!-- Sisi Kiri -->
            <div>
                <div style="margin-bottom: 15px;">
                    <span class="section-label">Nama Kereta / Train Name</span>
                    <span class="data-text"><?php echo strtoupper($row['nama_kereta']); ?></span>
                </div>
                <div style="margin-bottom: 15px;">
                    <span class="section-label">Nama Penumpang / Passenger</span>
                    <span class="data-text"><?php echo strtoupper($row['nama_penumpang']); ?></span>
                    <small style="color: #636e72;"><?php echo $row['tipe_penumpang']; ?> - <?php echo $row['nomor_identitas']; ?></small>
                </div>
                <div style="display: flex; gap: 20px;">
                    <div>
                        <span class="section-label">Berangkat</span>
                        <span class="data-text"><?php echo $row['stasiun_asal']; ?></span>
                        <small><?php echo date('d M Y - H:i', strtotime($row['waktu_berangkat'])); ?></small>
                    </div>
                    <div>
                        <span class="section-label">Tiba</span>
                        <span class="data-text"><?php echo $row['stasiun_tujuan']; ?></span>
                        <small><?php echo date('d M Y - H:i', strtotime($row['waktu_tiba'])); ?></small>
                    </div>
                </div>
            </div>

            <!-- Sisi Kanan -->
            <div style="text-align: right;">
                <span class="section-label">Kode Booking / Booking Code</span>
                <span class="data-text booking-code"><?php echo $row['kode_booking']; ?></span>
                
                <div class="seat-info-container">
                    <div class="seat-item">
                        <span class="section-label">Gerbong</span>
                        <span class="big-info"><?php echo $gerbong; ?></span>
                    </div>
                    <div class="seat-item">
                        <span class="section-label">Kursi</span>
                        <span class="big-info"><?php echo $no_kursi; ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="barcode-container">
            <label class="section-label">SCAN AT BOARDING GATE</label>
            <svg class="barcode-item" data-code="<?php echo $row['kode_booking'] . $row['nomor_identitas']; ?>"></svg>
        </div>
    </div>
    <?php endwhile; ?>

    <script>
        document.querySelectorAll('.barcode-item').forEach(function(svg) {
            JsBarcode(svg, svg.getAttribute('data-code'), {
                format: "CODE128",
                width: 1.5,
                height: 45,
                displayValue: false,
                lineColor: "#2d3436"
            });
        });
    </script>

</body>
</html>