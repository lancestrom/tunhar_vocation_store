<main class="transaction-page">
	<section class="transaction-hero mb-4" aria-labelledby="transaction-title">
		<div class="transaction-hero-copy">
			<p class="transaction-eyebrow"><i class="fas fa-receipt mr-2" aria-hidden="true"></i> Tunhar Vocation Gallery</p>
			<h1 id="transaction-title">Kelola Transaksi</h1>
			<p class="transaction-intro">Kelola aktivitas transaksi toko Anda dengan lebih mudah dari satu tempat.</p>
		</div>
		<div class="transaction-hero-icon" aria-hidden="true">
			<i class="fas fa-cash-register"></i>
		</div>
	</section>

	<section class="transaction-toolbar mb-4" aria-label="Aksi transaksi">
		<div class="transaction-toolbar-copy">
			<div class="transaction-toolbar-icon" aria-hidden="true">
				<i class="fas fa-file-invoice-dollar"></i>
			</div>
			<div>
				<h2>Manajemen Transaksi</h2>
				<p>Mulai pencatatan transaksi toko Anda.</p>
			</div>
		</div>
		<button type="button" class="btn transaction-add-button" data-toggle="modal" data-target="#exampleModal">
			<i class="fas fa-plus mr-2" aria-hidden="true"></i>Tambah Transaksi
		</button>
	</section>
	<div class="card transaction-table-card">
		<div class="transaction-table-controls">
			<label for="transactionPageSize">Tampilkan</label>
			<select id="transactionPageSize" class="form-control form-control-sm">
				<option value="10" selected>10</option>
				<option value="50">50</option>
				<option value="all">Semua</option>
			</select>
			<span>transaksi</span>
		</div>
		<div class="table-responsive">
			<table class="table table-bordered transaction-table" id="transactionTable" width="100%" cellspacing="0">
				<caption class="sr-only">Daftar transaksi</caption>
				<thead>
					<tr>
						<th scope="col" class="text-center">#</th>
						<th scope="col">ID Pelanggan</th>
						<th scope="col">Total Harga</th>
						<th scope="col">Waktu Transaksi</th>
						<th scope="col" class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($transaksi)) { ?>
						<?php
						$no = 1;
						foreach ($transaksi as $row) {
						?>
							<tr data-transaction-row>
								<td class="transaction-row-number text-center"><?= $no++ ?></td>
								<td><span class="transaction-id"><?= html_escape($row['id_pelanggan']) ?></span></td>
								<td class="transaction-price">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
								<td class="transaction-timestamp"><?= html_escape($row['timestamp']) ?></td>
								<td class="text-center">
									<a
										href="<?= base_url('Dashboard/kwitansi/' . rawurlencode($row['id_pelanggan'])) ?>"
										class="btn btn-primary transaction-receipt-button"
										title="Lihat dan cetak kwitansi"
										aria-label="Lihat dan cetak kwitansi">
										<i class="fas fa-receipt" aria-hidden="true"></i>
									</a>
									<a
										href="<?= base_url('Dashboard/hapus_transaksi/' . $row['id_pelanggan']) ?>"
										class="btn btn-danger transaction-delete-button"
										title="Hapus transaksi"
										aria-label="Hapus transaksi"
										onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">
										<i class="fas fa-trash" aria-hidden="true"></i>
									</a>
								</td>
							</tr>
						<?php } ?>
					<?php } else { ?>
						<tr>
							<td colspan="5" class="transaction-empty-state">
								<span class="transaction-empty-icon"><i class="fas fa-receipt" aria-hidden="true"></i></span>
								<strong>Belum ada transaksi</strong>
								<span>Transaksi yang tercatat akan tampil di sini.</span>
							</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
		<div class="transaction-table-footer">
			<p id="transactionTableInfo" class="transaction-table-info" aria-live="polite"></p>
			<nav aria-label="Navigasi halaman transaksi">
				<ul id="transactionTablePagination" class="pagination pagination-sm mb-0"></ul>
			</nav>
		</div>
	</div>

	<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<div class="modal-content transaction-modal">
				<div class="modal-header transaction-modal-header">
					<div>
						<p class="transaction-modal-eyebrow">Manajemen Transaksi</p>
						<h5 class="modal-title" id="exampleModalLabel">Tambah Transaksi</h5>
					</div>
					<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body transaction-modal-body text-center">
					<form action="<?= base_url('Dashboard/simpan_transaksi') ?>" method="post" class="transaction-form">


						<input type="text" name="id_pelanggan" value="<?= rand(111111, 999999) ?>" hidden>


						<?php if ($this->session->flashdata('transaction_error')) { ?>
							<div class="alert alert-danger" role="alert">
								<?= html_escape($this->session->flashdata('transaction_error')) ?>
							</div>
						<?php } ?>
						<div class="form-group">
							<label for="produkTransaksi">Pilih Produk (bisa lebih dari satu)</label>
							<select id="produkTransaksi" class="form-control" multiple size="5" aria-describedby="produkTransaksiHelp">
								<?php foreach (get_instance()->Model_produk->dataProduk() as $row) { ?>
									<option
										value="<?= html_escape($row['kode_barang']) ?>"
										data-nama="<?= html_escape($row['nama_barang']) ?>"
										data-harga="<?= html_escape($row['harga']) ?>"
										data-stok="<?= html_escape($row['kuantitas']) ?>">
										<?= html_escape($row['kode_barang']) ?> | <?= html_escape($row['nama_barang']) ?> | Rp <?= number_format($row['harga'], 0, ',', '.') ?> | Kuantitas: <?= html_escape($row['kuantitas']) ?>
									</option>
								<?php } ?>
							</select>
							<small id="produkTransaksiHelp" class="form-text text-muted">
								Tahan Ctrl (Windows) atau Command (Mac) untuk memilih beberapa produk.
							</small>
						</div>
						<div class="table-responsive text-left">
							<div class="d-flex justify-content-between align-items-center mb-3">
								<h6 class="mb-0">Keranjang Pesanan</h6>
								<button id="tambahKeKeranjang" type="button" class="btn btn-outline-primary">
									<i class="fas fa-cart-plus mr-1" aria-hidden="true"></i>Tambah Pesanan
								</button>
							</div>
							<table class="table table-bordered table-sm mb-0 transaction-cart-table">
								<thead>
									<tr>
										<th scope="col" class="text-nowrap">ID Transaksi</th>
										<th scope="col" class="text-nowrap">Kode Barang</th>
										<th scope="col">Nama Barang</th>
										<th scope="col" class="text-nowrap">Harga</th>
										<th scope="col" class="text-nowrap">Kuantitas</th>
										<th scope="col" class="text-center">Aksi</th>
									</tr>
								</thead>
								<tbody id="isiKeranjang">
									<tr id="keranjangKosong">
										<td colspan="6" class="text-center text-muted">Keranjang masih kosong.</td>
									</tr>
								</tbody>
								<tfoot>
									<tr>
										<th colspan="3" class="text-right">Total</th>
										<th id="totalKeranjang">Rp 0</th>
										<th></th>
										<th></th>
									</tr>
								</tfoot>
							</table>
						</div>
						<button id="simpanTransaksi" type="submit" class="btn btn-primary" disabled>
							Simpan Transaksi
						</button>
					</form>
				</div>
				<div class="modal-footer transaction-modal-footer">
					<button type="button" class="btn btn-light" data-dismiss="modal">Tutup</button>
				</div>
			</div>
		</div>
	</div>
</main>

<script>
	(function() {
		var productSelect = document.getElementById('produkTransaksi');
		var addButton = document.getElementById('tambahKeKeranjang');
		var cartBody = document.getElementById('isiKeranjang');
		var totalCell = document.getElementById('totalKeranjang');
		var submitButton = document.getElementById('simpanTransaksi');
		var transactionForm = productSelect && productSelect.form;

		if (!productSelect || !addButton || !cartBody || !totalCell || !submitButton || !transactionForm) {
			return;
		}

		var cart = [];
		var formatPrice = function(price) {
			return 'Rp ' + Number(price).toLocaleString('id-ID');
		};

		var renderCart = function() {
			cartBody.textContent = '';
			var total = 0;

			cart.forEach(function(item, index) {
				var row = document.createElement('tr');
				var idCell = document.createElement('td');
				var codeCell = document.createElement('td');
				var nameCell = document.createElement('td');
				var priceCell = document.createElement('td');
				var quantityCell = document.createElement('td');
				var actionCell = document.createElement('td');
				var removeButton = document.createElement('button');
				var idInput = document.createElement('input');
				var codeInput = document.createElement('input');
				var quantityInput = document.createElement('input');
				var quantityHiddenInput = document.createElement('input');

				idCell.className = 'text-nowrap';
				idCell.textContent = item.id;
				idInput.type = 'hidden';
				idInput.name = 'id_transaksi[]';
				idInput.value = item.id;
				idCell.appendChild(idInput);
				codeCell.className = 'text-nowrap';
				codeCell.textContent = item.code;
				nameCell.textContent = item.name;
				priceCell.className = 'text-nowrap';
				priceCell.textContent = formatPrice(item.price);
				quantityCell.className = 'text-nowrap';
				quantityInput.type = 'number';
				quantityInput.className = 'form-control form-control-sm';
				quantityInput.min = '1';
				quantityInput.max = String(item.stock);
				quantityInput.value = String(item.quantity);
				quantityInput.style.width = '90px';
				quantityInput.setAttribute('aria-label', 'Kuantitas ' + item.name);
				quantityInput.addEventListener('input', function() {
					var quantity = parseInt(quantityInput.value, 10);
					if (!isFinite(quantity) || quantity < 1) {
						item.quantity = 1;
						quantityHiddenInput.value = '1';
					} else {
						if (quantity > item.stock) {
							quantity = item.stock;
							quantityInput.value = String(item.stock);
						}
						item.quantity = quantity;
						quantityHiddenInput.value = String(quantity);
					}
					totalCell.textContent = formatPrice(cart.reduce(function(sum, cartItem) {
						return sum + (Number(cartItem.price) * cartItem.quantity);
					}, 0));
				});
				quantityInput.addEventListener('change', function() {
					var quantity = parseInt(quantityInput.value, 10);
					if (!isFinite(quantity) || quantity < 1) {
						quantity = 1;
					}
					if (quantity > item.stock) {
						quantity = item.stock;
					}
					quantityInput.value = String(quantity);
					item.quantity = quantity;
					quantityHiddenInput.value = String(quantity);
					totalCell.textContent = formatPrice(cart.reduce(function(sum, cartItem) {
						return sum + (Number(cartItem.price) * cartItem.quantity);
					}, 0));
				});
				quantityHiddenInput.type = 'hidden';
				quantityHiddenInput.name = 'kuantitas[]';
				quantityHiddenInput.value = String(item.quantity);
				quantityCell.appendChild(quantityInput);
				quantityCell.appendChild(quantityHiddenInput);
				removeButton.type = 'button';
				removeButton.className = 'btn btn-sm btn-outline-danger';
				removeButton.textContent = 'Hapus';
				removeButton.addEventListener('click', function() {
					cart = cart.filter(function(cartItem, cartIndex) {
						return cartIndex !== index;
					});
					renderCart();
				});
				codeInput.type = 'hidden';
				codeInput.name = 'kode_barang[]';
				codeInput.value = item.code;
				codeCell.appendChild(codeInput);
				actionCell.appendChild(removeButton);
				row.appendChild(idCell);
				row.appendChild(codeCell);
				row.appendChild(nameCell);
				row.appendChild(priceCell);
				row.appendChild(quantityCell);
				row.appendChild(actionCell);
				cartBody.appendChild(row);
				total += Number(item.price) * item.quantity;
			});

			if (cart.length === 0) {
				var emptyRow = document.createElement('tr');
				var emptyCell = document.createElement('td');
				emptyCell.colSpan = 6;
				emptyCell.className = 'text-center text-muted';
				emptyCell.textContent = 'Keranjang masih kosong.';
				emptyRow.appendChild(emptyCell);
				cartBody.appendChild(emptyRow);
			}

			totalCell.textContent = formatPrice(total);
			submitButton.disabled = cart.length === 0;
		};

		var createTransactionId = function() {
			var id;
			do {
				id = String(Math.floor(Math.random() * 888889) + 111111);
			} while (cart.some(function(item) {
					return item.id === id;
				}));
			return id;
		};

		addButton.addEventListener('click', function() {
			var addedProduct = false;

			for (var i = 0; i < productSelect.options.length; i++) {
				var selectedOption = productSelect.options[i];
				if (!selectedOption.selected) {
					continue;
				}

				var code = selectedOption.value;
				if (code) {
					var existingItem = cart.find(function(cartItem) {
						return cartItem.code === code;
					});
					var stock = parseInt(selectedOption.getAttribute('data-stok') || '0', 10);
					if (stock < 1) {
						continue;
					}
					if (existingItem) {
						if (existingItem.quantity < stock) {
							existingItem.quantity += 1;
						}
					} else {
						cart.push({
							id: createTransactionId(),
							code: code,
							name: selectedOption.getAttribute('data-nama') || '',
							price: selectedOption.getAttribute('data-harga') || 0,
							quantity: 1,
							stock: stock
						});
					}
					addedProduct = true;
				}
				selectedOption.selected = false;
			}

			if (addedProduct) {
				renderCart();
			}
		});

		transactionForm.addEventListener('submit', function(event) {
			if (cart.length === 0) {
				event.preventDefault();
			}
		});
	})();
</script>

<script>
	(function() {
		var table = document.getElementById('transactionTable');
		var pageSizeSelect = document.getElementById('transactionPageSize');
		var info = document.getElementById('transactionTableInfo');
		var pagination = document.getElementById('transactionTablePagination');

		if (!table || !pageSizeSelect || !info || !pagination) {
			return;
		}

		var rows = Array.prototype.slice.call(table.querySelectorAll('tbody tr[data-transaction-row]'));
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
			currentPage = Math.min(currentPage, totalPages);

			var startIndex = pageSize === Infinity ? 0 : (currentPage - 1) * pageSize;
			var endIndex = pageSize === Infinity ? totalRows : Math.min(startIndex + pageSize, totalRows);

			rows.forEach(function(row, index) {
				row.hidden = index < startIndex || index >= endIndex;
				if (!row.hidden) {
					row.querySelector('.transaction-row-number').textContent = String(index + 1);
				}
			});

			info.textContent = totalRows === 0 ?
				'Menampilkan 0 dari 0 transaksi' :
				'Menampilkan ' + (startIndex + 1) + '–' + endIndex + ' dari ' + totalRows + ' transaksi';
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
	})();
</script>