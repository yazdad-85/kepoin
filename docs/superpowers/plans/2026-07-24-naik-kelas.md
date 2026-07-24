# Naik Kelas & Filter Tahun Ajaran Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Add a class-promotion wizard (X→XI, XI→XII, XII→tamat) that preserves poin/BK history, plus consistent academic-year filters for poin and BK lists.

**Architecture:** Pure helper functions for name mapping and TA date/membership filters; a multi-step admin wizard that INSERTs new `kelas`/`kelas_siswa` rows (never moves old rows or poin/BK); list pages gain `ta_filter` with default = active TA and `all` = semua tahun.

**Tech Stack:** PHP 8.2, MySQLi, existing AdminLTE admin UI, CLI assert scripts under `tests/` (no PHPUnit in repo).

**Spec:** `docs/superpowers/specs/2026-07-24-naik-kelas-design.md`

---

## File map

| File | Responsibility |
|------|----------------|
| `functions_academic_year.php` | Shared helpers: trim TA name, date range from `ta_nama`, BK filter SQL fragment, resolve active TA id |
| `admin/functions_naik_kelas.php` | Promote class-name mapping, suggest stay-level name, find/create target kelas, detect tingkat (X/XI/XII) |
| `admin/functions_academic_year.php` | Keep in sync with root helpers used by admin includes (copy new functions after root update) |
| `admin/kelas_naik.php` | Wizard UI (steps 1–4) |
| `admin/kelas_naik_act.php` | POST handler: transactional promote |
| `admin/kelas.php` | Entry button “Naik Kelas” |
| `admin/input_prestasi.php` | Fix `ta_filter`: default active, value `all` = semua |
| `admin/input_pelanggaran.php` | Same as prestasi |
| `admin/kasus_siswa.php` | Add TA filter (date OR kelas membership) |
| `admin/jurnal.php` | Same BK TA filter pattern |
| `admin/kunjungan_rumah.php` | Same BK TA filter pattern |
| `admin/layanan_bk.php` | Same BK TA filter pattern |
| `tests/test_naik_kelas_helpers.php` | CLI asserts for mapping + date range |

Do **not** modify `master adm bk/` in this plan (parallel copy; out of scope).

---

### Task 1: Helper — parse & suggest class names

**Files:**
- Create: `admin/functions_naik_kelas.php`
- Create: `tests/test_naik_kelas_helpers.php`

- [ ] **Step 1: Write failing CLI test**

Create `tests/test_naik_kelas_helpers.php`:

```php
<?php
require_once __DIR__ . '/../admin/functions_naik_kelas.php';

function assert_eq($actual, $expected, $label) {
    if ($actual !== $expected) {
        fwrite(STDERR, "FAIL: $label\n  expected: " . var_export($expected, true) . "\n  actual:   " . var_export($actual, true) . "\n");
        exit(1);
    }
    echo "PASS: $label\n";
}

assert_eq(naik_kelas_detect_tingkat('X'), 'X', 'detect X');
assert_eq(naik_kelas_detect_tingkat('X-1'), 'X', 'detect X-1');
assert_eq(naik_kelas_detect_tingkat('XI-2'), 'XI', 'detect XI-2');
assert_eq(naik_kelas_detect_tingkat('XII IPA'), 'XII', 'detect XII IPA');
assert_eq(naik_kelas_detect_tingkat('  xi ips '), 'XI', 'detect trimmed case');

assert_eq(naik_kelas_suggest_promote_name('X'), 'XI', 'promote X');
assert_eq(naik_kelas_suggest_promote_name('X-1'), 'XI-1', 'promote X-1');
assert_eq(naik_kelas_suggest_promote_name('XI-2'), 'XII-2', 'promote XI-2');
assert_eq(naik_kelas_suggest_promote_name('XII IPA'), null, 'promote XII => null (lulus)');
assert_eq(naik_kelas_suggest_stay_name('XI-1'), 'XI-1', 'stay keeps name');

echo "All tests passed.\n";
```

- [ ] **Step 2: Run test — expect FAIL**

Run:

```bash
php tests/test_naik_kelas_helpers.php
```

Expected: fatal error / FAIL because functions do not exist yet.

- [ ] **Step 3: Implement helpers**

Create `admin/functions_naik_kelas.php`:

