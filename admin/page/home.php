<?php
// Query untuk mendapatkan statistik mobil
$query_mobil = "SELECT 
    COUNT(*) as total_mobil,
    SUM(CASE WHEN status = '1' THEN 1 ELSE 0 END) as mobil_tersedia,
    SUM(CASE WHEN status = '0' THEN 1 ELSE 0 END) as mobil_disewa
FROM mobil";
$mobil_stats = mysqli_query($connection, $query_mobil);
$mobil_data = mysqli_fetch_assoc($mobil_stats);

// Query untuk mendapatkan statistik pelanggan dan penyewaan aktif
$query_pelanggan = "SELECT COUNT(*) as total_pelanggan FROM pelanggan";
$pelanggan_stats = mysqli_query($connection, $query_pelanggan);
$pelanggan_data = mysqli_fetch_assoc($pelanggan_stats);

$query_sewa_aktif = "SELECT COUNT(DISTINCT id_pelanggan) as sedang_menyewa 
                     FROM transaksi 
                     WHERE konfirmasi = '1'";
$sewa_stats = mysqli_query($connection, $query_sewa_aktif);
$sewa_data = mysqli_fetch_assoc($sewa_stats);

// Query untuk mendapatkan statistik supir
$query_supir = "SELECT 
    COUNT(*) as total_supir,
    SUM(CASE WHEN status = '1' THEN 1 ELSE 0 END) as supir_bertugas
FROM supir";
$supir_stats = mysqli_query($connection, $query_supir);
$supir_data = mysqli_fetch_assoc($supir_stats);

// Query untuk mendapatkan notifikasi
// $query_konfirmasi = "SELECT COUNT(*) as jml_konfirmasi 
//                      FROM transaksi 
//                      WHERE konfirmasi = '0'";
// $konfirmasi_stats = mysqli_query($connection, $query_konfirmasi);
// $konfirmasi_data = mysqli_fetch_assoc($konfirmasi_stats);
// Koneksi ke database (pastikan $connection sudah ada)
$query_konfirmasi = "SELECT COUNT(*) as jml_konfirmasi FROM transaksi WHERE konfirmasi = 1";

// Gunakan prepared statement untuk keamanan
$stmt = mysqli_prepare($connection, $query_konfirmasi);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Ambil data hasil query
$konfirmasi_data = mysqli_fetch_assoc($result);

// Pastikan jumlah yang ditampilkan berupa angka
$jml_konfirmasi = intval($konfirmasi_data['jml_konfirmasi']);


// Query untuk mendapatkan total denda
$query_denda = "SELECT COUNT(*) as jml_denda 
                FROM transaksi 
                WHERE denda > 0";
$denda_stats = mysqli_query($connection, $query_denda);
$denda_data = mysqli_fetch_assoc($denda_stats);

// Query untuk mendapatkan penyewaan yang akan berakhir hari ini
$query_berakhir = "SELECT COUNT(*) as jml_berakhir 
                   FROM transaksi 
                   WHERE status = '1' 
                   AND DATE(tgl_kembali) = CURDATE()";
$berakhir_stats = mysqli_query($connection, $query_berakhir);
$berakhir_data = mysqli_fetch_assoc($berakhir_stats);

// Query untuk mendapatkan total pendapatan hari ini
$query_pendapatan = "SELECT SUM(total_harga) as total_pendapatan 
                     FROM transaksi 
                     WHERE konfirmasi = '1'";
$pendapatan_stats = mysqli_query($connection, $query_pendapatan);
$pendapatan_data = mysqli_fetch_assoc($pendapatan_stats);
?>

<div class="row">
    <!-- Statistik Box -->
    <div class="col-md-3">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Total Mobil</h3>
            </div>
            <div class="panel-body">
                <h3><?php echo $mobil_data['total_mobil']; ?> Unit</h3>
                <p>Status: <?php echo $mobil_data['mobil_tersedia']; ?> Tersedia, 
                          <?php echo $mobil_data['mobil_disewa']; ?> Disewa</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="panel panel-success">
            <div class="panel-heading">
                <h3 class="panel-title">Total Pelanggan</h3>
            </div>
            <div class="panel-body">
                <h3><?php echo $pelanggan_data['total_pelanggan']; ?> Orang</h3>
                <p>Status: <?php echo $sewa_data['sedang_menyewa']; ?> Sedang Menyewa</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="panel panel-info">
            <div class="panel-heading">
                <h3 class="panel-title">Total Supir</h3>
            </div>
            <div class="panel-body">
                <h3><?php echo $supir_data['total_supir']; ?> Orang</h3>
                <p>Status: <?php echo $supir_data['supir_bertugas']; ?> Tersedia</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="panel panel-warning">
            <div class="panel-heading">
                <h3 class="panel-title">Pendapatan Hari Ini</h3>
            </div>
            <div class="panel-body">
                <h3>Rp <?php echo number_format($pendapatan_data['total_pendapatan'],0,',','.'); ?></h3>
                <p>Dari transaksi yang terkonfirmasi</p>
            </div>
        </div>
    </div>
</div>

<!-- Notifikasi dan Menu Cepat -->
<div class="row">
    <!-- Panel Notifikasi -->
    <div class="col-md-6">
        <div class="panel panel-danger">
            <div class="panel-heading">
                <h3 class="panel-title">Perlu Perhatian</h3>
            </div>
            <div class="panel-body">
                <ul class="list-group">
                    <li class="list-group-item">
                        <span class="badge"><?php echo $konfirmasi_data['jml_konfirmasi']; ?></span>
                        Pembayaran belum dikonfirmasi
                    </li>
                    <li class="list-group-item">
                        <span class="badge"><?php echo $denda_data['jml_denda']; ?></span>
                        Transaksi dengan denda
                    </li>
                    <li class="list-group-item">
                        <span class="badge"><?php echo $berakhir_data['jml_berakhir']; ?></span>
                        Penyewaan berakhir hari ini
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Panel Menu Cepat -->
    <div class="col-md-6">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">Menu Cepat</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-xs-6">
                        <a href="?page=supir" class="btn btn-info btn-block">
                            <i class="glyphicon glyphicon-user"></i> Input Supir
                        </a>
                    </div>
                    <div class="col-xs-6">
                        <a href="?page=pelanggan" class="btn btn-success btn-block">
                            <i class="glyphicon glyphicon-user"></i> Input Pelanggan
                        </a>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-xs-12">
                        <a href="?page=mobil" class="btn btn-primary btn-block">
                            <i class="glyphicon glyphicon-car"></i> Input Mobil
                        </a>
                    </div>
                    <!-- <div class="col-xs-6">
                        <a href="?page=lap_konfirmasi" class="btn btn-warning btn-block">
                            <i class="glyphicon glyphicon-list-alt"></i> Lihat Laporan
                        </a>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Selamat Datang Message -->
<div class="row">
    <div class="col-md-12">
        <div class="alert alert-info">
            <h4>Selamat Datang di Sistem Administrasi Rental Mobil Huda</h4>
            <p>Silahkan pilih menu di atas untuk memulai manajemen data rental mobil.</p>
        </div>
    </div>
</div>