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
?>
<div class="content-wrapper">
  <section class="content-header">
    <h1>Naik Kelas <small>Pindah siswa ke tahun ajaran baru</small></h1>
  </section>
  <section class="content">
    <div class="box box-success">
      <div class="box-header"><h3 class="box-title">Langkah <?php echo $step; ?> dari 4</h3></div>
      <div class="box-body">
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
        elseif ($step === 3 || $step === 4): ?>
          <div class="alert alert-warning">Langkah <?php echo $step; ?> akan ditambahkan di Task 4.</div>
          <a href="kelas_naik.php" class="btn btn-default">Kembali ke langkah 1</a>
        <?php endif; ?>
      </div>
    </div>
  </section>
</div>
<?php include 'footer.php'; ?>