```php
<?php
/**
 * Helpers for naik kelas (class promotion).
 */

function naik_kelas_normalize_name($nama) {
    return trim(preg_replace('/\s+/', ' ', (string)$nama));
}

/**
 * @return string|null 'X'|'XI'|'XII'|null
 */
function naik_kelas_detect_tingkat($nama) {
    $n = strtoupper(naik_kelas_normalize_name($nama));
    if (preg_match('/^XII\b/', $n)) return 'XII';
    if (preg_match('/^XI\b/', $n)) return 'XI';
    if (preg_match('/^X\b/', $n)) return 'X';
    return null;
}

/**
 * Suggest destination class name for promotion. XII => null (graduate).
 * @return string|null
 */
function naik_kelas_suggest_promote_name($nama) {
    $nama = naik_kelas_normalize_name($nama);
    $tingkat = naik_kelas_detect_tingkat($nama);
    if ($tingkat === null) return null;
    if ($tingkat === 'XII') return null;

    // Replace leading tingkat only (preserve suffix like -1, IPA)
    if ($tingkat === 'X') {
        return preg_replace('/^X\b/i', 'XI', $nama, 1);
    }
    if ($tingkat === 'XI') {
        return preg_replace('/^XI\b/i', 'XII', $nama, 1);
    }
    return null;
}

function naik_kelas_suggest_stay_name($nama) {
    return naik_kelas_normalize_name($nama);
}

/**
 * Find kelas in TA by exact trimmed name + jurusan, or create it.
 * @return int kelas_id
 */
function naik_kelas_find_or_create_kelas($koneksi, $ta_id, $nama, $jurusan_id) {
    $ta_id = (int)$ta_id;
    $jurusan_id = (int)$jurusan_id;
    $nama = naik_kelas_normalize_name($nama);
    $nama_esc = mysqli_real_escape_string($koneksi, $nama);

    $q = mysqli_query($koneksi, "SELECT kelas_id, kelas_nama FROM kelas WHERE kelas_ta='$ta_id' AND kelas_jurusan='$jurusan_id'");
    while ($row = mysqli_fetch_assoc($q)) {
        if (naik_kelas_normalize_name($row['kelas_nama']) === $nama) {
            return (int)$row['kelas_id'];
        }
    }

    mysqli_query($koneksi, "INSERT INTO kelas (kelas_nama, kelas_jurusan, kelas_ta) VALUES ('$nama_esc', '$jurusan_id', '$ta_id')");
    return (int)mysqli_insert_id($koneksi);
}

/**
 * Siswa IDs already enrolled in any kelas of target TA.
 * @return int[]
 */
function naik_kelas_siswa_sudah_di_ta($koneksi, $ta_id) {
    $ta_id = (int)$ta_id;
    $ids = array();
    $q = mysqli_query($koneksi, "SELECT DISTINCT ks.ks_siswa AS id
        FROM kelas_siswa ks
        JOIN kelas k ON ks.ks_kelas = k.kelas_id
        WHERE k.kelas_ta = '$ta_id'");
    while ($r = mysqli_fetch_assoc($q)) {
        $ids[] = (int)$r['id'];
    }
    return $ids;
}
```

- [ ] **Step 4: Run test — expect PASS**

```bash
php tests/test_naik_kelas_helpers.php
```

Expected: all PASS lines, exit 0.

- [ ] **Step 5: Commit**

```bash
git add admin/functions_naik_kelas.php tests/test_naik_kelas_helpers.php
git commit -m "feat: add naik kelas name-mapping helpers and CLI tests"
```

---

### Task 2: Helper — TA date range & BK filter SQL

**Files:**
- Modify: `functions_academic_year.php`
- Modify: `admin/functions_academic_year.php` (mirror new functions)
- Modify: `tests/test_naik_kelas_helpers.php`

- [ ] **Step 1: Extend CLI test**

Append to `tests/test_naik_kelas_helpers.php` (after requires, also require root helpers):

