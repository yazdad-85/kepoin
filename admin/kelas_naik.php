<?php
include 'header.php';
include 'functions_academic_year.php';
include 'functions_naik_kelas.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] != 'administrator') {
  echo '<div class="content-wrapper"><section class="content"><div class="alert alert-danger">Hanya administrator.</div></section></div>';
  include 'footer.php';
  exit;
}

$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
if ($step < 1 || $step > 4) $step = 1;
$is_done = isset($_GET['done']);
?>
<div class="content-wrapper">
  <section class="content-header">
    <h1>Naik Kelas <small>Pindah siswa ke tahun ajaran baru</small></h1>
  </section>
  <section class="content">
    <div class="box box-success">
      <div class="box-header"><h3 class="box-title"><?php echo $is_done ? 'Selesai' : 'Langkah '.$step.' dari 4'; ?></h3></div>
      <div class="box-body">
        <?php if ($is_done):
          $done_msg = isset($_GET['msg']) ? $_GET['msg'] : '';
          $done_ta_tujuan = isset($_GET['ta_tujuan']) ? (int)$_GET['ta_tujuan'] : 0;
        ?>
          <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="fa fa-check-circle"></i> Proses naik kelas selesai. <?php echo htmlspecialchars($done_msg); ?>
          </div>
          <p>
            <a href="kelas.php?ta=<?php echo $done_ta_tujuan; ?>" class="btn btn-primary"><i class="fa fa-users"></i> Lihat Kelas Tahun Ajaran Tujuan</a>
            <a href="kelas_naik.php" class="btn btn-default"><i class="fa fa-refresh"></i> Naik Kelas Lagi</a>
          </p>
          <div class="alert alert-warning">
            <i class="fa fa-info-circle"></i> Jangan lupa untuk mengimpor <strong>siswa baru (kelas X)</strong> ke tahun ajaran ini melalui menu <strong>Kelas &rarr; Siswa &rarr; Import Excel</strong>.
          </div>
        <?php else: ?>
        <?php if (isset($_GET['alert']) && $_GET['alert'] === 'error'): ?>
          <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="fa fa-times-circle"></i> <?php echo htmlspecialchars(isset($_GET['msg']) ? $_GET['msg'] : 'Terjadi kesalahan.'); ?>
          </div>
        <?php endif; ?>
        <?php if ($step === 1): ?>
          <form method="get" action="kelas_naik.php">
            <input type="hidden" name="step" value="2">
            <div class="form-group">
              <label>Tahun Ajaran Asal</label>
              <select name="ta_asal" class="form-control" required>
                <?php
                $ta = mysqli_query($koneksi, "SELECT * FROM ta ORDER BY ta_id DESC");
                while ($j = mysqli_fetch_array($ta)) {
                  echo '<option value="'.$j['ta_id'].'">'.htmlspecialchars($j['ta_nama']).($j['ta_status']==1?' (Aktif)':'').'</option>';
                }
                ?>
              </select>
            </div>
            <div class="form-group">
              <label>Tahun Ajaran Tujuan</label>
              <select name="ta_tujuan" class="form-control" required>
                <?php
                $ta = mysqli_query($koneksi, "SELECT * FROM ta ORDER BY ta_id DESC");
                while ($j = mysqli_fetch_array($ta)) {
                  echo '<option value="'.$j['ta_id'].'">'.htmlspecialchars($j['ta_nama']).($j['ta_status']==1?' (Aktif)':'').'</option>';
                }
                ?>
              </select>
            </div>
            <p class="help-block">TA tujuan harus sudah dibuat di menu Tahun Ajaran.</p>
            <a href="kelas.php" class="btn btn-default">Batal</a>
            <button type="submit" class="btn btn-success">Lanjut: Pemetaan Kelas</button>
          </form>
        <?php elseif ($step === 2):
          $ta_asal = (int)$_GET['ta_asal'];
          $ta_tujuan = (int)$_GET['ta_tujuan'];
          if ($ta_asal === $ta_tujuan) {
            echo '<div class="alert alert-danger">TA asal dan tujuan harus berbeda. <a href="kelas_naik.php">Kembali</a></div>';
          } else {
            $kelas_asal = mysqli_query($koneksi, "SELECT k.*, j.jurusan_nama FROM kelas k JOIN jurusan j ON k.kelas_jurusan=j.jurusan_id WHERE k.kelas_ta='$ta_asal' ORDER BY k.kelas_nama");
            $kelas_tujuan_opts = array();
            $qt = mysqli_query($koneksi, "SELECT * FROM kelas WHERE kelas_ta='$ta_tujuan' ORDER BY kelas_nama");
            while ($kt = mysqli_fetch_assoc($qt)) $kelas_tujuan_opts[] = $kt;
        ?>
          <form method="get" action="kelas_naik.php">
            <input type="hidden" name="step" value="3">
            <input type="hidden" name="ta_asal" value="<?php echo $ta_asal; ?>">
            <input type="hidden" name="ta_tujuan" value="<?php echo $ta_tujuan; ?>">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>Kelas Asal</th>
                  <th>Jurusan</th>
                  <th>Usulan / Kelas Tujuan (naik)</th>
                  <th>Kelas Tinggal (tingkat sama)</th>
                </tr>
              </thead>
              <tbody>
              <?php while ($k = mysqli_fetch_assoc($kelas_asal)):
                $tingkat = naik_kelas_detect_tingkat($k['kelas_nama']);
                $usulan = naik_kelas_suggest_promote_name($k['kelas_nama']);
                $stay = naik_kelas_suggest_stay_name($k['kelas_nama']);
                $kid = (int)$k['kelas_id'];
              ?>
                <tr>
                  <td><?php echo htmlspecialchars($k['kelas_nama']); ?></td>
                  <td><?php echo htmlspecialchars($k['jurusan_nama']); ?></td>
                  <td>
                    <?php if ($tingkat === 'XII'): ?>
                      <em>Lulus (tamat)</em>
                      <input type="hidden" name="map_naik[<?php echo $kid; ?>]" value="lulus">
                    <?php else: ?>
                      <select name="map_naik[<?php echo $kid; ?>]" class="form-control">
                        <option value="new:<?php echo htmlspecialchars($usulan ?: 'XI'); ?>">Buat baru: <?php echo htmlspecialchars($usulan ?: '(isi manual di bawah)'); ?></option>
                        <?php foreach ($kelas_tujuan_opts as $kt): ?>
                          <option value="id:<?php echo (int)$kt['kelas_id']; ?>"><?php echo htmlspecialchars($kt['kelas_nama']); ?></option>
                        <?php endforeach; ?>
                      </select>
                      <?php if (!$usulan): ?>
                        <input type="text" name="map_naik_nama[<?php echo $kid; ?>]" class="form-control" placeholder="Nama kelas tujuan" required>
                      <?php else: ?>
                        <input type="hidden" name="map_naik_nama[<?php echo $kid; ?>]" value="<?php echo htmlspecialchars($usulan); ?>">
                      <?php endif; ?>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if ($tingkat === 'XII'): ?>
                      —
                    <?php else: ?>
                      <select name="map_tinggal[<?php echo $kid; ?>]" class="form-control">
                        <option value="new:<?php echo htmlspecialchars($stay); ?>">Buat baru: <?php echo htmlspecialchars($stay); ?></option>
                        <?php foreach ($kelas_tujuan_opts as $kt): ?>
                          <option value="id:<?php echo (int)$kt['kelas_id']; ?>"><?php echo htmlspecialchars($kt['kelas_nama']); ?></option>
                        <?php endforeach; ?>
                      </select>
                      <input type="hidden" name="map_tinggal_nama[<?php echo $kid; ?>]" value="<?php echo htmlspecialchars($stay); ?>">
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endwhile; ?>
              </tbody>
            </table>
            <a href="kelas_naik.php" class="btn btn-default">Kembali</a>
            <button type="submit" class="btn btn-success">Lanjut: Daftar Siswa</button>
          </form>
        <?php }
        elseif ($step === 3):
          $ta_asal = isset($_GET['ta_asal']) ? (int)$_GET['ta_asal'] : 0;
          $ta_tujuan = isset($_GET['ta_tujuan']) ? (int)$_GET['ta_tujuan'] : 0;
          $map_naik = isset($_GET['map_naik']) && is_array($_GET['map_naik']) ? $_GET['map_naik'] : array();
          $map_tinggal = isset($_GET['map_tinggal']) && is_array($_GET['map_tinggal']) ? $_GET['map_tinggal'] : array();
          $map_naik_nama = isset($_GET['map_naik_nama']) && is_array($_GET['map_naik_nama']) ? $_GET['map_naik_nama'] : array();
          $map_tinggal_nama = isset($_GET['map_tinggal_nama']) && is_array($_GET['map_tinggal_nama']) ? $_GET['map_tinggal_nama'] : array();

          if ($ta_asal < 1 || $ta_tujuan < 1 || $ta_asal === $ta_tujuan || empty($map_naik)) {
            echo '<div class="alert alert-danger">Data pemetaan tidak lengkap atau tidak valid. <a href="kelas_naik.php">Mulai ulang</a></div>';
          } else {
            $sudah = naik_kelas_siswa_sudah_di_ta($koneksi, $ta_tujuan);
            $sudah_set = array_flip($sudah);
        ?>
          <form method="post" action="kelas_naik.php?step=4">
            <input type="hidden" name="ta_asal" value="<?php echo $ta_asal; ?>">
            <input type="hidden" name="ta_tujuan" value="<?php echo $ta_tujuan; ?>">
            <?php
            foreach ($map_naik as $kid => $v) {
              echo '<input type="hidden" name="map_naik['.(int)$kid.']" value="'.htmlspecialchars($v).'">';
            }
            foreach ($map_tinggal as $kid => $v) {
              echo '<input type="hidden" name="map_tinggal['.(int)$kid.']" value="'.htmlspecialchars($v).'">';
            }
            foreach ($map_naik_nama as $kid => $v) {
              echo '<input type="hidden" name="map_naik_nama['.(int)$kid.']" value="'.htmlspecialchars($v).'">';
            }
            foreach ($map_tinggal_nama as $kid => $v) {
              echo '<input type="hidden" name="map_tinggal_nama['.(int)$kid.']" value="'.htmlspecialchars($v).'">';
            }

            $kelas_q = mysqli_query($koneksi, "SELECT * FROM kelas WHERE kelas_ta='$ta_asal' ORDER BY kelas_nama");
            while ($kelas = mysqli_fetch_assoc($kelas_q)):
              $kid = (int)$kelas['kelas_id'];
              $tingkat = naik_kelas_detect_tingkat($kelas['kelas_nama']);
            ?>
              <h4><?php echo htmlspecialchars($kelas['kelas_nama']); ?></h4>
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Status</th>
                    <th width="25%">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                $sq = mysqli_query($koneksi, "SELECT s.* FROM siswa s JOIN kelas_siswa ks ON s.siswa_id=ks.ks_siswa WHERE ks.ks_kelas='$kid' ORDER BY s.siswa_nama");
                $ada_siswa = false;
                while ($s = mysqli_fetch_assoc($sq)):
                  $ada_siswa = true;
                  $sid = (int)$s['siswa_id'];
                ?>
                  <tr>
                    <td><?php echo htmlspecialchars($s['siswa_nis']); ?></td>
                    <td><?php echo htmlspecialchars($s['siswa_nama']); ?></td>
                    <td><?php echo htmlspecialchars($s['siswa_status']); ?></td>
                    <td>
                      <?php if (isset($sudah_set[$sid])): ?>
                        <em class="text-muted">Sudah di TA tujuan (dilewati)</em>
                        <input type="hidden" name="aksi_siswa[<?php echo $sid; ?>]" value="skip">
                      <?php elseif ($s['siswa_status'] !== 'aktif'): ?>
                        <em class="text-muted">Bukan aktif (dilewati)</em>
                        <input type="hidden" name="aksi_siswa[<?php echo $sid; ?>]" value="skip">
                      <?php elseif ($tingkat === 'XII'): ?>
                        <em>Lulus (tamat)</em>
                        <input type="hidden" name="aksi_siswa[<?php echo $sid; ?>]" value="lulus">
                        <input type="hidden" name="siswa_kelas_asal[<?php echo $sid; ?>]" value="<?php echo $kid; ?>">
                      <?php else: ?>
                        <select name="aksi_siswa[<?php echo $sid; ?>]" class="form-control">
                          <option value="naik" selected>Naik</option>
                          <option value="tinggal">Tinggal kelas</option>
                        </select>
                        <input type="hidden" name="siswa_kelas_asal[<?php echo $sid; ?>]" value="<?php echo $kid; ?>">
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endwhile;
                if (!$ada_siswa): ?>
                  <tr><td colspan="4" class="text-muted">Tidak ada siswa di kelas ini.</td></tr>
                <?php endif; ?>
                </tbody>
              </table>
            <?php endwhile; ?>
            <a href="kelas_naik.php" class="btn btn-default">Kembali</a>
            <button type="submit" class="btn btn-success">Lanjut: Konfirmasi</button>
          </form>
        <?php } ?>
        <?php elseif ($step === 4):
          $ta_asal = isset($_POST['ta_asal']) ? (int)$_POST['ta_asal'] : 0;
          $ta_tujuan = isset($_POST['ta_tujuan']) ? (int)$_POST['ta_tujuan'] : 0;
          $aksi_siswa = isset($_POST['aksi_siswa']) && is_array($_POST['aksi_siswa']) ? $_POST['aksi_siswa'] : array();

          if ($ta_asal < 1 || $ta_tujuan < 1 || $ta_asal === $ta_tujuan || empty($aksi_siswa)) {
            echo '<div class="alert alert-danger">Data konfirmasi tidak lengkap atau tidak valid. <a href="kelas_naik.php">Mulai ulang</a></div>';
          } else {
            $c_naik = $c_tinggal = $c_lulus = $c_skip = 0;
            foreach ($aksi_siswa as $v) {
              if ($v === 'naik') $c_naik++;
              elseif ($v === 'tinggal') $c_tinggal++;
              elseif ($v === 'lulus') $c_lulus++;
              else $c_skip++;
            }
          ?>
            <div class="alert alert-info">
              Naik: <strong><?php echo $c_naik; ?></strong> &mdash;
              Tinggal: <strong><?php echo $c_tinggal; ?></strong> &mdash;
              Lulus: <strong><?php echo $c_lulus; ?></strong> &mdash;
              Dilewati: <strong><?php echo $c_skip; ?></strong>
            </div>
            <form method="post" action="kelas_naik_act.php" onsubmit="return confirm('Proses naik kelas sekarang? Tindakan ini tidak dapat dibatalkan.');">
              <?php
              foreach (array('ta_asal', 'ta_tujuan') as $f) {
                echo '<input type="hidden" name="'.$f.'" value="'.(int)$_POST[$f].'">';
              }
              foreach (array('map_naik', 'map_tinggal', 'map_naik_nama', 'map_tinggal_nama', 'aksi_siswa', 'siswa_kelas_asal') as $arr) {
                if (!isset($_POST[$arr]) || !is_array($_POST[$arr])) continue;
                foreach ($_POST[$arr] as $k => $v) {
                  echo '<input type="hidden" name="'.$arr.'['.htmlspecialchars($k).']" value="'.htmlspecialchars($v).'">';
                }
              }
              ?>
              <a href="kelas_naik.php" class="btn btn-default">Batal</a>
              <button type="submit" class="btn btn-danger">Proses Naik Kelas</button>
            </form>
          <?php } ?>
        <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>
</div>
<?php include 'footer.php'; ?>
