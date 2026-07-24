<?php 
include 'header_dynamic.php';

// Ambil ID kasus dari URL
$kasus_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($kasus_id == 0) {
    header("location:kasus_siswa.php?alert=gagal&pesan=ID kasus tidak valid");
    exit();
}

// Ambil data kasus
$query_kasus = "SELECT k.*, s.siswa_nama, s.siswa_nis, j.jurusan_nama, u.user_nama as guru_bk_nama 
                FROM kasus_siswa k 
                LEFT JOIN siswa s ON k.siswa_id = s.siswa_id 
                LEFT JOIN jurusan j ON s.siswa_jurusan = j.jurusan_id
                LEFT JOIN user u ON k.guru_bk_id = u.user_id 
                WHERE k.kasus_id = '$kasus_id'";
$result_kasus = mysqli_query($koneksi, $query_kasus);

if(mysqli_num_rows($result_kasus) == 0) {
    header("location:kasus_siswa.php?alert=gagal&pesan=Kasus tidak ditemukan");
    exit();
}

$kasus = mysqli_fetch_assoc($result_kasus);

// Ambil data jurnal perkembangan
$query_jurnal = "SELECT * FROM jurnal_kasus WHERE kasus_id = '$kasus_id' ORDER BY tanggal_konseling DESC";
$result_jurnal = mysqli_query($koneksi, $query_jurnal);
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      <i class="fa fa-folder-open"></i> Detail Kasus Siswa
      <small><?php echo $kasus['kasus_kode']; ?></small>
    </h1>
    <ol class="breadcrumb">
      <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="kasus_siswa.php">Data Kasus Siswa</a></li>
      <li class="active">Detail Kasus</li>
    </ol>
  </section>

    <!-- CSS untuk memastikan sidebar tampil -->
    <style>
      .main-sidebar {
        display: block !important;
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 230px !important;
        height: 100% !important;
        z-index: 1000 !important;
      }
      
      .content-wrapper {
        margin-left: 230px !important;
      }
      
      @media (max-width: 767px) {
        .content-wrapper {
          margin-left: 0 !important;
        }
      }
    </style>
    
  <!-- Main content -->
  <section class="content">
    <div class="row">
      <!-- Informasi Kasus -->
      <div class="col-md-4">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">
              <i class="fa fa-info-circle"></i> Informasi Kasus
            </h3>
          </div>
          <div class="box-body">
            <table class="table table-striped">
              <tr>
                <td><strong>Kode Kasus:</strong></td>
                <td><?php echo $kasus['kasus_kode']; ?></td>
              </tr>
              <tr>
                <td><strong>Nama Siswa:</strong></td>
                <td><?php echo $kasus['siswa_nama']; ?></td>
              </tr>
              <tr>
                <td><strong>NIS:</strong></td>
                <td><?php echo $kasus['siswa_nis']; ?></td>
              </tr>
              <tr>
                <td><strong>Jurusan:</strong></td>
                <td><?php echo $kasus['jurusan_nama']; ?></td>
              </tr>
              <tr>
                <td><strong>Tanggal Pelaporan:</strong></td>
                <td><?php echo date('d/m/Y', strtotime($kasus['tanggal_pelaporan'])); ?></td>
              </tr>
              <tr>
                <td><strong>Sumber Kasus:</strong></td>
                <td><?php echo $kasus['sumber_kasus']; ?></td>
              </tr>
              <tr>
                <td><strong>Kategori:</strong></td>
                <td><?php echo $kasus['kategori_masalah']; ?></td>
              </tr>
              <tr>
                <td><strong>Status:</strong></td>
                <td>
                  <?php
                  $status_class = '';
                  switch($kasus['status_kasus']) {
                    case 'Baru': $status_class = 'label-warning'; break;
                    case 'Dalam Proses': $status_class = 'label-info'; break;
                    case 'Selesai/Tuntas': $status_class = 'label-success'; break;
                    case 'Dirujuk/Alih Tangan Kasus': $status_class = 'label-danger'; break;
                  }
                  ?>
                  <span class="label <?php echo $status_class; ?>">
                    <?php echo $kasus['status_kasus']; ?>
                  </span>
                </td>
              </tr>
              <tr>
                <td><strong>Guru BK:</strong></td>
                <td><?php echo $kasus['guru_bk_nama']; ?></td>
              </tr>
            </table>
          </div>
          <div class="box-footer">
            <a href="kasus_siswa_edit.php?id=<?php echo $kasus_id; ?>" class="btn btn-warning btn-sm">
              <i class="fa fa-edit"></i> Edit Kasus
            </a>
            <a href="jurnal_tambah.php?kasus_id=<?php echo $kasus_id; ?>" class="btn btn-success btn-sm">
              <i class="fa fa-plus"></i> Tambah Jurnal
            </a>
            <a href="kasus_siswa_cetak.php?id=<?php echo $kasus_id; ?>" class="btn btn-danger btn-sm" target="_blank">
              <i class="fa fa-file-pdf-o"></i> Cetak PDF
            </a>
          </div>
        </div>
      </div>

      <!-- Deskripsi dan Jurnal -->
      <div class="col-md-8">
        <!-- Deskripsi Awal -->
        <div class="box box-info">
          <div class="box-header with-border">
            <h3 class="box-title">
              <i class="fa fa-file-text"></i> Deskripsi Masalah
            </h3>
          </div>
          <div class="box-body">
            <h4><?php echo $kasus['judul_kasus']; ?></h4>
            <p><?php echo nl2br($kasus['deskripsi_awal']); ?></p>
          </div>
        </div>

        <!-- Jurnal Perkembangan -->
        <div class="box box-success">
          <div class="box-header with-border">
            <h3 class="box-title">
              <i class="fa fa-book"></i> Jurnal Perkembangan Kasus
            </h3>
          </div>
          <div class="box-body">
            <style>
            /* Fix timeline visual issues */
            .timeline {
              position: relative;
              padding: 0;
            }
            .timeline::before {
              background: #d2d6de;
              content: '';
              height: 100%;
              left: 30px;
              position: absolute;
              top: 0;
              width: 2px;
              z-index: 1;
            }
            .timeline > div {
              position: relative;
              margin-bottom: 20px;
            }
            .timeline > div > i {
              background: #3c8dbc;
              border-radius: 50%;
              color: #fff;
              font-size: 12px;
              height: 30px;
              left: 18px;
              line-height: 30px;
              position: absolute;
              text-align: center;
              top: 0;
              width: 30px;
              z-index: 2;
            }
            .timeline > div > .timeline-item {
              background: #fff;
              border: 1px solid #d2d6de;
              border-radius: 3px;
              box-shadow: 0 1px 1px rgba(0,0,0,0.1);
              margin-left: 60px;
              margin-right: 15px;
              padding: 0;
              position: relative;
            }
            .timeline > div > .timeline-item > .timeline-header {
              border-bottom: 1px solid #f4f4f4;
              color: #555;
              font-size: 16px;
              line-height: 1.1;
              margin: 0;
              padding: 10px;
            }
            .timeline > div > .timeline-item > .timeline-body,
            .timeline > div > .timeline-item > .timeline-footer {
              padding: 10px;
            }
            .timeline > div > .timeline-item > .timeline-footer {
              background: #f9f9f9;
              border-top: 1px solid #f4f4f4;
            }
            .time-label > span {
              background: #00a65a;
              border-radius: 4px;
              color: #fff;
              display: inline-block;
              font-size: 12px;
              font-weight: 600;
              padding: 5px 10px;
            }
            </style>
            <?php if(mysqli_num_rows($result_jurnal) > 0) { ?>
              <div class="timeline">
                <?php 
                $no_jurnal = 1;
                while($jurnal = mysqli_fetch_assoc($result_jurnal)) { 
                ?>
                <div class="time-label">
                  <span class="bg-green">
                    <?php echo date('d M Y', strtotime($jurnal['tanggal_konseling'])); ?>
                  </span>
                </div>
                
                <div>
                  <i class="fa fa-comments bg-blue"></i>
                  <div class="timeline-item">
                    <h3 class="timeline-header">
                      Sesi Konseling #<?php echo $no_jurnal++; ?>
                    </h3>
                    <div class="timeline-body">
                      <div class="row">
                        <div class="col-md-12">
                          <h5><i class="fa fa-comment"></i> Uraian Sesi:</h5>
                          <p><?php echo nl2br($jurnal['uraian_sesi']); ?></p>
                          
                          <?php if(!empty($jurnal['analisis_diagnosis'])) { ?>
                          <h5><i class="fa fa-search"></i> Analisis/Diagnosis:</h5>
                          <p><?php echo nl2br($jurnal['analisis_diagnosis']); ?></p>
                          <?php } ?>
                          
                          <?php if(!empty($jurnal['tindakan_intervensi'])) { ?>
                          <h5><i class="fa fa-cogs"></i> Tindakan/Intervensi:</h5>
                          <p><?php echo nl2br($jurnal['tindakan_intervensi']); ?></p>
                          <?php } ?>
                          
                          <?php if(!empty($jurnal['rencana_tindak_lanjut'])) { ?>
                          <h5><i class="fa fa-tasks"></i> Rencana Tindak Lanjut:</h5>
                          <p><?php echo nl2br($jurnal['rencana_tindak_lanjut']); ?></p>
                          <?php } ?>
                          
                          <?php if(!empty($jurnal['lampiran_file'])) { ?>
                          <h5><i class="fa fa-paperclip"></i> Lampiran:</h5>
                          <a href="../<?php echo $jurnal['lampiran_file']; ?>" target="_blank" class="btn btn-info btn-xs">
                            <i class="fa fa-download"></i> Download File
                          </a>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                    <div class="timeline-footer">
                      <a href="jurnal_edit.php?id=<?php echo $jurnal['jurnal_id']; ?>" class="btn btn-warning btn-xs">
                        <i class="fa fa-edit"></i> Edit
                      </a>
                      <a href="jurnal_hapus.php?id=<?php echo $jurnal['jurnal_id']; ?>" 
                         class="btn btn-danger btn-xs" 
                         onclick="return confirm('Yakin ingin menghapus jurnal ini?')">
                        <i class="fa fa-trash"></i> Hapus
                      </a>
                    </div>
                  </div>
                </div>
                <?php } ?>
                
                <div>
                  <i class="fa fa-clock-o bg-gray"></i>
                </div>
              </div>
            <?php } else { ?>
              <div class="alert alert-info">
                <i class="fa fa-info-circle"></i> Belum ada jurnal perkembangan untuk kasus ini.
                <a href="jurnal_tambah.php?kasus_id=<?php echo $kasus_id; ?>" class="btn btn-success btn-sm pull-right">
                  <i class="fa fa-plus"></i> Tambah Jurnal Pertama
                </a>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php include 'footer.php'; ?>
