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