```php
require_once __DIR__ . '/../functions_academic_year.php';

$range = getAcademicYearDateRange('2025/2026');
assert_eq($range['start'], '2025-07-01', 'TA start');
assert_eq($range['end'], '2026-06-30', 'TA end');

$range2 = getAcademicYearDateRange('2024/2025 ');
assert_eq($range2['start'], '2024-07-01', 'TA start trimmed');

$sql = buildBkTaFilterSql('k.tanggal_pelaporan', 'k.siswa_id', 4);
// Must mention date bounds and kelas_ta
if (strpos($sql, '202') === false && strpos($sql, 'kelas_ta') === false) {
    // buildBkTaFilterSql needs ta row — test pure date helper above; for SQL use fixed range overload:
}
$sql2 = buildBkTaFilterSqlWithRange('k.tanggal_pelaporan', 'k.siswa_id', '2025-07-01', '2026-06-30', 4);
assert_eq(strpos($sql2, '2025-07-01') !== false, true, 'SQL has start');
assert_eq(strpos($sql2, 'kelas_ta') !== false, true, 'SQL has kelas_ta');
assert_eq(strpos($sql2, 'siswa_id') !== false, true, 'SQL has siswa join path');
```

- [ ] **Step 2: Run — expect FAIL** on missing functions.

- [ ] **Step 3: Add to `functions_academic_year.php`** (before closing `?>` or at end of file):

```php
/**
 * Parse ta_nama like "2025/2026" into Juli–Juni date range.
 * @return array{start:string,end:string}|false
 */
function getAcademicYearDateRange($ta_nama) {
    $ta_nama = trim((string)$ta_nama);
    if (!preg_match('/^(\d{4})\s*\/\s*(\d{4})$/', $ta_nama, $m)) {
        return false;
    }
    $y1 = (int)$m[1];
    $y2 = (int)$m[2];
    return array(
        'start' => sprintf('%04d-07-01', $y1),
        'end'   => sprintf('%04d-06-30', $y2),
    );
}

/**
 * SQL AND-fragment: row matches TA if date in range OR siswa has kelas in that TA.
 * $date_expr e.g. 'k.tanggal_pelaporan'; $siswa_id_expr e.g. 'k.siswa_id'
 */
function buildBkTaFilterSqlWithRangeEscaped($date_expr, $siswa_id_expr, $start, $end, $ta_id) {
    $ta_id = (int)$ta_id;
    $start = preg_replace('/[^0-9\-]/', '', $start);
    $end = preg_replace('/[^0-9\-]/', '', $end);
    return " AND (
        ($date_expr >= '$start' AND $date_expr <= '$end')
        OR $siswa_id_expr IN (
            SELECT ks.ks_siswa FROM kelas_siswa ks
            INNER JOIN kelas kta ON ks.ks_kelas = kta.kelas_id
            WHERE kta.kelas_ta = '$ta_id'
        )
    )";
}

/**
 * Resolve filter from GET: missing key => active ta_id; 'all' => null; else int.
 * @return int|null null means semua tahun
 */
function resolveTaFilterFromRequest($koneksi, $get_key = 'ta_filter') {
    if (!isset($_GET[$get_key])) {
        $row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT ta_id FROM ta WHERE ta_status=1 LIMIT 1"));
        return $row ? (int)$row['ta_id'] : null;
    }
    $v = $_GET[$get_key];
    if ($v === 'all') {
        return null;
    }
    return (int)$v;
}

/**
 * HTML options for TA filter. $selected: int|null|'all' — null/all => Semua selected.
 */
function renderTaFilterOptions($koneksi, $selected) {
    $html = '';
    $all_sel = ($selected === null || $selected === 'all') ? " selected" : '';
    $html .= "<option value=\"all\"$all_sel>-- Semua Tahun Ajaran --</option>";
    $q = mysqli_query($koneksi, "SELECT * FROM ta ORDER BY ta_id DESC");
    while ($ta = mysqli_fetch_assoc($q)) {
        $sel = (is_int($selected) || ctype_digit((string)$selected)) && (int)$selected === (int)$ta['ta_id'] ? ' selected' : '';
        $aktif = ((int)$ta['ta_status'] === 1) ? ' (Aktif)' : '';
        $html .= '<option value="'.(int)$ta['ta_id'].'"'.$sel.'>'.htmlspecialchars($ta['ta_nama']).$aktif.'</option>';
    }
    return $html;
}
```

**Important:** For CLI tests, call `buildBkTaFilterSqlWithRangeEscaped` only (no mysqli). Copy the same new functions into `admin/functions_academic_year.php`.

