<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pilih Kursi Kereta - CC206</title>
    <style>
        body {
            margin: 0; font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), 
                        url('https://upload.wikimedia.org/wikipedia/commons/f/f2/Lokomotif_CC206_13_55.jpg');
            background-size: cover; background-attachment: fixed; color: white;
        }
        .container { max-width: 1000px; margin: 30px auto; display: flex; gap: 20px; padding: 20px; }
        
        /* Bagian Form */
        .form-section { flex: 2; background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); padding: 25px; border-radius: 15px; }
        
        /* Bagian Denah Kursi */
        .seat-section { flex: 1; background: rgba(0,0,0,0.5); padding: 20px; border-radius: 15px; text-align: center; }
        
        .grid-seats {
            display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; 
            background: #eee; padding: 15px; border-radius: 10px; margin-top: 15px;
        }
        .seat {
            width: 35px; height: 35px; background: white; border: 2px solid #ccc;
            border-radius: 5px; cursor: pointer; color: #333; font-weight: bold;
            display: flex; align-items: center; justify-content: center; font-size: 12px;
        }
        .seat.selected { background: #f26522; color: white; border-color: #d35400; }
        .seat.aisle { visibility: hidden; } /* Jalan tengah */

        .penumpang-item { background: rgba(255,255,255,0.05); padding: 15px; border-radius: 8px; margin-bottom: 10px; border: 1px solid rgba(255,255,255,0.1); }
        .input-group { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 10px; margin-top: 5px; }
        input, select { padding: 10px; border-radius: 5px; border: none; }
        
        .btn-submit { background: #f26522; color: white; width: 100%; padding: 15px; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; margin-top: 20px; }
    </style>
</head>
<body>

<div class="container">
    <!-- Form Input -->
    <div class="form-section">
        <h2>Pemesanan Tiket</h2>
        <form action="simpan_pesanan.php" method="POST" id="bookingForm">
            <input type="hidden" name="id_jadwal" value="<?php echo $_GET['id'] ?? '1'; ?>">
            
            <label>Nama Pemesan</label><br>
            <input type="text" name="nama_pemesan" style="width:96%" required><br><br>

            <div id="penumpang-container">
                <div class="penumpang-item" id="p_1">
                    <label>Penumpang 1</label>
                    <div class="input-group">
                        <input type="text" name="p_nama[]" placeholder="Nama Lengkap" required>
                        <select name="p_tipe[]">
                            <option value="Dewasa">Dewasa</option>
                            <option value="Anak">Anak</option>
                        </select>
                        <input type="text" name="p_kursi[]" id="input_kursi_1" placeholder="Pilih Kursi" readonly required>
                    </div>
                    <input type="hidden" name="p_nik[]" placeholder="NIK" value="0000000000"> <!-- Default NIK -->
                </div>
            </div>

            <button type="button" onclick="tambahPenumpang()" style="padding:5px 10px; cursor:pointer">+ Tambah Orang</button>
            <button type="submit" name="pesan" class="btn-submit">KONFIRMASI PEMESANAN</button>
        </form>
    </div>

    <!-- Denah Kursi -->
    <div class="seat-section">
        <h3>Denah Gerbong 1</h3>
        <p style="font-size:11px">Klik kursi untuk penumpang yang aktif</p>
        <div class="grid-seats">
            <?php 
            for($i=1; $i<=40; $i++) {
                echo "<div class='seat' onclick='pilihKursi(this, \"$i\")'>$i</div>";
                if ($i % 2 == 0 && $i % 4 != 0) echo "<div class='seat aisle'></div>";
            }
            ?>
        </div>
    </div>
</div>

<script>
    let currentFocus = 1; // Penumpang mana yang lagi dipilih kursinya
    let totalPenumpang = 1;

    // Klik input kursi dulu baru pilih di denah
    document.getElementById('input_kursi_1').onclick = function() { currentFocus = 1; alert("Silahkan klik nomor kursi di denah"); };

    function tambahPenumpang() {
        totalPenumpang++;
        const container = document.getElementById('penumpang-container');
        const div = document.createElement('div');
        div.className = 'penumpang-item';
        div.id = 'p_' + totalPenumpang;
        div.innerHTML = `
            <label>Penumpang ${totalPenumpang}</label>
            <div class="input-group">
                <input type="text" name="p_nama[]" placeholder="Nama Lengkap" required>
                <select name="p_tipe[]"><option value="Dewasa">Dewasa</option><option value="Anak">Anak</option></select>
                <input type="text" name="p_kursi[]" id="input_kursi_${totalPenumpang}" placeholder="Pilih Kursi" readonly required onclick="setFocus(${totalPenumpang})">
            </div>
            <input type="hidden" name="p_nik[]" value="0000000000">
        `;
        container.appendChild(div);
    }

    function setFocus(id) {
        currentFocus = id;
        alert("Pilih kursi untuk Penumpang " + id);
    }

    function pilihKursi(el, no) {
        // Cek kalau kursi sudah diambil
        if (el.classList.contains('selected')) {
            alert("Kursi sudah dipilih!");
            return;
        }
        
        // Masukin nomor ke input yang lagi aktif
        document.getElementById('input_kursi_' + currentFocus).value = "EKS-1 / " + no;
        el.classList.add('selected');
        el.style.background = "#f26522";
        el.style.color = "white";
    }
</script>

</body>
</html>