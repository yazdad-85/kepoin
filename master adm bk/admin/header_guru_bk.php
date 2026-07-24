<?php 
// =====================================================
// HEADER GURU BK - 2025
// =====================================================
// File ini untuk header khusus guru BK dengan menu terbatas
// =====================================================

include '../koneksi.php';
include '../functions_app_settings.php';
include '../functions_color_settings.php';
include 'check_guru_bk_access.php';

if(!isset($_SESSION)) {
    session_start();
}

// Cek session dengan aman - khusus untuk guru BK
if(!isset($_SESSION['level']) || $_SESSION['level'] != "guru_bk"){
  header("location:../admin.php?alert=belum_login");
  exit();
}

// Auto-check access untuk membatasi halaman yang bisa diakses guru BK
checkGuruBkAccess();

// Cek apakah ada redirect yang dilakukan oleh checkGuruBkAccess()
// Jika ada redirect, jangan lanjutkan eksekusi
if(isset($_SESSION['error_message'])) {
    // Redirect sudah dilakukan, jangan output HTML
    return;
}

// Ambil pengaturan aplikasi
$app_settings = array();
$color_settings = array();

// Cek apakah fungsi ada sebelum dipanggil
if(function_exists('getAppSettings')) {
    $app_settings = getAppSettings($koneksi);
}
if(function_exists('getColorSettings')) {
    $color_settings = getColorSettings($koneksi);
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <?php
    $app_name = isset($app_settings['app_name']) && $app_settings['app_name'] !== '' ? $app_settings['app_name'] : 'SISBK';
    $institution = isset($app_settings['app_author']) && $app_settings['app_author'] !== '' ? $app_settings['app_author'] : 'Madrasah Aliyah Yasmu';
  ?>
  <title>Guru BK - <?php echo htmlspecialchars($app_name . ' ' . $institution); ?></title>
  
  <!-- Favicon: gunakan logo aplikasi bila ada, fallback ke favicon default -->
  <?php
    // favicon dari setting bila ada, fallback ke file default
    $fav_from_setting = function_exists('getAppFavicon') ? getAppFavicon($app_settings, '') : '';
    $favicon_path = $fav_from_setting !== '' ? '../' . $fav_from_setting : '../gambar/sistem/logo.png';
    if (!@fopen($favicon_path, 'r')) {
      $favicon_path = '../gambar/sistem/login_logo.png';
    }
  ?>
  <link rel="icon" type="image/png" href="<?php echo $favicon_path; ?>">
  
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="../assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="../assets/bower_components/Ionicons/css/ionicons.min.css">
  <link rel="stylesheet" href="../assets/dist/css/AdminLTE.min.css">

  <link rel="stylesheet" href="../assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">

  <link rel="stylesheet" href="../assets/dist/css/skins/_all-skins.min.css">
  <link rel="stylesheet" href="../assets/bower_components/morris.js/morris.css">
  <link rel="stylesheet" href="../assets/bower_components/jvectormap/jquery-jvectormap.css">
  <link rel="stylesheet" href="../assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  <link rel="stylesheet" href="../assets/bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <link rel="stylesheet" href="../assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
  
  <!-- Dynamic CSS disabled -->
  
  <!-- CSS untuk memperbaiki sidebar -->
  <style>
    .sidebar-menu {
      list-style: none;
      margin: 0;
      padding: 0;
    }
    
    .sidebar-menu > li {
      position: relative;
      margin: 0;
      padding: 0;
    }
    
    .sidebar-menu > li > a {
      position: relative;
      display: block;
      padding: 12px 5px 12px 15px;
      color: #b8c7ce;
      text-decoration: none;
    }
    
    .sidebar-menu > li > a:hover {
      color: #fff;
      background: #1e282c;
    }
    
    .sidebar-menu .treeview-menu {
      display: none;
      list-style: none;
      padding: 0;
      margin: 0;
      background: #2c3b41;
    }
    
    .sidebar-menu .treeview-menu > li {
      margin: 0;
    }
    
    .sidebar-menu .treeview-menu > li > a {
      display: block;
      padding: 5px 5px 5px 30px;
      font-size: 14px;
      color: #8aa4af;
      text-decoration: none;
    }
    
    .sidebar-menu .treeview-menu > li > a:hover {
      color: #fff;
      background: #2c3b41;
    }
    
    .sidebar-menu .treeview.active > .treeview-menu {
      display: block;
    }
    
    .sidebar-menu .treeview.active > a > .fa-angle-left {
      transform: rotate(-90deg);
    }

    /* Pastikan logo tidak duplikasi dan tampil sesuai state */
    .main-header .logo { display: flex; align-items: center; justify-content: center; }
    .main-header .logo .logo-mini { display: none; }
    .main-header .logo .logo-lg { display: inline-flex; align-items: center; gap: 8px; }
    /* Saat sidebar-mini + collapsed → tampilkan mini, sembunyikan besar */
    .sidebar-mini.sidebar-collapse .main-header .logo .logo-mini { display: inline-flex !important; }
    .sidebar-mini.sidebar-collapse .main-header .logo .logo-lg { display: none !important; }
    /* Saat sidebar-mini tapi tidak collapsed → tetap tampilkan besar */
    .sidebar-mini:not(.sidebar-collapse) .main-header .logo .logo-mini { display: none !important; }
    .sidebar-mini:not(.sidebar-collapse) .main-header .logo .logo-lg { display: inline-flex !important; }
    
  </style>


</head>
<body class="hold-transition skin-purple sidebar-mini">
  <div class="wrapper">

    <header class="main-header">
      <?php
        // Logo dari setting bila tersedia, fallback ke file default
        $app_logo_path = function_exists('getAppLogo') ? getAppLogo($app_settings, '../gambar/sistem/logo.png') : '../gambar/sistem/logo.png';
        if (!@fopen($app_logo_path, 'r')) {
          $app_logo_path = '../gambar/sistem/login_logo.png';
        }
      ?>
      <a href="guru_bk_dashboard.php" class="logo">
        <!-- Tampilkan logo pada sidebar mini -->
        <span class="logo-mini" style="display:flex;align-items:center;justify-content:center;">
          <img src="<?php echo $app_logo_path; ?>" alt="Logo" style="max-height:22px; width:auto; display:block;"/>
        </span>
        <!-- Tampilkan logo penuh pada tampilan normal -->
        <span class="logo-lg" style="display:flex;align-items:center;gap:10px;">
          <img src="<?php echo $app_logo_path; ?>" alt="Logo" style="max-height:28px; width:auto; display:block;"/>
          <b><?php echo htmlspecialchars($app_name); ?></b>
        </span>
      </a>
      <nav class="navbar navbar-static-top">
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
          <span class="sr-only">Toggle navigation</span>
        </a>

        <div class="navbar-custom-menu">
          <ul class="nav navbar-nav">
            <li class="dropdown user user-menu">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <?php 
                $id_user = $_SESSION['id'];
                $profil = mysqli_query($koneksi,"select * from user where user_id='$id_user'");
                $profil = mysqli_fetch_assoc($profil);
                ?>
                <img src="../gambar/user/<?php echo $profil['user_foto']; ?>" class="user-image" alt="User Image">
                <span class="hidden-xs"><?php echo $profil['user_nama']; ?></span>
              </a>
              <ul class="dropdown-menu">
                <li class="user-header">
                  <img src="../gambar/user/<?php echo $profil['user_foto']; ?>" class="img-circle" alt="User Image">
                  <p>
                    <?php echo $profil['user_nama']; ?>
                    <small>Guru BK</small>
                  </p>
                </li>
                <li class="user-footer">
                  <div class="pull-left">
                    <a href="profil.php" class="btn btn-default btn-flat">Profile</a>
                  </div>
                  <div class="pull-right">
                    <a href="logout.php" class="btn btn-default btn-flat">Sign out</a>
                  </div>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </nav>
    </header>

    <aside class="main-sidebar">
      <section class="sidebar">
        <div class="user-panel">
          <div class="pull-left image">
            <?php 
            $id_user = $_SESSION['id'];
            $profil = mysqli_query($koneksi,"select * from user where user_id='$id_user'");
            $profil = mysqli_fetch_assoc($profil);
            ?>
            <img src="../gambar/user/<?php echo $profil['user_foto']; ?>" class="img-circle" alt="User Image">
          </div>
          <div class="pull-left info">
            <p><?php echo $profil['user_nama'] ?></p>
            <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
          </div>
        </div>

        <ul class="sidebar-menu" data-widget="tree">
          <li class="header">GURU BK NAVIGATION</li>
          
          <!-- Dashboard -->
          <li><a href="guru_bk_dashboard.php"><i class="fa fa-dashboard"></i> <span>DASHBOARD</span></a></li>
          
          <!-- Kasus Siswa -->
          <li class="treeview">
            <a href="#">
              <i class="fa fa-folder-open"></i>
              <span>KASUS SISWA</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li><a href="kasus_siswa.php"><i class="fa fa-list"></i> Data Kasus Siswa</a></li>
              <li><a href="kasus_siswa_tambah.php"><i class="fa fa-plus"></i> Tambah Kasus Baru</a></li>
            </ul>
          </li>
          
          <!-- Jurnal Kasus -->
          <li class="treeview">
            <a href="#">
              <i class="fa fa-book"></i>
              <span>JURNAL KASUS</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li><a href="jurnal.php"><i class="fa fa-list"></i> Data Jurnal</a></li>
              <li><a href="jurnal_tambah.php"><i class="fa fa-plus"></i> Tambah Jurnal</a></li>
            </ul>
          </li>
          
          <!-- Kunjungan Rumah -->
          <li class="treeview">
            <a href="#">
              <i class="fa fa-home"></i>
              <span>KUNJUNGAN RUMAH</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li><a href="kunjungan_rumah.php"><i class="fa fa-list"></i> Data Kunjungan</a></li>
              <li><a href="kunjungan_rumah_tambah.php"><i class="fa fa-plus"></i> Tambah Kunjungan</a></li>
            </ul>
          </li>
          
          <!-- Layanan BK -->
          <li class="treeview">
            <a href="#">
              <i class="fa fa-graduation-cap"></i>
              <span>LAYANAN BK</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li><a href="layanan_bk.php"><i class="fa fa-list"></i> Data Layanan BK</a></li>
              <li><a href="layanan_bk_kalender.php"><i class="fa fa-calendar"></i> Kalender Layanan</a></li>
            </ul>
          </li>
          
          <!-- Poin Siswa -->
          <li class="treeview">
            <a href="#">
              <i class="fa fa-star"></i>
              <span>POIN SISWA</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li><a href="input_prestasi.php"><i class="fa fa-trophy"></i> Data Prestasi</a></li>
              <li><a href="input_pelanggaran.php"><i class="fa fa-exclamation-triangle"></i> Data Pelanggaran</a></li>
            </ul>
          </li>
          
          <!-- Laporan -->
          <li class="treeview">
            <a href="#">
              <i class="fa fa-file-text"></i>
              <span>LAPORAN</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li><a href="laporan_kasus.php"><i class="fa fa-chart-line"></i> Laporan Kasus</a></li>
              <li><a href="laporan_kunjungan_rumah.php"><i class="fa fa-chart-bar"></i> Laporan Kunjungan</a></li>
              <li><a href="laporan.php"><i class="fa fa-chart-pie"></i> Laporan Poin</a></li>
              <li><a href="cetak_raport.php"><i class="fa fa-print"></i> Cetak Raport</a></li>
            </ul>
          </li>
          
          <!-- Profil & Akun -->
          <li class="treeview">
            <a href="#">
              <i class="fa fa-user"></i>
              <span>PROFIL & AKUN</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li><a href="profil.php"><i class="fa fa-user"></i> Profil Saya</a></li>
              <li><a href="gantipassword.php"><i class="fa fa-lock"></i> Ganti Password</a></li>
              <li><a href="logout.php"><i class="fa fa-sign-out"></i> Logout</a></li>
            </ul>
          </li>
        </ul>
      </section>
      <!-- /.sidebar -->
    </aside>