Fix `resolveTaFilterFromRequest` so:
- GET key absent → active TA id
- GET `ta_filter=all` → null (semua)
- GET numeric → that id

Update test to only use `getAcademicYearDateRange` and `buildBkTaFilterSqlWithRangeEscaped`.

- [ ] **Step 4: Run tests — PASS**

```bash
php tests/test_naik_kelas_helpers.php
```

- [ ] **Step 5: Commit**

```bash
git add functions_academic_year.php admin/functions_academic_year.php tests/test_naik_kelas_helpers.php
git commit -m "feat: add academic-year date range and BK filter SQL helpers"
```

---

### Task 3: Wizard UI — steps 1–2 (TA + mapping)

**Files:**
- Create: `admin/kelas_naik.php`
- Modify: `admin/kelas.php` (button)

- [ ] **Step 1: Add entry button on `admin/kelas.php`**

In the `btn-group pull-right` near “Tambah Kelas” (around line 48–50), add:

```php
<a href="kelas_naik.php" class="btn btn-success btn-sm"><i class="fa fa-level-up"></i> &nbsp; Naik Kelas</a>
```

- [ ] **Step 2: Create wizard skeleton `admin/kelas_naik.php`**

```php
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
        endif; ?>
        <!-- Steps 3–4 added in Task 4 -->
      </div>
    </div>
  </section>
</div>
<?php include 'footer.php'; ?>
```

- [ ] **Step 3: Manual check**

1. Login admin → Kelas → tombol Naik Kelas terlihat.
2. Step 1→2 menampilkan mapping; XII = Lulus.

- [ ] **Step 4: Commit**

```bash
git add admin/kelas.php admin/kelas_naik.php
git commit -m "feat: add naik kelas wizard steps 1-2 and entry button"
```

---

### Task 4: Wizard UI — steps 3–4 + transactional act

**Files:**
- Modify: `admin/kelas_naik.php` (steps 3–4)
- Create: `admin/kelas_naik_act.php`

- [ ] **Step 1: Add step 3 (siswa list) and step 4 (confirm) in `kelas_naik.php`**

For step 3: given `ta_asal`, `ta_tujuan`, and mapping arrays from GET, list each aktif siswa in each non-XII kelas with radio/select: `naik` (default) | `tinggal`. Skip siswa already in `naik_kelas_siswa_sudah_di_ta`. XII siswa listed as “akan diluluskan” (no choice).

Pass mapping through hidden inputs to step 4, then step 4 POSTs to `kelas_naik_act.php`.

Minimal step 3 pattern:

```php
<?php elseif ($step === 3):
  $ta_asal = (int)$_GET['ta_asal'];
  $ta_tujuan = (int)$_GET['ta_tujuan'];
  $map_naik = isset($_GET['map_naik']) ? $_GET['map_naik'] : array();
  $map_tinggal = isset($_GET['map_tinggal']) ? $_GET['map_tinggal'] : array();
  $map_naik_nama = isset($_GET['map_naik_nama']) ? $_GET['map_naik_nama'] : array();
  $map_tinggal_nama = isset($_GET['map_tinggal_nama']) ? $_GET['map_tinggal_nama'] : array();
  $sudah = naik_kelas_siswa_sudah_di_ta($koneksi, $ta_tujuan);
  $sudah_set = array_flip($sudah);
?>
<form method="post" action="kelas_naik.php?step=4">
  <input type="hidden" name="ta_asal" value="<?php echo $ta_asal; ?>">
  <input type="hidden" name="ta_tujuan" value="<?php echo $ta_tujuan; ?>">
  <?php
  // re-emit maps as hidden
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
  while ($kelas = mysqli_fetch_assoc($kelas_q)) {
    $kid = (int)$kelas['kelas_id'];
    $tingkat = naik_kelas_detect_tingkat($kelas['kelas_nama']);
    echo '<h4>'.htmlspecialchars($kelas['kelas_nama']).'</h4>';
    $sq = mysqli_query($koneksi, "SELECT s.* FROM siswa s JOIN kelas_siswa ks ON s.siswa_id=ks.ks_siswa WHERE ks.ks_kelas='$kid' ORDER BY s.siswa_nama");
    echo '<table class="table table-bordered"><thead><tr><th>NIS</th><th>Nama</th><th>Status</th><th>Aksi</th></tr></thead><tbody>';
    while ($s = mysqli_fetch_assoc($sq)) {
      $sid = (int)$s['siswa_id'];
      echo '<tr><td>'.htmlspecialchars($s['siswa_nis']).'</td><td>'.htmlspecialchars($s['siswa_nama']).'</td><td>'.htmlspecialchars($s['siswa_status']).'</td><td>';
      if (isset($sudah_set[$sid])) {
        echo '<em>Sudah di TA tujuan (dilewati)</em>';
        echo '<input type="hidden" name="aksi_siswa['.$sid.']" value="skip">';
      } elseif ($s['siswa_status'] !== 'aktif') {
        echo '<em>Bukan aktif (dilewati)</em>';
        echo '<input type="hidden" name="aksi_siswa['.$sid.']" value="skip">';
      } elseif ($tingkat === 'XII') {
        echo '<em>Lulus (tamat)</em>';
        echo '<input type="hidden" name="aksi_siswa['.$sid.']" value="lulus">';
        echo '<input type="hidden" name="siswa_kelas_asal['.$sid.']" value="'.$kid.'">';
      } else {
        echo '<select name="aksi_siswa['.$sid.']" class="form-control">';
        echo '<option value="naik" selected>Naik</option>';
        echo '<option value="tinggal">Tinggal kelas</option>';
        echo '</select>';
        echo '<input type="hidden" name="siswa_kelas_asal['.$sid.']" value="'.$kid.'">';
      }
      echo '</td></tr>';
    }
    echo '</tbody></table>';
  }
  ?>
  <button type="submit" class="btn btn-success">Lanjut: Konfirmasi</button>
</form>
<?php elseif ($step === 4):
  // Show counts from POST, then form POST to kelas_naik_act.php with all hidden fields
  $aksi = isset($_POST['aksi_siswa']) ? $_POST['aksi_siswa'] : array();
  $c_naik = $c_tinggal = $c_lulus = $c_skip = 0;
  foreach ($aksi as $v) {
    if ($v === 'naik') $c_naik++;
    elseif ($v === 'tinggal') $c_tinggal++;
    elseif ($v === 'lulus') $c_lulus++;
    else $c_skip++;
  }
?>
  <div class="alert alert-info">
    Naik: <strong><?php echo $c_naik; ?></strong> —
    Tinggal: <strong><?php echo $c_tinggal; ?></strong> —
    Lulus: <strong><?php echo $c_lulus; ?></strong> —
    Dilewati: <strong><?php echo $c_skip; ?></strong>
  </div>
  <form method="post" action="kelas_naik_act.php" onsubmit="return confirm('Proses naik kelas sekarang?');">
    <?php
    // Re-post all maps + aksi + siswa_kelas_asal + ta ids as hidden
    foreach (array('ta_asal','ta_tujuan') as $f) {
      echo '<input type="hidden" name="'.$f.'" value="'.(int)$_POST[$f].'">';
    }
    foreach (array('map_naik','map_tinggal','map_naik_nama','map_tinggal_nama','aksi_siswa','siswa_kelas_asal') as $arr) {
      if (!isset($_POST[$arr]) || !is_array($_POST[$arr])) continue;
      foreach ($_POST[$arr] as $k => $v) {
        echo '<input type="hidden" name="'.$arr.'['.htmlspecialchars($k).']" value="'.htmlspecialchars($v).'">';
      }
    }
    ?>
    <a href="kelas_naik.php" class="btn btn-default">Batal</a>
    <button type="submit" class="btn btn-danger">Proses Naik Kelas</button>
  </form>
<?php endif; ?>
```

Note: step 3 uses GET maps then POST to step 4 — wire `kelas_naik.php` to accept POST when `step=4`.

- [ ] **Step 2: Create `admin/kelas_naik_act.php`**

