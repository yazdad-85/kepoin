<?php
/**
 * Helper query laporan/raport agar perhitungan point konsisten.
 * Filter kelas hanya menentukan daftar siswa, bukan record prestasi/pelanggaran.
 */

if (!function_exists('normalize_laporan_date')) {
    function normalize_laporan_date($dateInput) {
        $dateInput = trim((string) $dateInput);
        if ($dateInput === '') {
            return '';
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateInput)) {
            return $dateInput;
        }

        if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $dateInput, $matches)) {
            return $matches[3] . '-' . $matches[2] . '-' . $matches[1];
        }

        $timestamp = strtotime(str_replace('/', '-', $dateInput));
        return $timestamp ? date('Y-m-d', $timestamp) : '';
    }
}

if (!function_exists('laporan_dedupe_siswa_sql')) {
    /**
     * Hindari siswa ganda (NIS sama) muncul 2x di satu kelas.
     * Prioritas: siswa yang punya data prestasi/pelanggaran terbanyak.
     */
    function laporan_dedupe_siswa_sql($kelas_id, $koneksi) {
        if ($kelas_id === '' || $kelas_id === null) {
            return '';
        }

        $kelas_id = mysqli_real_escape_string($koneksi, $kelas_id);
        return "AND s.siswa_id = (
            SELECT s2.siswa_id FROM siswa s2
            JOIN kelas_siswa ks2 ON ks2.ks_siswa = s2.siswa_id AND ks2.ks_kelas = '$kelas_id'
            WHERE s2.siswa_nis = s.siswa_nis
            ORDER BY (
                (SELECT COUNT(*) FROM input_pelanggaran ip WHERE ip.siswa = s2.siswa_id)
                + (SELECT COUNT(*) FROM input_prestasi ip WHERE ip.siswa = s2.siswa_id)
            ) DESC, s2.siswa_id ASC
            LIMIT 1
        )";
    }
}

if (!function_exists('laporan_siswa_match_sql')) {
    /**
     * Cocokkan prestasi/pelanggaran dari semua siswa_id dengan NIS yang sama.
     * Mengatasi kasus data tercatat di siswa_id lama tapi kelas terdaftar di siswa_id baru.
     */
    function laporan_siswa_match_sql($siswa_ref, $table_alias = 'ip') {
        return "$table_alias.siswa IN (
            SELECT s_link.siswa_id FROM siswa s_link
            WHERE s_link.siswa_nis = (
                SELECT s_nis.siswa_nis FROM siswa s_nis WHERE s_nis.siswa_id = $siswa_ref
            )
        )";
    }
}

if (!function_exists('laporan_siswa_match_sql_by_id')) {
    /** Untuk halaman detail/raport per siswa (id literal). */
    function laporan_siswa_match_sql_by_id($siswa_id, $table_alias = 'input_pelanggaran') {
        $siswa_id = (int) $siswa_id;
        return "$table_alias.siswa IN (
            SELECT s_link.siswa_id FROM siswa s_link
            WHERE s_link.siswa_nis = (
                SELECT s_nis.siswa_nis FROM siswa s_nis WHERE s_nis.siswa_id = $siswa_id
            )
        )";
    }
}

if (!function_exists('laporan_prestasi_subquery_sql')) {
    function laporan_prestasi_subquery_sql($siswa_ref, $date_from, $date_to, $ta_aktif_id, $use_date) {
        $siswa_match = laporan_siswa_match_sql($siswa_ref, 'ip');

        if ($use_date && $date_from !== '' && $date_to !== '') {
            return "COALESCE((
                SELECT SUM(p.prestasi_point)
                FROM input_prestasi ip
                JOIN prestasi p ON ip.prestasi = p.prestasi_id
                WHERE $siswa_match
                AND DATE(ip.waktu) BETWEEN '$date_from' AND '$date_to'
            ), 0)";
        }

        return "COALESCE((
            SELECT SUM(p.prestasi_point)
            FROM input_prestasi ip
            JOIN prestasi p ON ip.prestasi = p.prestasi_id
            JOIN kelas k ON ip.kelas = k.kelas_id
            WHERE $siswa_match
            AND k.kelas_ta = '$ta_aktif_id'
        ), 0)";
    }
}

if (!function_exists('laporan_pelanggaran_subquery_sql')) {
    function laporan_pelanggaran_subquery_sql($siswa_ref, $date_from, $date_to, $ta_aktif_id, $use_date) {
        $siswa_match = laporan_siswa_match_sql($siswa_ref, 'ip');

        if ($use_date && $date_from !== '' && $date_to !== '') {
            return "COALESCE((
                SELECT SUM(pl.pelanggaran_point)
                FROM input_pelanggaran ip
                JOIN pelanggaran pl ON ip.pelanggaran = pl.pelanggaran_id
                WHERE $siswa_match
                AND DATE(ip.waktu) BETWEEN '$date_from' AND '$date_to'
            ), 0)";
        }

        return "COALESCE((
            SELECT SUM(pl.pelanggaran_point)
            FROM input_pelanggaran ip
            JOIN pelanggaran pl ON ip.pelanggaran = pl.pelanggaran_id
            JOIN kelas k ON ip.kelas = k.kelas_id
            WHERE $siswa_match
            AND k.kelas_ta = '$ta_aktif_id'
        ), 0)";
    }
}

if (!function_exists('laporan_build_filter_query_string')) {
    function laporan_build_filter_query_string($tgl_dari, $tgl_sampai, $kelas_id = '') {
        $params = array(
            'tanggal_dari' => $tgl_dari,
            'tanggal_sampai' => $tgl_sampai,
        );
        if ($kelas_id !== '' && $kelas_id !== null) {
            $params['kelas_id'] = $kelas_id;
        }
        return http_build_query($params);
    }
}

?>
