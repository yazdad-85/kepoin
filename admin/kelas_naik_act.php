<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
include '../koneksi.php';
include 'functions_naik_kelas.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] != 'administrator') {
  header('Location: ../admin.php?alert=belum_login');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: kelas_naik.php');
  exit;
}

$ta_asal = isset($_POST['ta_asal']) ? (int)$_POST['ta_asal'] : 0;
$ta_tujuan = isset($_POST['ta_tujuan']) ? (int)$_POST['ta_tujuan'] : 0;

if ($ta_asal < 1 || $ta_tujuan < 1 || $ta_asal === $ta_tujuan) {
  header('Location: kelas_naik.php?alert=error&msg=' . rawurlencode('Tahun ajaran asal/tujuan tidak valid.'));
  exit;
}

$ta_check = mysqli_query($koneksi, "SELECT ta_id FROM ta WHERE ta_id IN ('$ta_asal','$ta_tujuan')");
if (!$ta_check || mysqli_num_rows($ta_check) !== 2) {
  header('Location: kelas_naik.php?alert=error&msg=' . rawurlencode('Tahun ajaran asal/tujuan tidak ditemukan di database.'));
  exit;
}

$map_naik = isset($_POST['map_naik']) && is_array($_POST['map_naik']) ? $_POST['map_naik'] : array();
$map_tinggal = isset($_POST['map_tinggal']) && is_array($_POST['map_tinggal']) ? $_POST['map_tinggal'] : array();
$map_naik_nama = isset($_POST['map_naik_nama']) && is_array($_POST['map_naik_nama']) ? $_POST['map_naik_nama'] : array();
$map_tinggal_nama = isset($_POST['map_tinggal_nama']) && is_array($_POST['map_tinggal_nama']) ? $_POST['map_tinggal_nama'] : array();
$aksi_siswa = isset($_POST['aksi_siswa']) && is_array($_POST['aksi_siswa']) ? $_POST['aksi_siswa'] : array();
$siswa_kelas_asal = isset($_POST['siswa_kelas_asal']) && is_array($_POST['siswa_kelas_asal']) ? $_POST['siswa_kelas_asal'] : array();

if (empty($aksi_siswa)) {
  header('Location: kelas_naik.php?alert=error&msg=' . rawurlencode('Tidak ada siswa untuk diproses.'));
  exit;
}

/**
 * Resolve a mapping token ('id:{kelas_id}' | 'new:{nama}' | 'lulus') into a target kelas_id,
 * creating the target kelas in $ta_tujuan when needed.
 * @return int|null kelas_id, or null when token is 'lulus' (no kelas move needed)
 */
function naik_kelas_resolve_target($koneksi, $ta_tujuan, $token, $nama_baru, $jurusan_id) {
  $token = (string)$token;
  if ($token === 'lulus') {
    return null;
  }
  if (strpos($token, 'id:') === 0) {
    return (int)substr($token, 3);
  }
  if (strpos($token, 'new:') === 0) {
    $nama = trim((string)$nama_baru);
    if ($nama === '') {
      $nama = substr($token, 4);
    }
    if ($nama === '') {
      throw new Exception('Nama kelas tujuan kosong.');
    }
    return naik_kelas_find_or_create_kelas($koneksi, $ta_tujuan, $nama, $jurusan_id);
  }
  throw new Exception('Format pemetaan kelas tujuan tidak dikenal: ' . $token);
}