```php
<?php
session_start();
include '../koneksi.php';
include 'functions_naik_kelas.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] != 'administrator') {
  header('Location: ../admin.php?alert=belum_login');
  exit;
}

$ta_asal = (int)$_POST['ta_asal'];
$ta_tujuan = (int)$_POST['ta_tujuan'];
if ($ta_asal < 1 || $ta_tujuan < 1 || $ta_asal === $ta_tujuan) {
  header('Location: kelas_naik.php?alert=error&msg=' . urlencode('TA tidak valid'));
  exit;
}

$map_naik = isset($_POST['map_naik']) ? $_POST['map_naik'] : array();
$map_tinggal = isset($_POST['map_tinggal']) ? $_POST['map_tinggal'] : array();
$map_naik_nama = isset($_POST['map_naik_nama']) ? $_POST['map_naik_nama'] : array();
$map_tinggal_nama = isset($_POST['map_tinggal_nama']) ? $_POST['map_tinggal_nama'] : array();
$aksi_siswa = isset($_POST['aksi_siswa']) ? $_POST['aksi_siswa'] : array();
$siswa_kelas_asal = isset($_POST['siswa_kelas_asal']) ? $_POST['siswa_kelas_asal'] : array();

function naik_kelas_resolve_target($koneksi, $ta_tujuan, $token, $nama_baru, $jurusan_id) {
  if ($token === 'lulus') return null;
  if (strpos($token, 'id:') === 0) return (int)substr($token, 3);
  // new:Name or new: from token
  $nama = $nama_baru;
  if (strpos($token, 'new:') === 0) {
    $from_token = substr($token, 4);
    if ($from_token !== '') $nama = $from_token;
  }
  return naik_kelas_find_or_create_kelas($koneksi, $ta_tujuan, $nama, $jurusan_id);
}

mysqli_begin_transaction($koneksi);
try {
  $sudah = array_flip(naik_kelas_siswa_sudah_di_ta($koneksi, $ta_tujuan));
  $stats = array('naik'=>0,'tinggal'=>0,'lulus'=>0,'skip'=>0);

  // Cache jurusan per kelas asal
  $jurusan_cache = array();
  $jq = mysqli_query($koneksi, "SELECT kelas_id, kelas_jurusan FROM kelas WHERE kelas_ta='$ta_asal'");
  while ($r = mysqli_fetch_assoc($jq)) $jurusan_cache[(int)$r['kelas_id']] = (int)$r['kelas_jurusan'];

  foreach ($aksi_siswa as $sid => $aksi) {
    $sid = (int)$sid;
    $aksi = (string)$aksi;
    if ($aksi === 'skip' || isset($sudah[$sid])) { $stats['skip']++; continue; }

    $kid_asal = isset($siswa_kelas_asal[$sid]) ? (int)$siswa_kelas_asal[$sid] : 0;
    $jurusan_id = isset($jurusan_cache[$kid_asal]) ? $jurusan_cache[$kid_asal] : 0;

    if ($aksi === 'lulus') {
      mysqli_query($koneksi, "UPDATE siswa SET siswa_status='tamat' WHERE siswa_id='$sid'");
      $stats['lulus']++;
      continue;
    }

    if ($aksi === 'naik') {
      $token = isset($map_naik[$kid_asal]) ? $map_naik[$kid_asal] : '';
      $nama = isset($map_naik_nama[$kid_asal]) ? $map_naik_nama[$kid_asal] : '';
      $target = naik_kelas_resolve_target($koneksi, $ta_tujuan, $token, $nama, $jurusan_id);
      if (!$target) throw new Exception("Mapping naik tidak valid untuk kelas asal $kid_asal");
      mysqli_query($koneksi, "INSERT INTO kelas_siswa (ks_siswa, ks_kelas) VALUES ('$sid', '$target')");
      $stats['naik']++;
    } elseif ($aksi === 'tinggal') {
      $token = isset($map_tinggal[$kid_asal]) ? $map_tinggal[$kid_asal] : '';
      $nama = isset($map_tinggal_nama[$kid_asal]) ? $map_tinggal_nama[$kid_asal] : '';
      $target = naik_kelas_resolve_target($koneksi, $ta_tujuan, $token, $nama, $jurusan_id);
      if (!$target) throw new Exception("Mapping tinggal tidak valid untuk kelas asal $kid_asal");
      mysqli_query($koneksi, "INSERT INTO kelas_siswa (ks_siswa, ks_kelas) VALUES ('$sid', '$target')");
      $stats['tinggal']++;
    } else {
      $stats['skip']++;
    }
  }

  mysqli_commit($koneksi);
  $msg = rawurlencode('Naik:'.$stats['naik'].' Tinggal:'.$stats['tinggal'].' Lulus:'.$stats['lulus'].' Skip:'.$stats['skip']);
  header('Location: kelas_naik.php?done=1&msg='.$msg.'&ta_tujuan='.$ta_tujuan);
  exit;
} catch (Exception $e) {
  mysqli_rollback($koneksi);
  header('Location: kelas_naik.php?alert=error&msg='.rawurlencode($e->getMessage()));
  exit;
}
```

