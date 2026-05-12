<?php
// Pastikan tidak ada spasi atau baris kosong sebelum tag <?php ini

// 1. Koneksi ke Database
$conn = new mysqli("localhost", "root", "", "sistem_kereta");

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi ke Database Gagal: " . $conn->connect_error);
}

// 2. Cek apakah tombol pesan sudah diklik
if (isset($_POST['pesan'])) {
    
    // Ambil Data Utama
    $id_jadwal = $_POST['id_jadwal'];
    $nama_pemesan = $_POST['nama_pemesan'];

    // 3. Generate Kode Booking Unik (1 kode untuk 1 rombongan)
    $chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
    $kode_booking = substr(str_shuffle($chars), 0, 6);

    // 4. Ambil Data Penumpang (Array dari Form)
    $list_nama  = $_POST['p_nama'];
    $list_tipe  = $_POST['p_tipe'];
    $list_nik   = $_POST['p_nik'];
    $list_kursi = $_POST['p_kursi']; // DATA DARI DENAH KURSI

    $error_count = 0;

    // 5. Looping Simpan Data Penumpang
    foreach ($list_nama as $index => $nama) {
        // Ambil data berdasarkan urutan index
        $tipe  = $list_tipe[$index];
        $nik   = $list_nik[$index];
        $kursi = $list_kursi[$index]; // Mengambil nomor kursi hasil klik di denah

        // Query Insert
        $sql = "INSERT INTO pemesanan_tiket 
                (kode_booking, id_jadwal, nama_penumpang, nomor_identitas, tipe_penumpang, nomor_kursi) 
                VALUES 
                ('$kode_booking', '$id_jadwal', '$nama', '$nik', '$tipe', '$kursi')";
        
        if (!$conn->query($sql)) {
            $error_count++;
        }
    }

    // 6. Finalisasi
    if ($error_count == 0) {
        // Jika semua berhasil masuk
        echo "<script>
                alert('Pemesanan Berhasil! Kode Booking Anda: $kode_booking');
                window.location.href = 'cetak_tiket.php?kode=$kode_booking';
              </script>";
    } else {
        // Jika ada satu saja yang gagal
        echo "Wah, ada yang gagal simpan nih. Error: " . $conn->error;
    }

} else {
    // Kalau orang iseng buka file ini langsung tanpa lewat form
    header("Location: index.php");
    exit();
}

$conn->close();
?>