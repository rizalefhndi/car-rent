<style>
/* Header styling */
.page-header {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 30px;
}

.page-header img {
    width: 50px; /* Ukuran ikon */
}

.page-header h2 {
    font-weight: bold;
    font-size: 28px;
    color: #333;
}

/* Styling card mobil */
.container-cars {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    justify-content: center;
}

.thumbnail {
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s ease;
}

.thumbnail:hover {
    transform: translateY(-5px);
}

.thumbnail img {
    height: 270px; 
    object-fit: cover;
    border-top-left-radius: 15px;
    border-top-right-radius: 15px;
}

.caption {
    padding: 15px;
}

.caption h4 {
    font-size: 20px;
    font-weight: bold;
    color: #444;
}

.caption h5 {
    font-size: 16px;
    color: #666;
}

.caption .label {
    font-size: 14px;
    padding: 5px 10px;
    border-radius: 5px;
}

/* Tombol styling */
.btn-primary {
    background-color: #007bff;
    border: none;
    padding: 10px 15px;
    font-size: 16px;
    border-radius: 5px;
    transition: background 0.3s ease;
}

.btn-primary:hover {
    background-color: #0056b3;
}

.btn[disabled] {
    background: gray !important;
    cursor: not-allowed;
}
</style>


<!-- Banner Section -->
<div class="banner">
	<div class="container">
		<div class="row">
			<div class="col-md-6">
				<h1>Sewa & Rental Mobil Terbaik di Kawasan Surabaya</h1>
				<p class="lead">Selamat datang di Rental Mobil Huda. Kami menyediakan mobil kualitas terbaik dengan harga terjangkau. Selalu siap melayani kebutuhanmu untuk sewa mobil selama 24 jam.</p>
				<a href="#mobilist" class="btn btn-success btn-lg">Mulai Sewa Mobil</a>
			</div>
			<div class="col-md-6">
				<img src="assets/img/img_car.png" alt="Mercedes Car" class="img-responsive car-img">
			</div>
		</div>
	</div>
</div>
<div class="page-header">
    <img src="assets/img/logo.png" alt="Logo">
    <h2>SEWA MOBIL</h2>
</div>


<div class="container-cars" id="mobilist">
    <?php 
    $query = $connection->query("SELECT * FROM mobil JOIN jenis USING(id_jenis)"); 
    while ($row = $query->fetch_assoc()): ?>
        <div class="thumbnail">
            <a href="assets/img/mobil/<?=$row['gambar']?>" class="fancybox">
                <img src="assets/img/mobil/<?=$row['gambar']?>" alt="<?=$row['nama_mobil']?>">
            </a>
            <div class="caption text-center">
                <h4><?=$row["nama_mobil"]?></h4>
                <h5>Rp.<?=number_format($row["harga"])?>,- <?=$row["nama"]?> - <?=$row["merk"]?></h5>
                <h6><?=$row["no_mobil"]?></h6>
                <span class="label label-<?=($row['status']) ? "success" : "danger" ?>">
                    <?=($row['status']) ? "Tersedia" : "Tidak Tersedia" ?>
                </span>
                <p>
                    <br>
                    <a href="<?=($row['status']) ? "?page=transaksi&id=$row[id_mobil]" : "#" ?>" 
                       class="btn btn-primary" <?=($row['status']) ?: "disabled" ?>>
                       Sewa Sekarang!
                    </a>
                </p>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<script type="text/javascript">
$(document).ready(function(){
	$(".fancybox").fancybox({
		openEffect  : 'none',
		closeEffect : 'none',
		iframe : {
			preload: false
		}
	});
	$(".various").fancybox({
		maxWidth    : 800,
		maxHeight    : 600,
		fitToView    : false,
		width        : '70%',
		height        : '70%',
		autoSize    : false,
		closeClick    : false,
		openEffect    : 'none',
		closeEffect    : 'none'
	});
	$('.fancybox-media').fancybox({
		openEffect  : 'none',
		closeEffect : 'none',
		helpers : {
			media : {}
		}
	});
});
</script>

