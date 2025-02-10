<?php
$user = $this->session->userdata('user');
extract($user);
?>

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


						<?php if ($hak_akses == '1' or $hak_akses == '2' or $hak_akses == '3') { ?>
							<li>
								<a class="nav-link" href="<?= base_url('beranda') ?>">
									<i class="bx bx-home-alt" aria-hidden="true"></i>
									<span>Dashboard</span>
								</a>
							</li>
						<?php } ?>

						<?php if ($hak_akses == '1' or $hak_akses == '3') { ?>
							<li class="nav-parent">
								<a class="nav-link" href="#">
									<i class="bx bx-collection" aria-hidden="true"></i>
									<span>Input Rekening & Kegiatan</span>
								</a>
								<ul class="nav nav-children">
									<li class="nav-parent">
										<a class="nav-link" href="#">
											Input Rekening & Kegiatan
										</a>
										<ul class="nav nav-children">
											<li>
												<a href="<?php echo base_url('rekening/rekening_program') ?>">
													Rekening Program
												</a>
											</li>
											<li>
												<a href="<?php echo base_url('rekening/rekening_kegiatan') ?>">
													Rekening Kegiatan
												</a>
											</li>
											<li>
												<a href="<?php echo base_url('rekening/rekening_kegiatan_sub') ?>">
													Rekening Sub Kegiatan
												</a>
											</li>
											<li class="nav-parent">
												<a class="nav-link" href="#">
													Rekening Belanja
												</a>
												<ul class="nav nav-children">
													<li>
														<a href="<?php echo base_url('rekening/rekening_belanja') ?>">
															Rekening Belanja
														</a>
													</li>
													<li>
														<a href="<?php echo base_url('rekening/rekening_belanja/sub') ?>">
															Sub Belanja
														</a>
													</li>
													<li>
														<a href="<?php echo base_url('rekening/rekening_belanja/sub_rincian') ?>">
															Rincian
														</a>
													</li>
												</ul>
											</li>
										</ul>
									</li>
									<li>
										<a class="nav-link" href="<?= base_url('anggaran') ?>">
											Input Anggaran
										</a>
									</li>
								</ul>
							</li>
						<?php } ?>

						<!-- 
						<li>
							<a class="#">
								<i class="bx bx-collection" aria-hidden="true"></i>
								<span>Input Target</span>
							</a>
						</li> -->

						<?php if ($hak_akses == '1' or $hak_akses == '3') { ?>
							<li>
								<a class="nav-link" href="<?= base_url('realisasi') ?>">
									<i class="bx bx-collection" aria-hidden="true"></i>
									<span>Input Realisasi</span>
								</a>
							</li>
						<?php } ?>

						<?php if ($hak_akses == '1' or $hak_akses == '2') { ?>
							<li>
								<a class="nav-link" href="<?= base_url('laporan') ?>">
									<i class="bx bx-collection" aria-hidden="true"></i>
									<span>Laporan</span>
								</a>
							</li>
						<?php } ?>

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