mysqli_begin_transaction($koneksi);
try {
  $sudah = array_flip(naik_kelas_siswa_sudah_di_ta($koneksi, $ta_tujuan));
  $stats = array('naik' => 0, 'tinggal' => 0, 'lulus' => 0, 'skip' => 0);

  // Cache jurusan per kelas asal (avoids per-student lookups; never touches poin/BK tables).
  $jurusan_cache = array();
  $jq = mysqli_query($koneksi, "SELECT kelas_id, kelas_jurusan FROM kelas WHERE kelas_ta='$ta_asal'");
  if ($jq === false) {
    throw new Exception('Gagal membaca data kelas asal: ' . mysqli_error($koneksi));
  }
  while ($r = mysqli_fetch_assoc($jq)) {
    $jurusan_cache[(int)$r['kelas_id']] = (int)$r['kelas_jurusan'];
  }

  foreach ($aksi_siswa as $sid => $aksi) {
    $sid = (int)$sid;
    $aksi = (string)$aksi;
    if ($sid <= 0) {
      continue;
    }

    if ($aksi === 'skip' || isset($sudah[$sid])) {
      $stats['skip']++;
      continue;
    }

    $kid_asal = isset($siswa_kelas_asal[$sid]) ? (int)$siswa_kelas_asal[$sid] : 0;

    if ($aksi === 'lulus') {
      $r = mysqli_query($koneksi, "UPDATE siswa SET siswa_status='tamat' WHERE siswa_id='$sid'");
      if ($r === false) {
        throw new Exception('Gagal memperbarui status siswa #' . $sid . ' menjadi tamat: ' . mysqli_error($koneksi));
      }
      $stats['lulus']++;
      continue;
    }

    if ($aksi !== 'naik' && $aksi !== 'tinggal') {
      throw new Exception('Aksi tidak dikenal untuk siswa #' . $sid . ': ' . $aksi);
    }

    if ($kid_asal <= 0 || !isset($jurusan_cache[$kid_asal])) {
      throw new Exception('Kelas asal tidak valid untuk siswa #' . $sid);
    }
    $jurusan_id = $jurusan_cache[$kid_asal];

    if ($aksi === 'naik') {
      if (!isset($map_naik[$kid_asal])) {
        throw new Exception('Pemetaan naik tidak ditemukan untuk kelas asal #' . $kid_asal);
      }
      $token = $map_naik[$kid_asal];
      $nama = isset($map_naik_nama[$kid_asal]) ? $map_naik_nama[$kid_asal] : '';
    } else {
      if (!isset($map_tinggal[$kid_asal])) {
        throw new Exception('Pemetaan tinggal tidak ditemukan untuk kelas asal #' . $kid_asal);
      }
      $token = $map_tinggal[$kid_asal];
      $nama = isset($map_tinggal_nama[$kid_asal]) ? $map_tinggal_nama[$kid_asal] : '';
    }

    $target_kelas_id = naik_kelas_resolve_target($koneksi, $ta_tujuan, $token, $nama, $jurusan_id);
    if (!$target_kelas_id || $target_kelas_id <= 0) {
      throw new Exception('Gagal menentukan kelas tujuan untuk siswa #' . $sid);
    }

    // Defensive check: reject tampered "id:" tokens pointing outside the target TA.
    $tk = mysqli_query($koneksi, "SELECT kelas_ta FROM kelas WHERE kelas_id='$target_kelas_id'");
    $tk_row = $tk ? mysqli_fetch_assoc($tk) : null;
    if (!$tk_row || (int)$tk_row['kelas_ta'] !== $ta_tujuan) {
      throw new Exception('Kelas tujuan #' . $target_kelas_id . ' tidak berada pada tahun ajaran tujuan.');
    }

    $ins = mysqli_query($koneksi, "INSERT INTO kelas_siswa (ks_id, ks_siswa, ks_kelas) VALUES (NULL, '$sid', '$target_kelas_id')");
    if ($ins === false) {
      throw new Exception('Gagal menambahkan siswa #' . $sid . ' ke kelas tujuan: ' . mysqli_error($koneksi));
    }

    if ($aksi === 'naik') {
      $stats['naik']++;
    } else {
      $stats['tinggal']++;
    }
  }

  mysqli_commit($koneksi);

  $msg = 'Naik: ' . $stats['naik'] . ', Tinggal: ' . $stats['tinggal'] . ', Lulus: ' . $stats['lulus'] . ', Dilewati: ' . $stats['skip'] . '.';
  header('Location: kelas_naik.php?done=1&msg=' . rawurlencode($msg) . '&ta_tujuan=' . $ta_tujuan);
  exit;
} catch (Exception $e) {
  mysqli_rollback($koneksi);
  header('Location: kelas_naik.php?alert=error&msg=' . rawurlencode($e->getMessage()));
  exit;
}
