<div class="inner-wrapper">
	<!-- start: sidebar -->
	<aside id="sidebar-left" class="sidebar-left">

		<div class="sidebar-header">
			<div class="sidebar-title">
				Navigation
			</div>
			<div class="sidebar-toggle d-none d-md-block" data-toggle-class="sidebar-left-collapsed" data-target="html" data-fire-event="sidebar-left-toggle">
				<i class="fas fa-bars" aria-label="Toggle sidebar"></i>
			</div>
		</div>

		<div class="nano">
			<div class="nano-content">
				<nav id="menu" class="nav-main" role="navigation">

					<ul class="nav nav-main">

						<!-- <h4>- Kadin</h4> -->

						<li>
							<a class="nav-link" href="<?= base_url('beranda') ?>">
								<i class="bx bx-home-alt" aria-hidden="true"></i>
								<span>Dashboard</span>
							</a>
						</li>

						<!-- <h4>- Sekretariat</h4> -->

						<li class="nav-parent">
							<a class="nav-link" href="#">
								<i class="bx bx-collection" aria-hidden="true"></i>
								<span>Input PAGU</span>
							</a>
							<ul class="nav nav-children">
								<li class="nav-parent">
									<a class="nav-link" href="#">
										Input Rekening & Kegiatan
									</a>
									<ul class="nav nav-children">
										<li>
											<a href="<?php echo base_url('kegiatan/rekening_program') ?>">
												Rekening Program
											</a>
										</li>
										<li>
											<a href="<?php echo base_url('kegiatan/rekening_kegiatan') ?>">
												Rekening Kegiatan
											</a>
										</li>
										<li>
											<a href="<?php echo base_url('kegiatan/rekening_kegiatan_sub') ?>">
												Rekening Sub Kegiatan
											</a>
										</li>
										<li>
											<a href="<?php echo base_url('kegiatan/rekening_belanja_operasional') ?>">
												Rekening Belanja Operasional
											</a>
										</li>
										<li class="nav-parent">
											<a class="nav-link" href="#">
												Rekening Belanja Modal
											</a>
											<ul class="nav nav-children">
												<li>
													<a href="<?php echo base_url('kegiatan/rekening_belanja_modal') ?>">
														Rekening Belanja
													</a>
												</li>
												<li>
													<a href="<?php echo base_url('kegiatan/rekening_belanja_modal/sub') ?>">
														Sub Belanja Modal
													</a>
												</li>
												<li>
													<a href="<?php echo base_url('kegiatan/rekening_belanja_modal/sub_sub') ?>">
														Sub Sub Belanja Modal
													</a>
												</li>
											</ul>
										</li>
									</ul>
								</li>
								<li>
									<a class="nav-link" href="<?= base_url('anggaran') ?>">
										<!-- <i class="bx bx-collection" aria-hidden="true"></i>
										<span>Anggaran</span> -->
										Input Anggaran
									</a>
								</li>
							</ul>
						</li>

						<li>
							<a class="nav-link" href="<?= base_url('realisasi') ?>">
								<i class="bx bx-collection" aria-hidden="true"></i>
								<span>Input Realisasi</span>
							</a>
						</li>

						<!-- <h4>- Bidang</h4>
						<li>
							<a class="nav-link" href="#">
								<i class="bx bx-collection" aria-hidden="true"></i>
								<span>Data Kontrak</span>
							</a>
						</li> -->

					</ul>
				</nav>


			</div>

			<script>
				// Maintain Scroll Position
				if (typeof localStorage !== 'undefined') {
					if (localStorage.getItem('sidebar-left-position') !== null) {
						var initialPosition = localStorage.getItem('sidebar-left-position'),
							sidebarLeft = document.querySelector('#sidebar-left .nano-content');

						sidebarLeft.scrollTop = initialPosition;
					}
				}
			</script>

		</div>

	</aside>
	<!-- end: sidebar -->

	<section role="main" class="content-body">
		<header class="page-header">
			<h2><?= $title ?></h2>

			<div class="right-wrapper text-end">
				<ol class="breadcrumbs">
					<li>
						<a href="#">
							<i class="bx bx-home-alt"></i>
						</a>
					</li>

					<li><span><?= $title ?></span></li>
					<li><span></span></li>

				</ol>

				<!-- <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fas fa-chevron-left"></i></a> -->
			</div>
		</header>

		<!-- start: page -->

		<!-- end: page -->