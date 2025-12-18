<?= $this->extend('layout/page_layout') ?>

<?= $this->section('content') ?>

<section class="py-5 bg-light">
	<div class="container text-center">
		<h2 class="display-4 fw-bold text-primary mb-3">Selamat Datang di Portal Resmi CV Sumber Jaya</h2>
		<p class="lead text-secondary mx-auto" style="max-width: 800px;">
			Kami adalah perusahaan terdepan yang berfokus pada **Solusi Manufaktur & Distribusi Bahan Baku**. Kami siap
			menjadi mitra andal Anda dalam mencapai efisiensi dan kualitas tinggi.
		</p>
		<hr class="my-4 w-25 mx-auto border-primary">
	</div>
</section>

<section class="py-5">
	<div class="container">
		<div class="row align-items-center">

			<div class="col-md-6 mb-4 mb-md-0">
				<div class="d-flex justify-content-center align-items-center overflow-hidden rounded"
					style="min-height: 350px;">
					<img src="<?= base_url('images/hero.webp') ?>" alt="Gambar Perusahaan" class="img-fluid"
						style="width: 100%; height: 100%; object-fit: cover;">
				</div>
			</div>
			<div class="col-md-6">
				<h3 class="h2 text-primary fw-bold mb-4">Visi & Misi Perusahaan</h3>

				<h4 class="h5 text-dark">Visi:</h4>
				<p>Menjadi pemimpin pasar nasional dalam penyediaan bahan baku berkualitas tinggi yang berkelanjutan
					(sustainable), mendorong inovasi di setiap lini industri mitra.</p>

				<h4 class="h5 text-dark mt-4">Misi:</h4>
				<ul class="list-unstyled">
					<li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Membangun rantai pasok yang
						efisien dan transparan.</li>
					<li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Menerapkan standar kualitas
						internasional di setiap produk.</li>
					<li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Memberikan pelatihan SDM yang
						kompeten dan berintegritas.</li>
				</ul>
			</div>
		</div>
	</div>
</section>

<section class="py-5 bg-primary text-white">
	<div class="container text-center">
		<h3 class="h2 mb-5 fw-bold">Kenapa Memilih CV Sumber Jaya?</h3>

		<div class="row">
			<div class="col-lg-4 mb-4">
				<i class="fas fa-gem fa-3x mb-3"></i>
				<h4 class="h5 fw-bold">Kualitas Terjamin</h4>
				<p>Kami hanya mendistribusikan produk yang telah melewati kontrol kualitas ketat, menjamin mutu dan
					konsistensi yang Anda butuhkan.</p>
			</div>

			<div class="col-lg-4 mb-4">
				<i class="fas fa-cogs fa-3x mb-3"></i>
				<h4 class="h5 fw-bold">Solusi Terintegrasi</h4>
				<p>Tim ahli kami memberikan konsultasi dan solusi terintegrasi, bukan hanya menjual produk, tetapi juga
					menjadi mitra strategis Anda.</p>
			</div>

			<div class="col-lg-4 mb-4">
				<i class="fas fa-chart-line fa-3x mb-3"></i>
				<h4 class="h5 fw-bold">Efisiensi Biaya</h4>
				<p>Dengan rantai pasok yang optimal, kami mampu menawarkan harga yang kompetitif tanpa mengorbankan
					kualitas produk.</p>
			</div>
		</div>
	</div>
</section>


<?= $this->endSection() ?>