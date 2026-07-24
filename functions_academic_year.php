<?php
/**
 * Fungsi untuk menentukan tahun ajaran aktif berdasarkan tanggal
 * Standar pendidikan Indonesia: Juli - Juni
 */

/**
 * Mendapatkan tahun ajaran aktif berdasarkan tanggal saat ini
 * @param mysqli $koneksi - Koneksi database
 * @return array|false - Data tahun ajaran aktif atau false jika tidak ditemukan
 */
function getActiveAcademicYear($koneksi) {
    $current_date = date('Y-m-d');
    $current_year = date('Y');
    $current_month = date('n'); // 1-12
    
    // Tentukan tahun ajaran berdasarkan bulan
    if ($current_month >= 7) {
        // Juli - Desember: tahun ajaran dimulai tahun ini
        $academic_year_start = $current_year;
        $academic_year_end = $current_year + 1;
    } else {
        // Januari - Juni: tahun ajaran dimulai tahun lalu
        $academic_year_start = $current_year - 1;
        $academic_year_end = $current_year;
    }
    
    $academic_year_name = $academic_year_start . '/' . $academic_year_end;
    
    // Cari tahun ajaran di database
    $query = "SELECT * FROM ta WHERE ta_nama = '$academic_year_name'";
    $result = mysqli_query($koneksi, $query);
    
    if (mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    // Jika tidak ditemukan, buat tahun ajaran baru
    return createAcademicYear($koneksi, $academic_year_name);
}

/**
 * Membuat tahun ajaran baru jika belum ada
 * @param mysqli $koneksi - Koneksi database
 * @param string $academic_year_name - Nama tahun ajaran (contoh: 2025/2026)
 * @return array|false - Data tahun ajaran yang dibuat atau false jika gagal
 */
function createAcademicYear($koneksi, $academic_year_name) {
    
    mysqli_query($koneksi, "UPDATE ta SET ta_status = 0");
    
    // Buat tahun ajaran baru
    $query = "INSERT INTO ta (ta_nama, ta_status) VALUES ('$academic_year_name', 1)";
    if (mysqli_query($koneksi, $query)) {
        $ta_id = mysqli_insert_id($koneksi);
        return array(
            'ta_id' => $ta_id,
            'ta_nama' => $academic_year_name,
            'ta_status' => 1
        );
    }
    
    return false;
}

/**
 * Memperbarui status tahun ajaran berdasarkan tanggal saat ini
 * @param mysqli $koneksi - Koneksi database
 * @return bool - True jika berhasil, false jika gagal
 */
function updateAcademicYearStatus($koneksi) {
    $current_date = date('Y-m-d');
    $current_year = date('Y');
    $current_month = date('n');
    
    // Tentukan tahun ajaran aktif
    if ($current_month >= 7) {
        $academic_year_start = $current_year;
        $academic_year_end = $current_year + 1;
    } else {
        $academic_year_start = $current_year - 1;
        $academic_year_end = $current_year;
    }
    
    $academic_year_name = $academic_year_start . '/' . $academic_year_end;
    
    // Nonaktifkan semua tahun ajaran
    mysqli_query($koneksi, "UPDATE ta SET ta_status = 0");
    
    // Aktifkan tahun ajaran yang sesuai
    $query = "UPDATE ta SET ta_status = 1 WHERE ta_nama = '$academic_year_name'";
    $result = mysqli_query($koneksi, $query);
    
    // Jika tahun ajaran tidak ada, buat yang baru
    if (mysqli_affected_rows($koneksi) == 0) {
        createAcademicYear($koneksi, $academic_year_name);
    }
    
    return $result;
}

/**
 * Mendapatkan daftar tahun ajaran dengan status yang benar
 * @param mysqli $koneksi - Koneksi database
 * @return array - Array tahun ajaran dengan status yang sudah diperbarui
 */
function getAcademicYearsWithCorrectStatus($koneksi) {
    // Update status terlebih dahulu
    updateAcademicYearStatus($koneksi);
    
    // Ambil semua tahun ajaran
    $query = "SELECT * FROM ta ORDER BY ta_id DESC";
    $result = mysqli_query($koneksi, $query);
    
    $academic_years = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $academic_years[] = $row;
    }
    
    return $academic_years;
}

