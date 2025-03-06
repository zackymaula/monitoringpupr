<?php
// if ($_SESSION['user'] == '') {
// 	redirect('login');
// }
if (!$this->session->userdata('user')) {
	redirect('login');
} else {
	$user = $this->session->userdata('user');
	extract($user);
}
?>

<!doctype html>
<!-- <html class="fixed"> -->
<html class="fixed sidebar-left-collapsed">

<head>

	<!-- Basic -->
	<meta charset="UTF-8">

	<title>Monitoring Proyek DPUPR | <?= $title ?></title>
	<link rel="icon" type="image/x-icon" href="<?= base_url('assets/template') ?>/img/logo-dinas/Logo_Kota_Kediri.png">

	<meta name="keywords" content="Aplikasi Simpan Pinjam DPUPR" />
	<meta name="description" content="Aplikasi Simpan Pinjam DPUPR">
	<meta name="author" content="zackymaula.net">

	<!-- Mobile Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

	<!-- Web Fonts  -->
	<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">

	<!-- Vendor CSS -->
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/bootstrap/css/bootstrap.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/animate/animate.compat.css">
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/font-awesome/css/all.min.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/boxicons/css/boxicons.min.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/magnific-popup/magnific-popup.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/jquery-ui/jquery-ui.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/jquery-ui/jquery-ui.theme.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/bootstrap-fileupload/bootstrap-fileupload.min.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/select2/css/select2.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/select2-bootstrap-theme/select2-bootstrap.min.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/bootstrap-multiselect/css/bootstrap-multiselect.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/bootstrap-tagsinput/bootstrap-tagsinput.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/bootstrap-timepicker/css/bootstrap-timepicker.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/dropzone/basic.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/dropzone/dropzone.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/bootstrap-markdown/css/bootstrap-markdown.min.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/summernote/summernote-bs4.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/pnotify/pnotify.custom.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/datatables/media/css/dataTables.bootstrap5.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/jstree/themes/default/style.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/morris/morris.css" />
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/vendor/chartist/chartist.min.css" />


	<!-- Theme CSS -->
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/css/theme.css" />

	<!-- Skin CSS -->
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/css/skins/default.css" />

	<!-- Theme Custom CSS -->
	<link rel="stylesheet" href="<?= base_url('assets/template') ?>/css/custom.css">

	<!-- Head Libs -->
	<script src="<?= base_url('assets/template') ?>/vendor/modernizr/modernizr.js"></script>

	<!-- <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.css" />
	<link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.1/css/buttons.dataTables.css" /> -->

	<!-- ALERT NOTIF CUSTOME -->
	<style>
		.toast-container {
			position: fixed;
			top: 15%;
			left: 50%;
			transform: translate(-50%, -50%);
			z-index: 1050;
		}

		.toast {
			background-color: rgba(40, 167, 69, 0.8) !important;
			/* Transparan dengan warna hijau */
			color: white;
		}

		.toast-body i {
			margin-right: 8px;
			font-size: 1rem;
			/* Perbesar ukuran ikon */
		}
	</style>

</head>

<body>
	<section class="body">

		<!-- start: header -->
		<header class="header">
			<div class="logo-container">
				<a href="#" class="logo">
					<img src="<?= base_url('assets/template') ?>/img/logo-dinas/Logo_DPUPR_Kota_Kediri.png" width="75" height="35" alt="Porto Admin" /> SISTEM INFORMASI MONITORING DINAS PUPR KOTA KEDIRI
				</a>

				<div class="d-md-none toggle-sidebar-left" data-toggle-class="sidebar-left-opened" data-target="html" data-fire-event="sidebar-left-opened">
					<i class="fas fa-bars" aria-label="Toggle sidebar"></i>
				</div>

			</div>

			<!-- start: search & user box -->
			<div class="header-right">

				<?php if ($hak_akses == '1' or $hak_akses == '2') { ?>
					<a href="<?= base_url('pencarian') ?>" class="search nav-form">
						<div class="input-group">
							<input type="text" class="form-control" name="q" id="q" placeholder="Pencarian...">
							<button class="btn btn-default"><i class="bx bx-search"></i></button>
						</div>
					</a>
				<?php } ?>

				<span class="separator"></span>

				<div id="userbox" class="userbox">
					<a href="#" data-bs-toggle="dropdown">
						<figure class="profile-picture">
							<img src="<?= base_url('assets/template') ?>/img/logo-dinas/Logo_Kota_Kediri.png" alt="DPUPR" class="rounded-circle" data-lock-picture="<?= base_url('assets/template') ?>/img/logo-dinas/Logo_Kota_Kediri.png" />
						</figure>
						<div class="profile-info" data-lock-name="John Doe" data-lock-email="johndoe@okler.com">

							<span class="name"><?= $nama ?></span>
							<span class="role"><?= $jabatan ?></span>

							<!-- <span class="name"><?php //echo $_SESSION['name']; 
													?></span>
							<span class="role"><?php //echo $_SESSION['role']; 
												?></span> -->

						</div>

						<i class="fa custom-caret"></i>
					</a>

					<div class="dropdown-menu">
						<ul class="list-unstyled mb-2">
							<li class="divider"></li>
							<li>
								<a role="menuitem" tabindex="-1" href="<?= base_url('login/logout') ?>"><i class="bx bx-power-off"></i> Logout</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
			<!-- end: search & user box -->
		</header>
		<!-- end: header -->