<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Masuk ke sistem kasir Tunhar Vocation Gallery untuk mengelola transaksi dan aktivitas toko dengan mudah.">
	<meta name="robots" content="noindex, follow">
	<meta name="author" content="Rahmadika Surya Setiawan">
	<meta name="theme-color" content="#10233f">

	<title>Masuk | Sistem Kasir Tunhar Vocation Gallery</title>
	<link rel="icon" href="<?= base_url(); ?>assets/image/tunhar vocation gallery.jpeg" type="image/jpeg">
	<link href="<?= base_url(); ?>assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
	<link
		href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800"
		rel="stylesheet">
	<link href="<?= base_url(); ?>assets/css/sb-admin-2.min.css" rel="stylesheet">

	<style>
		:root {
			--navy: #10233f;
			--navy-deep: #0a172b;
			--orange: #f15a24;
			--yellow: #fdb913;
			--ink: #253247;
			--muted: #778292;
		}

		body.login-page {
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 32px 18px;
			background:
				radial-gradient(circle at 12% 18%, rgba(253, 185, 19, .18), transparent 30%),
				linear-gradient(135deg, #fffaf3 0%, #f3f5f8 100%);
			color: var(--ink);
		}

		.login-shell {
			width: 100%;
			max-width: 1040px;
			min-height: 590px;
			display: grid;
			grid-template-columns: 1fr 1fr;
			overflow: hidden;
			background: #fff;
			border-radius: 24px;
			box-shadow: 0 24px 70px rgba(16, 35, 63, .16);
		}

		.login-brand {
			position: relative;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			overflow: hidden;
			padding: 48px;
			background:
				radial-gradient(circle at 85% 20%, rgba(241, 90, 36, .34), transparent 32%),
				linear-gradient(145deg, var(--navy), var(--navy-deep));
			color: #fff;
		}

		.login-brand::after {
			position: absolute;
			right: -115px;
			bottom: -170px;
			width: 360px;
			height: 360px;
			border: 1px solid rgba(255, 255, 255, .12);
			border-radius: 50%;
			box-shadow: 0 0 0 34px rgba(255, 255, 255, .035), 0 0 0 70px rgba(255, 255, 255, .025);
			content: "";
		}

		.brand-logo {
			position: relative;
			z-index: 1;
			width: 92px;
			height: 92px;
			object-fit: cover;
			padding: 7px;
			border-radius: 22px;
			background: #fff;
			box-shadow: 0 10px 24px rgba(0, 0, 0, .16);
		}

		.brand-copy {
			position: relative;
			z-index: 1;
			margin: 48px 0;
		}

		.brand-eyebrow {
			margin-bottom: 14px;
			color: var(--yellow);
			font-size: .76rem;
			font-weight: 800;
			letter-spacing: .16em;
			text-transform: uppercase;
		}

		.brand-copy h1 {
			max-width: 390px;
			margin-bottom: 18px;
			font-size: clamp(2rem, 4vw, 2.8rem);
			font-weight: 800;
			line-height: 1.16;
		}

		.brand-copy p {
			max-width: 370px;
			margin: 0;
			color: rgba(255, 255, 255, .76);
			font-size: 1rem;
			line-height: 1.75;
		}

		.brand-footer {
			position: relative;
			z-index: 1;
			margin: 0;
			color: rgba(255, 255, 255, .62);
			font-size: .82rem;
			letter-spacing: .03em;
		}

		.login-content {
			display: flex;
			align-items: center;
			padding: 58px clamp(32px, 6vw, 76px);
		}

		.login-form-wrap {
			width: 100%;
			max-width: 370px;
			margin: 0 auto;
		}

		.login-heading {
			margin-bottom: 34px;
		}

		.login-heading h2 {
			margin-bottom: 8px;
			color: var(--ink);
			font-size: 1.85rem;
			font-weight: 800;
		}

		.login-heading p {
			margin: 0;
			color: var(--muted);
		}

		.login-label {
			margin-bottom: 8px;
			color: #45536a;
			font-size: .86rem;
			font-weight: 700;
		}

		.login-input-group {
			margin-bottom: 21px;
		}

		.login-input-group .input-group-text {
			width: 48px;
			justify-content: center;
			border: 1px solid #e4e8ee;
			border-right: 0;
			border-radius: 10px 0 0 10px;
			background: #f7f8fa;
			color: #8994a4;
		}

		.login-input-group .form-control {
			height: 48px;
			border: 1px solid #e4e8ee;
			border-left: 0;
			border-radius: 0 10px 10px 0;
			background: #f7f8fa;
			color: var(--ink);
			font-size: .94rem;
		}

		.login-input-group .form-control:focus {
			border-color: var(--orange);
			background: #fff;
			box-shadow: 0 0 0 .2rem rgba(241, 90, 36, .14);
		}

		.login-submit {
			height: 50px;
			margin-top: 8px;
			border: 0;
			border-radius: 10px;
			background: var(--orange);
			box-shadow: 0 8px 18px rgba(241, 90, 36, .2);
			font-size: .9rem;
			font-weight: 800;
			letter-spacing: .04em;
			transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
		}

		.login-submit:hover,
		.login-submit:focus {
			transform: translateY(-1px);
			background: #d94716;
			box-shadow: 0 11px 22px rgba(241, 90, 36, .25);
		}

		.login-divider {
			margin: 28px 0 18px;
			border-color: #edf0ed;
		}

		.login-note {
			margin: 0;
			color: #8a9690;
			font-size: .8rem;
			text-align: center;
		}

		@media (max-width: 767.98px) {
			body.login-page {
				padding: 18px 14px;
			}

			.login-shell {
				max-width: 480px;
				min-height: 0;
				grid-template-columns: 1fr;
				border-radius: 20px;
			}

			.login-brand {
				min-height: 230px;
				padding: 26px 30px;
			}

			.brand-logo {
				width: 68px;
				height: 68px;
				border-radius: 17px;
			}

			.brand-copy {
				margin: 25px 0 0;
			}

			.brand-copy h1 {
				margin-bottom: 8px;
				font-size: 1.65rem;
			}

			.brand-copy p {
				font-size: .9rem;
			}

			.brand-footer {
				display: none;
			}

			.login-content {
				padding: 34px 30px 38px;
			}

			.login-heading {
				margin-bottom: 25px;
			}
		}
	</style>
</head>

<body class="login-page">
	<main class="login-shell">
		<section class="login-brand" aria-label="Tunhar Vocation Gallery">
			<img class="brand-logo" src="<?= base_url(); ?>assets/image/tunhar vocation gallery.jpeg" alt="Logo Tunhar Vocation Gallery">
			<div class="brand-copy">
				<div class="brand-eyebrow">Tunhar Vocation Gallery</div>
				<h1>Kelola usaha dengan lebih mudah.</h1>
				<p>Masuk ke sistem kasir untuk mengelola transaksi dan aktivitas toko Anda.</p>
			</div>
			<p class="brand-footer">Sistem Kasir &middot; Tunhar Vocation Gallery</p>
		</section>

		<section class="login-content" aria-labelledby="login-title">
			<div class="login-form-wrap">
				<div class="login-heading">
					<h2 id="login-title">Selamat datang</h2>
					<p>Silakan masuk untuk melanjutkan.</p>
				</div>

				<?= $this->session->flashdata('pesan'); ?>

				<form action="<?= base_url() ?>Login/proses_login" method="post">
					<div class="form-group">
						<label class="login-label" for="username">Username</label>
						<div class="input-group login-input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"><i class="fas fa-user" aria-hidden="true"></i></span>
							</div>
							<input id="username" type="text" class="form-control" name="username"
								placeholder="Masukkan username" autocomplete="username" autocapitalize="none"
								spellcheck="false" required>
						</div>
					</div>

					<div class="form-group">
						<label class="login-label" for="password">Password</label>
						<div class="input-group login-input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"><i class="fas fa-lock" aria-hidden="true"></i></span>
							</div>
							<input id="password" type="password" class="form-control" name="password"
								placeholder="Masukkan password" autocomplete="current-password" required>
						</div>
					</div>

					<button type="submit" class="btn btn-primary btn-block text-uppercase login-submit">
						Masuk <i class="fas fa-arrow-right ml-2" aria-hidden="true"></i>
					</button>
				</form>

				<hr class="login-divider">
				<p class="login-note btt-danger text-center">Gunakan akun Anda untuk mengakses sistem kasir.</p>
			</div>
		</section>
	</main>

	<script src="<?= base_url(); ?>assets/vendor/jquery/jquery.min.js"></script>
	<script src="<?= base_url(); ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
	<script src="<?= base_url(); ?>assets/vendor/jquery-easing/jquery.easing.min.js"></script>
	<script src="<?= base_url(); ?>assets/js/sb-admin-2.min.js"></script>
</body>

</html>