/**
 * Mendapatkan ID tahun ajaran aktif
 * @param mysqli $koneksi - Koneksi database
 * @return int|false - ID tahun ajaran aktif atau false jika tidak ditemukan
 */
function getActiveAcademicYearId($koneksi) {
    $active_year = getActiveAcademicYear($koneksi);
    return $active_year ? $active_year['ta_id'] : false;
}

/**
 * Mendapatkan nama tahun ajaran aktif
 * @param mysqli $koneksi - Koneksi database
 * @return string|false - Nama tahun ajaran aktif atau false jika tidak ditemukan
 */
function getActiveAcademicYearName($koneksi) {
    $active_year = getActiveAcademicYear($koneksi);
    return $active_year ? $active_year['ta_nama'] : false;
}

/**
 * Mendapatkan query untuk siswa aktif berdasarkan tahun ajaran
 * @param mysqli $koneksi - Koneksi database
 * @param int $ta_id - ID tahun ajaran (opsional, default: tahun ajaran aktif)
 * @return string - Query SQL untuk mendapatkan siswa aktif
 */
function getActiveStudentsQuery($koneksi, $ta_id = null) {
    if ($ta_id === null) {
        // Gunakan tahun ajaran aktif
        $ta_id = getActiveAcademicYearId($koneksi);
        if (!$ta_id) return "SELECT * FROM siswa WHERE 1=0"; // Return empty query if no active year
        
        return "SELECT DISTINCT s.*, j.jurusan_nama, k.kelas_nama 
                FROM siswa s 
                JOIN jurusan j ON s.siswa_jurusan = j.jurusan_id 
                JOIN kelas_siswa ks ON s.siswa_id = ks.ks_siswa 
                JOIN kelas k ON ks.ks_kelas = k.kelas_id 
                JOIN ta t ON k.kelas_ta = t.ta_id 
                WHERE t.ta_id = '$ta_id' AND s.siswa_status = 'aktif' 
                ORDER BY s.siswa_nama";
    } else {
        // Gunakan tahun ajaran yang ditentukan
        return "SELECT DISTINCT s.*, j.jurusan_nama, k.kelas_nama 
                FROM siswa s 
                JOIN jurusan j ON s.siswa_jurusan = j.jurusan_id 
                JOIN kelas_siswa ks ON s.siswa_id = ks.ks_siswa 
                JOIN kelas k ON ks.ks_kelas = k.kelas_id 
                WHERE k.kelas_ta = '$ta_id' AND s.siswa_status = 'aktif' 
                ORDER BY s.siswa_nama";
    }
}

/**
 * Mendapatkan query untuk menghitung siswa aktif berdasarkan tahun ajaran
 * @param mysqli $koneksi - Koneksi database
 * @param int $ta_id - ID tahun ajaran (opsional, default: tahun ajaran aktif)
 * @return string - Query SQL untuk menghitung siswa aktif
 */
function getActiveStudentsCountQuery($koneksi, $ta_id = null) {
    if ($ta_id === null) {
        // Gunakan tahun ajaran aktif
        $ta_id = getActiveAcademicYearId($koneksi);
        if (!$ta_id) return "SELECT 0 as total";
        
        return "SELECT COUNT(DISTINCT s.siswa_id) as total 
                FROM siswa s 
                JOIN kelas_siswa ks ON s.siswa_id = ks.ks_siswa 
                JOIN kelas k ON ks.ks_kelas = k.kelas_id 
                JOIN ta t ON k.kelas_ta = t.ta_id 
                WHERE t.ta_id = '$ta_id' AND s.siswa_status = 'aktif'";
    } else {
        // Gunakan tahun ajaran yang ditentukan
        return "SELECT COUNT(DISTINCT s.siswa_id) as total 
                FROM siswa s 
                JOIN kelas_siswa ks ON s.siswa_id = ks.ks_siswa 
                JOIN kelas k ON ks.ks_kelas = k.kelas_id 
                WHERE k.kelas_ta = '$ta_id' AND s.siswa_status = 'aktif'";
    }
}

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
?>
