<!-- Page Wrapper -->
<div id="wrapper">

	<!-- Sidebar -->
	<nav class="sidebar sidebar-dark accordion sidebar-tunhar" id="accordionSidebar" aria-label="Navigasi utama">

		<!-- Sidebar - Brand -->
		<a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('Dashboard') ?>" aria-label="Tun Har Vocation Gallery - Dashboard">
			<span class="sidebar-brand-icon" aria-hidden="true"><i class="fas fa-store"></i></span>
			<span class="sidebar-brand-text mx-3">
				<span class="sidebar-brand-name">Tun Har</span>
				<span class="sidebar-brand-caption">Vocation Gallery</span>
			</span>
		</a>

		<ul class="navbar-nav" aria-label="Menu">
			<!-- Divider -->
			<li class="sidebar-divider-item" aria-hidden="true"><hr class="sidebar-divider my-0"></li>

			<li class="sidebar-section-label">Menu utama</li>
			<li class="nav-item active">
				<a class="nav-link" href="<?= site_url('Dashboard') ?>" aria-current="page">
					<i class="fas fa-fw fa-home" aria-hidden="true"></i>
					<span>Dashboard</span>
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" href="charts.html">
					<i class="fas fa-fw fa-box-open" aria-hidden="true"></i>
					<span>Produk</span>
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" href="tables.html">
					<i class="fas fa-fw fa-receipt" aria-hidden="true"></i>
					<span>Transaksi</span>
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" href="tables.html">
					<i class="fas fa-fw fa-chart-bar" aria-hidden="true"></i>
					<span>Laporan</span>
				</a>
			</li>
			<li class="sidebar-divider-item" aria-hidden="true"><hr class="sidebar-divider my-0"></li>
			<li class="nav-item">
				<a class="nav-link sidebar-logout" href="#logoutModal" data-toggle="modal" data-target="#logoutModal">
					<i class="fas fa-fw fa-sign-out-alt" aria-hidden="true"></i>
					<span>Keluar</span>
				</a>
			</li>
			<li class="sidebar-divider-item d-none d-md-block" aria-hidden="true"><hr class="sidebar-divider"></li>

			<!-- Sidebar Toggler (Sidebar) -->
			<li class="sidebar-control text-center d-none d-md-block">
				<button class="rounded-circle border-0" id="sidebarToggle" type="button" aria-label="Ciutkan atau lebarkan sidebar"></button>
			</li>
		</ul>
	</nav>
	<!-- End of Sidebar -->

	<!-- Content Wrapper -->
	<div id="content-wrapper" class="d-flex flex-column">

		<!-- Main Content -->
		<div id="content">

			<!-- Topbar -->
			<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
				<button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
					<i class="fa fa-bars"></i>
				</button>
				<ul class="navbar-nav ml-auto"></ul>
			</nav>
			<!-- End of Topbar -->

			<!-- Begin Page Content -->
			<div class="container-fluid">
				<?php $this->load->view($content) ?>
			</div>
			<!-- /.container-fluid -->

		</div>
		<!-- End of Main Content -->

		<!-- Footer -->
		<footer class="sticky-footer bg-white">
			<div class="container my-auto">
				<div class="copyright text-center my-auto">
					TUN HAR VOCATION GALLERY (<?= date('Y'); ?>)</span>
				</div>
			</div>
		</footer>
		<!-- End of Footer -->

	</div>
	<!-- End of Content Wrapper -->

</div>
<!-- End of Page Wrapper -->

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
	<i class="fas fa-angle-up"></i>
</a>

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
	aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
				<button class="close" type="button" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
			<div class="modal-footer">
				<button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
				<a class="btn btn-primary" href="<?= site_url('Login') ?>">Keluar</a>
			</div>
		</div>
	</div>
</div>