At top of `kelas_naik.php` when `isset($_GET['done'])`, show success alert + link `kelas.php?ta={ta_tujuan}` + reminder to import siswa baru di kelas X.

- [ ] **Step 3: Manual test on local DB**

1. Pastikan ada 2 TA dan kelas X/XI di TA lama.
2. Jalankan wizard sampai selesai.
3. Verifikasi: baris `kelas_siswa` baru ada; baris lama tetap; XII `tamat`; `input_prestasi`/`input_pelanggaran` count tidak berubah.

```bash
mysql -u root kepoin -e "SELECT siswa_status, COUNT(*) FROM siswa GROUP BY siswa_status; SELECT k.kelas_ta, COUNT(*) FROM kelas_siswa ks JOIN kelas k ON ks.ks_kelas=k.kelas_id GROUP BY k.kelas_ta;"
```

- [ ] **Step 4: Commit**

```bash
git add admin/kelas_naik.php admin/kelas_naik_act.php
git commit -m "feat: complete naik kelas wizard and transactional processor"
```

---

### Task 5: Fix poin filters (prestasi & pelanggaran)

**Files:**
- Modify: `admin/input_prestasi.php`
- Modify: `admin/input_pelanggaran.php`

- [ ] **Step 1: Replace TA filter select + resolution**

In both files, include helpers if needed:

```php
include_once 'functions_academic_year.php';
```

Replace the `<select name="ta_filter">` options block with:

```php
<?php
$ta_filter = resolveTaFilterFromRequest($koneksi, 'ta_filter');
// When key absent, resolveTaFilterFromRequest returns active id.
// Dropdown: use 'all' for semua.
echo renderTaFilterOptions($koneksi, $ta_filter);
?>
```

Ensure `resolveTaFilterFromRequest` treats **absent** key as active TA, and **`all`** as null.

Update count/list queries:

```php
$where_ta = '';
if ($ta_filter !== null) {
  $tid = (int)$ta_filter;
  $where_ta = " AND k.kelas_ta = '$tid' ";
}
// COUNT / SELECT ... JOIN kelas k ... WHERE 1=1 $where_ta
```

Remove the bug where empty string still forced active TA while label said “Semua”.

Fix selected UI: when `$ta_filter === null`, select `all`.

- [ ] **Step 2: Manual check**

- Open `input_prestasi.php` without query → active TA selected, data filtered.
- Choose “Semua Tahun Ajaran” → `?ta_filter=all` → semua data.
- Same for `input_pelanggaran.php`.

- [ ] **Step 3: Commit**

```bash
git add admin/input_prestasi.php admin/input_pelanggaran.php
git commit -m "fix: make poin list TA filter support active default and all years"
```

---

### Task 6: BK list filters (kasus, jurnal, kunjungan, layanan)

**Files:**
- Modify: `admin/kasus_siswa.php`
- Modify: `admin/jurnal.php`
- Modify: `admin/kunjungan_rumah.php`
- Modify: `admin/layanan_bk.php`

- [ ] **Step 1: Kasus siswa — add TA filter**

Near existing filters, add GET form select:

```php
<?php include_once 'functions_academic_year.php'; ?>
<form method="get" class="form-inline" style="margin-bottom:10px;">
  <label>Tahun Ajaran:</label>
  <select name="ta_filter" class="form-control" onchange="this.form.submit()">
    <?php
      $ta_filter = resolveTaFilterFromRequest($koneksi, 'ta_filter');
      echo renderTaFilterOptions($koneksi, $ta_filter);
    ?>
  </select>
</form>
```

Change main query:

```php
$query = "SELECT k.*, s.siswa_nama, u.user_nama as guru_bk_nama 
         FROM kasus_siswa k 
         LEFT JOIN siswa s ON k.siswa_id = s.siswa_id 
         LEFT JOIN user u ON k.guru_bk_id = u.user_id 
         WHERE 1=1";
if ($ta_filter !== null) {
  $ta_row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT ta_nama FROM ta WHERE ta_id='".(int)$ta_filter."'"));
  $range = $ta_row ? getAcademicYearDateRange($ta_row['ta_nama']) : false;
  if ($range) {
    $query .= buildBkTaFilterSqlWithRangeEscaped(
      'k.tanggal_pelaporan',
      'k.siswa_id',
      $range['start'],
      $range['end'],
      (int)$ta_filter
    );
  }
}
$query .= " ORDER BY k.created_at DESC";
```

- [ ] **Step 2: Repeat for jurnal / kunjungan / layanan**

Use the correct date column per table:

| Page | Date expression | Siswa expression |
|------|-----------------|------------------|
| `jurnal.php` | `j.tanggal_konseling` (via join kasus if needed) | `kasus.siswa_id` or jurnal’s path |
| `kunjungan_rumah.php` | `kunjungan_rumah.tanggal_kunjungan` | `kunjungan_rumah.siswa_id` |
| `layanan_bk.php` | `layanan_bk.tanggal_pelaksanaan` | For layanan tanpa peserta: also allow `layanan_bk.kelas_id IN (SELECT kelas_id FROM kelas WHERE kelas_ta=...)`; for peserta use EXISTS on `layanan_bk_peserta` |

For `layanan_bk.php` when `$ta_filter !== null`:

```php
$tid = (int)$ta_filter;
$range = getAcademicYearDateRange($ta_nama);
$start = $range['start']; $end = $range['end'];
$where .= " AND (
  (tanggal_pelaksanaan >= '$start' AND tanggal_pelaksanaan <= '$end')
  OR kelas_id IN (SELECT kelas_id FROM kelas WHERE kelas_ta='$tid')
  OR layanan_id IN (
    SELECT lbp.layanan_id FROM layanan_bk_peserta lbp
    INNER JOIN kelas_siswa ks ON lbp.siswa_id = ks.ks_siswa
    INNER JOIN kelas k2 ON ks.ks_kelas = k2.kelas_id
    WHERE k2.kelas_ta='$tid'
  )
)";
```

Inspect each file’s existing query alias before editing; keep table aliases consistent.

- [ ] **Step 3: Manual check**

- Default BK pages show fewer rows (TA aktif).
- `ta_filter=all` shows full history.
- After naik kelas, old kasus still visible under old TA / Semua.

- [ ] **Step 4: Commit**

```bash
git add admin/kasus_siswa.php admin/jurnal.php admin/kunjungan_rumah.php admin/layanan_bk.php
git commit -m "feat: filter BK lists by academic year with all-years option"
```

---

### Task 7: End-to-end verification

- [ ] **Step 1: Run unit tests**

```bash
php tests/test_naik_kelas_helpers.php
```

Expected: All PASS.

- [ ] **Step 2: Smoke checklist (local http://localhost:8888)**

1. Admin login → Kelas → Naik Kelas.
2. Promote sample X/XI; graduate XII.
3. Confirm old poin still listed when filtering old TA.
4. Confirm BK filter active vs all.
5. Import reminder: open kelas X on new TA → Import modal still works (no code change required).

- [ ] **Step 3: Final commit if any fixups**

```bash
git add -A
git status
git commit -m "chore: naik kelas verification fixups"
```

(Only if there are fixup changes.)

---

## Spec coverage check

| Spec requirement | Task |
|------------------|------|
| Wizard under Kelas | 3 |
| X→XI, XI→XII mapping editable | 3–4 |
| XII → tamat | 4 |
| Tinggal kelas per siswa | 4 |
| INSERT kelas_siswa, keep old | 4 |
| Do not move poin/BK | 4 (no writes) |
| Poin filter default active + semua | 5 |
| BK filter date OR membership + semua | 2, 6 |
| Import siswa baru unchanged | documented in success UI (4) |
| Admin-only + transaction | 4 |

## Placeholder / consistency notes

- Mapping token format is always `id:{kelas_id}`, `new:{nama}`, or `lulus`.
- `resolveTaFilterFromRequest`: absent → active id; `all` → null.
- Helpers live in `admin/functions_naik_kelas.php` + `functions_academic_year.php` (mirrored to `admin/functions_academic_year.php`).
