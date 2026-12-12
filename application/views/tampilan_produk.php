<main class="product-page">
	<section class="product-hero mb-4" aria-labelledby="product-title">
		<div class="product-hero-copy">
			<p class="product-eyebrow"><i class="fas fa-box-open mr-2" aria-hidden="true"></i> Tunhar Vocation Gallery</p>
			<h1 id="product-title">Kelola Produk</h1>
			<p class="product-intro">Atur katalog produk toko Anda dengan lebih mudah dari satu tempat.</p>
		</div>
		<div class="product-hero-icon" aria-hidden="true">
			<i class="fas fa-boxes"></i>
		</div>
	</section>

	<section class="product-toolbar mb-4" aria-label="Aksi produk">
		<div class="product-toolbar-copy">
			<div class="product-toolbar-icon" aria-hidden="true">
				<i class="fas fa-layer-group"></i>
			</div>
			<div>
				<h2>Katalog Produk</h2>
				<p>Tambahkan produk untuk mulai mengelola katalog toko.</p>
			</div>
		</div>
		<button type="button" class="btn product-add-button" data-toggle="modal" data-target="#exampleModal">
			<i class="fas fa-plus mr-2" aria-hidden="true"></i>Tambah Produk
		</button>
	</section>

	<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content product-modal">
				<div class="modal-header product-modal-header">
					<div>
						<p class="product-modal-eyebrow">Katalog Produk</p>
						<h5 class="modal-title" id="exampleModalLabel">Tambah Produk</h5>
					</div>
					<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body product-modal-body">
					<form>
						<div class="form-group">
							<label for="exampleInputEmail1">Email address</label>
							<input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
							<small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
						</div>
						<div class="form-group">
							<label for="exampleInputPassword1">Password</label>
							<input type="password" class="form-control" id="exampleInputPassword1">
						</div>
						<div class="form-group form-check">
							<input type="checkbox" class="form-check-input" id="exampleCheck1">
							<label class="form-check-label" for="exampleCheck1">Check me out</label>
						</div>
						<div class="modal-footer product-modal-footer">
							<button type="button" class="btn btn-light" data-dismiss="modal">Close</button>
							<button type="submit" class="btn product-add-button">Save changes</button>
						</div>
					</form>
				</div>

			</div>
		</div>
	</div>
</main>
