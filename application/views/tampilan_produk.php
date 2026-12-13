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

	<?php if ($this->session->flashdata('product_error')) { ?>
		<div class="alert alert-danger" role="alert">
			<?= html_escape($this->session->flashdata('product_error')) ?>
		</div>
	<?php } ?>

	<div class="card product-table-card">
		<div class="product-table-controls">
			<label for="productPageSize">Tampilkan</label>
			<select id="productPageSize" class="form-control form-control-sm">
				<option value="10" selected>10</option>
				<option value="50">50</option>
				<option value="all">Semua</option>
			</select>
			<span>data</span>
		</div>
		<div class="table-responsive">
			<table class="table table-bordered product-table" id="dataTable" width="100%" cellspacing="0">
				<thead>
					<tr>
						<th scope="col" class="text-center">#</th>
						<th scope="col">ID Produk</th>
						<th scope="col">Kode Barang</th>
						<th scope="col">Nama Barang</th>
						<th scope="col">Harga</th>
						<th scope="col">Kuantitas</th>
						<th scope="col" class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($produk)) { ?>
						<?php
						$no = 1;
						foreach ($produk as $row) {
						?>
							<tr data-product-row>
								<td class="product-row-number text-center"><?= $no++ ?></td>
								<td><span class="product-id"><?= html_escape($row['id_produk']) ?></span></td>
								<td><span class="product-code"><?= html_escape($row['kode_barang']) ?></span></td>
								<td class="product-name"><?= html_escape($row['nama_barang']) ?></td>
								<td class="product-price">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
								<td class="product-quantity"><?= html_escape($row['kuantitas']) ?></td>
								<td class="text-center">
									<button
										type="button"
										class="btn btn-primary product-edit-button"
										title="Edit produk"
										aria-label="Edit produk <?= html_escape($row['nama_barang']) ?>"
										data-edit-product
										data-id="<?= html_escape($row['id_produk']) ?>"
										data-code="<?= html_escape($row['kode_barang']) ?>"
										data-name="<?= html_escape($row['nama_barang']) ?>"
										data-price="<?= html_escape($row['harga']) ?>"
										data-quantity="<?= html_escape($row['kuantitas']) ?>"
										data-toggle="modal"
										data-target="#editProdukModal">
										<i class="fas fa-edit" aria-hidden="true"></i>
									</button>
									<a
										href="<?= base_url('Dashboard/hapus_produk/' . $row['id_produk']) ?>"
										class="btn product-delete-button"
										title="Hapus produk"
										aria-label="Hapus produk"
										onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
										<i class="fas fa-trash" aria-hidden="true"></i>
									</a>
								</td>
							</tr>
						<?php } ?>
					<?php } else { ?>
						<tr>
							<td colspan="7" class="product-empty-state">
								<span class="product-empty-icon"><i class="fas fa-box-open" aria-hidden="true"></i></span>
								<strong>Belum ada produk</strong>
								<span>Produk yang ditambahkan akan tampil di sini.</span>
							</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
		<div class="product-table-footer">
			<p id="productTableInfo" class="product-table-info" aria-live="polite"></p>
			<nav aria-label="Navigasi halaman produk">
				<ul id="productTablePagination" class="pagination pagination-sm mb-0"></ul>
			</nav>
		</div>
	</div>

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
					<form action="<?= base_url('Dashboard/simpan_produk') ?>" method="POST">
						<div class="form-group">
							<label>Masukan Kode Produk</label>
							<input type="text" class="form-control" name="kode_barang">
						</div>
						<div class="form-group">
							<label>Masukan Nama Produk</label>
							<input type="text" class="form-control" name="nama_barang">
						</div>
						<div class="form-group">
							<label>Masukan Harga Produk</label>
							<input type="text" class="form-control" id="harga-display" inputmode="numeric" autocomplete="off" aria-label="Harga produk dalam Rupiah">
							<input type="hidden" name="harga" id="harga">
						</div>
						<div class="form-group">
							<label>Masukan Kuantitas Produk</label>
							<input type="number" class="form-control" name="kuantitas">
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

	<div class="modal fade" id="editProdukModal" tabindex="-1" aria-labelledby="editProdukModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content product-modal">
				<div class="modal-header product-modal-header">
					<div>
						<p class="product-modal-eyebrow">Katalog Produk</p>
						<h5 class="modal-title" id="editProdukModalLabel">Edit Produk</h5>
					</div>
					<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body product-modal-body">
					<form action="<?= base_url('Dashboard/ubah_produk') ?>" method="POST" id="editProdukForm">
						<input type="hidden" name="id_produk" id="edit-id-produk">
						<div class="form-group">
							<label for="edit-kode-barang">Kode Produk</label>
							<input type="text" class="form-control" name="kode_barang" id="edit-kode-barang" required>
						</div>
						<div class="form-group">
							<label for="edit-nama-barang">Nama Produk</label>
							<input type="text" class="form-control" name="nama_barang" id="edit-nama-barang" required>
						</div>
						<div class="form-group">
							<label for="edit-harga-display">Harga Produk</label>
							<input type="text" class="form-control" id="edit-harga-display" inputmode="numeric" autocomplete="off" aria-label="Harga produk dalam Rupiah">
							<input type="hidden" name="harga" id="edit-harga">
						</div>
						<div class="form-group">
							<label for="edit-kuantitas">Kuantitas Produk</label>
							<input type="number" class="form-control" name="kuantitas" id="edit-kuantitas" min="0" required>
						</div>
						<div class="modal-footer product-modal-footer">
							<button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
							<button type="submit" class="btn product-add-button">Simpan Perubahan</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</main>

<script>
	(function() {
		function attachPriceFormatter(priceDisplay, priceValue) {
			if (!priceDisplay || !priceValue) {
				return;
			}
			priceDisplay.addEventListener('input', function() {
				var cursorPosition = priceDisplay.selectionStart;
				var digitsBeforeCursor = priceDisplay.value.slice(0, cursorPosition).replace(/\D/g, '').length;
				var digits = priceDisplay.value.replace(/\D/g, '');
				var formattedDigits = digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
				var formattedValue = digits ? 'Rp ' + formattedDigits : '';
				var nextCursorPosition = digitsBeforeCursor === 0 && digits ?
					3 :
					formattedValue.length;

				if (digitsBeforeCursor > 0) {
					var digitsFound = 0;
					for (var index = 0; index < formattedValue.length; index++) {
						if (/\d/.test(formattedValue.charAt(index))) {
							digitsFound++;
							if (digitsFound === digitsBeforeCursor) {
								nextCursorPosition = index + 1;
								break;
							}
						}
					}
				}

				priceDisplay.value = formattedValue;
				priceValue.value = digits;
				priceDisplay.setSelectionRange(nextCursorPosition, nextCursorPosition);
			});
		}

		attachPriceFormatter(
			document.getElementById('harga-display'),
			document.getElementById('harga')
		);
		var editPriceDisplay = document.getElementById('edit-harga-display');
		var editPriceValue = document.getElementById('edit-harga');
		attachPriceFormatter(editPriceDisplay, editPriceValue);

		Array.prototype.forEach.call(document.querySelectorAll('[data-edit-product]'), function(button) {
			button.addEventListener('click', function() {
				document.getElementById('edit-id-produk').value = button.getAttribute('data-id');
				document.getElementById('edit-kode-barang').value = button.getAttribute('data-code');
				document.getElementById('edit-nama-barang').value = button.getAttribute('data-name');
				document.getElementById('edit-harga').value = button.getAttribute('data-price');
				editPriceDisplay.value = button.getAttribute('data-price')
					.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
				editPriceDisplay.value = editPriceDisplay.value ? 'Rp ' + editPriceDisplay.value : '';
				document.getElementById('edit-kuantitas').value = button.getAttribute('data-quantity');
			});
		});

		var table = document.getElementById('dataTable');
		var pageSizeSelect = document.getElementById('productPageSize');
		var info = document.getElementById('productTableInfo');
		var pagination = document.getElementById('productTablePagination');

		if (!table || !pageSizeSelect || !info || !pagination) {
			return;
		}

		var rows = Array.prototype.slice.call(table.querySelectorAll('tbody tr[data-product-row]'));
		var currentPage = 1;
		var pageSize = 10;

		function createPageButton(label, page, options) {
			var item = document.createElement('li');
			var button = document.createElement('button');
			var settings = options || {};

			item.className = 'page-item' + (settings.active ? ' active' : '') + (settings.disabled ? ' disabled' : '');
			button.type = 'button';
			button.className = 'page-link';
			button.textContent = label;
			button.disabled = Boolean(settings.disabled);

			if (settings.active) {
				button.setAttribute('aria-current', 'page');
			}

			button.addEventListener('click', function() {
				currentPage = page;
				render();
			});
			item.appendChild(button);
			pagination.appendChild(item);
		}

		function render() {
			var totalRows = rows.length;
			var totalPages = pageSize === Infinity ? 1 : Math.max(1, Math.ceil(totalRows / pageSize));
			var startIndex = pageSize === Infinity ? 0 : (currentPage - 1) * pageSize;
			var endIndex = pageSize === Infinity ? totalRows : Math.min(startIndex + pageSize, totalRows);

			currentPage = Math.min(currentPage, totalPages);
			startIndex = pageSize === Infinity ? 0 : (currentPage - 1) * pageSize;
			endIndex = pageSize === Infinity ? totalRows : Math.min(startIndex + pageSize, totalRows);

			rows.forEach(function(row, index) {
				row.hidden = index < startIndex || index >= endIndex;
				if (!row.hidden) {
					row.querySelector('.product-row-number').textContent = String(index + 1);
				}
			});

			info.textContent = totalRows === 0 ?
				'Menampilkan 0 dari 0 produk' :
				'Menampilkan ' + (startIndex + 1) + '–' + endIndex + ' dari ' + totalRows + ' produk';
			pagination.textContent = '';

			if (totalPages <= 1) {
				return;
			}

			createPageButton('Sebelumnya', Math.max(1, currentPage - 1), {
				disabled: currentPage === 1
			});
			var visiblePages = [1, currentPage - 1, currentPage, currentPage + 1, totalPages]
				.filter(function(page, index, pages) {
					return page >= 1 && page <= totalPages && pages.indexOf(page) === index;
				})
				.sort(function(first, second) {
					return first - second;
				});
			var previousPage = 0;

			visiblePages.forEach(function(page) {
				if (page - previousPage > 1) {
					var ellipsis = document.createElement('li');
					ellipsis.className = 'page-item disabled';
					ellipsis.innerHTML = '<span class="page-link" aria-hidden="true">&hellip;</span>';
					pagination.appendChild(ellipsis);
				}
				createPageButton(String(page), page, {
					active: page === currentPage
				});
				previousPage = page;
			});
			createPageButton('Berikutnya', Math.min(totalPages, currentPage + 1), {
				disabled: currentPage === totalPages
			});
		}

		pageSizeSelect.addEventListener('change', function() {
			pageSize = pageSizeSelect.value === 'all' ? Infinity : Number(pageSizeSelect.value);
			currentPage = 1;
			render();
		});

		render();
	}());
</script>