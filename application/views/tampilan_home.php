<main class="home-dashboard">
	<section class="home-hero mb-4" aria-labelledby="home-title">
		<div class="home-hero-copy">
			<p class="home-eyebrow"><i class="fas fa-store mr-2" aria-hidden="true"></i> Tunhar Vocation Gallery</p>
			<h1 id="home-title">Selamat datang di sistem kasir</h1>
			<p class="home-intro">Kelola aktivitas toko dan pantau ringkasan operasional Anda dari satu tempat.</p>
		</div>
		<div class="home-logo-wrap">
			<img
				class="home-logo"
				src="<?= base_url('assets/image/tunhar vocation gallery.jpeg') ?>"
				alt="Logo Tunhar Vocation Gallery">
		</div>
	</section>

	<section aria-label="Ringkasan toko">
		<div class="row">
			<div class="col-md-6 mb-4">
				<article class="card home-stat-card home-stat-products h-100">
					<div class="card-body d-flex align-items-center">
						<div class="home-stat-icon" aria-hidden="true">
							<i class="fas fa-box-open"></i>
						</div>
						<div>
							<p class="home-stat-label">Produk</p>
							<p class="home-stat-value"><?= $produk['jumlah'] ?> <span>Produk</span></p>
						</div>
					</div>
				</article>
			</div>
			<div class="col-md-6 mb-4">
				<article class="card home-stat-card home-stat-transactions h-100">
					<div class="card-body d-flex align-items-center">
						<div class="home-stat-icon" aria-hidden="true">
							<i class="fas fa-receipt"></i>
						</div>
						<div>
							<p class="home-stat-label">Transaksi</p>
							<p class="home-stat-value">Rp <?= number_format($transaksi['jumlah'], 0, ',', '.') ?></p>
						</div>
					</div>
				</article>
			</div>
		</div>
	</section>
</main>