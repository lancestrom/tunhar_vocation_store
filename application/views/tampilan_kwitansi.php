<style>
	.receipt-page {
		max-width: 760px;
		margin: 0 auto 2rem;
	}

	.receipt-paper {
		padding: 2.5rem;
		border: 1px solid #e8edf3;
		border-radius: .85rem;
		background: #fff;
		box-shadow: 0 .4rem 1.5rem rgba(58, 59, 69, .08);
		color: #26364a;
	}

	.receipt-heading {
		padding-bottom: 1.5rem;
		border-bottom: 2px solid #1e3a5f;
		text-align: center;
	}

	.receipt-logo {
		display: block;
		width: 88px;
		height: 88px;
		margin: 0 auto .75rem;
		object-fit: contain;
	}

	.receipt-heading h1 {
		margin-bottom: .35rem;
		color: #1e3a5f;
		font-size: 1.5rem;
		font-weight: 800;
	}

	.receipt-heading p,
	.receipt-meta p {
		margin: 0;
		color: #6b7788;
	}

	.receipt-meta {
		display: flex;
		justify-content: space-between;
		gap: 1rem;
		padding: 1.5rem 0;
	}

	.receipt-meta strong {
		color: #26364a;
	}

	.receipt-items {
		width: 100%;
		border-collapse: collapse;
	}

	.receipt-items th,
	.receipt-items td {
		padding: .75rem;
		border-bottom: 1px solid #e8edf3;
		text-align: left;
	}

	.receipt-items th:last-child,
	.receipt-items td:last-child {
		text-align: right;
		white-space: nowrap;
	}

	.receipt-total {
		padding-top: 1.25rem;
		color: #1e3a5f;
		font-size: 1.15rem;
		font-weight: 800;
		text-align: right;
	}

	.receipt-thanks {
		margin: 2rem 0 0;
		color: #6b7788;
		text-align: center;
	}

	@media (max-width: 575.98px) {
		.receipt-paper {
			padding: 1.25rem;
		}

		.receipt-meta {
			flex-direction: column;
			gap: .5rem;
		}
	}

	@media print {
		@page {
			size: A5 portrait;
			margin: 10mm;
		}

		body * {
			visibility: hidden;
		}

		#receipt, #receipt * {
			visibility: visible;
		}

		#receipt {
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			margin: 0;
		}

		.receipt-paper {
			padding: 0;
			border: 0;
			box-shadow: none;
		}

		.receipt-actions {
			display: none !important;
		}
	}
</style>

<main class="receipt-page">
	<div class="receipt-actions d-flex justify-content-between align-items-center mb-3">
		<a href="<?= base_url('Dashboard/transaksi') ?>" class="btn btn-light">
			<i class="fas fa-arrow-left mr-1" aria-hidden="true"></i>Kembali ke Transaksi
		</a>
		<button type="button" class="btn btn-primary" onclick="window.print()">
			<i class="fas fa-print mr-1" aria-hidden="true"></i>Cetak Kwitansi
		</button>
	</div>

	<section id="receipt" class="receipt-paper" aria-label="Kwitansi transaksi">
		<header class="receipt-heading">
			<img
				class="receipt-logo"
				src="<?= base_url('assets/image/tunhar%20vocation%20gallery.jpeg') ?>"
				alt="Logo Tunhar Vocation Gallery">
			<h1>TUNHAR VOCATION GALLERY</h1>
			<p>Kwitansi Pembayaran</p>
		</header>

		<div class="receipt-meta">
			<p>No. Kwitansi: <strong><?= html_escape($id_pelanggan) ?></strong></p>
			<p>Tanggal: <strong><?= html_escape($items[0]['timestamp']) ?></strong></p>
		</div>

		<p>ID Pelanggan: <strong><?= html_escape($id_pelanggan) ?></strong></p>

		<table class="receipt-items">
			<thead>
				<tr>
					<th>Produk</th>
					<th>Harga</th>
					<th>Kuantitas</th>
					<th>Subtotal</th>
				</tr>
			</thead>
			<tbody>
				<?php $total = 0; ?>
				<?php foreach ($items as $item) { ?>
					<?php $kuantitas = (int) ($item['kuantitas'] ?? 1); ?>
					<tr>
						<td><?= html_escape($item['nama_barang']) ?> <small>(<?= html_escape($item['kode_barang']) ?>)</small></td>
						<td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
						<td><?= $kuantitas ?></td>
						<td>Rp <?= number_format($item['harga'] * $kuantitas, 0, ',', '.') ?></td>
					</tr>
					<?php $total += $item['harga'] * $kuantitas; ?>
				<?php } ?>
			</tbody>
		</table>

		<p class="receipt-total">Total: Rp <?= number_format($total, 0, ',', '.') ?></p>
		<p class="receipt-thanks">Terima kasih telah berbelanja di Tunhar Vocation Gallery.</p>
	</section>
</main>
