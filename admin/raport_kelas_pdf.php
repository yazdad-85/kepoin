<?php
include '../koneksi.php';
include '../library/fpdf185/fpdf.php';
include 'functions_laporan.php';

// FPDF core fonts (Arial dll) hanya mendukung Latin-1 (ISO-8859-1).
// Data MySQL dikirim UTF-8, sehingga karakter seperti ’, é, ©, dsb akan
// muncul sebagai "â€™" jika tidak dikonversi. Helper ini mengubah string
// UTF-8 menjadi ISO-8859-1 dengan transliterasi untuk karakter yang tidak ada.
function pdftext($text) {
    if ($text === null) {
        return '';
    }
    $text = (string) $text;
    if ($text === '') {
        return '';
    }
    if (function_exists('iconv')) {
        $converted = @iconv('UTF-8', 'ISO-8859-1//TRANSLIT//IGNORE', $text);
        if ($converted !== false) {
            return $converted;
        }
    }
    if (function_exists('mb_convert_encoding')) {
        return mb_convert_encoding($text, 'ISO-8859-1', 'UTF-8');
    }
    return utf8_decode($text);
}

// Helper format tanggal Indonesia dengan fallback jika Intl tidak tersedia
function format_tanggal_id($dateInput) {
    $timestamp = is_numeric($dateInput) ? (int) $dateInput : strtotime($dateInput);
    if (class_exists('IntlDateFormatter')) {
        $fmt = new IntlDateFormatter(
            'id_ID',
            IntlDateFormatter::LONG,
            IntlDateFormatter::NONE,
            'Asia/Jakarta',
            IntlDateFormatter::GREGORIAN,
            'd MMMM yyyy'
        );
        $formatted = $fmt ? $fmt->format($timestamp) : false;
        if ($formatted !== false) {
            return $formatted;
        }
    }
    return strftime('%d %B %Y', $timestamp);
}

// Ambil ID kelas dari URL
$kelas_id = mysqli_real_escape_string($koneksi, $_GET['kelas_id']);

$use_date_filter = !empty($_GET['tanggal_dari']) && !empty($_GET['tanggal_sampai']);
$tgl_dari = $use_date_filter ? normalize_laporan_date($_GET['tanggal_dari']) : '';
$tgl_sampai = $use_date_filter ? normalize_laporan_date($_GET['tanggal_sampai']) : '';
$tgl_dari_sql = $tgl_dari !== '' ? mysqli_real_escape_string($koneksi, $tgl_dari) : '';
$tgl_sampai_sql = $tgl_sampai !== '' ? mysqli_real_escape_string($koneksi, $tgl_sampai) : '';

// Load konfigurasi raport dari database
$config_query = mysqli_query($koneksi, "SELECT * FROM pengaturan_raport ORDER BY id DESC LIMIT 1");
$config = mysqli_fetch_assoc($config_query);

if (!$config) {
    // Default config jika belum ada data di database
    $config = array(
        'nama_madrasah' => 'Madrasah Aliyah YASMU',
        'jenis_institusi' => 'Madrasah',
        'alamat_madrasah' => 'Jl. Kyai Sahlan I No. 24 Manyarejo',
        'kota' => 'Gresik',
        'nama_kepala' => 'Nur Ismawati, S.Pd.',
        'nip_kepala' => '-',
        'nama_waka' => 'Nurul Faridah, S.Pd',
        'nip_waka' => '-',
        'nama_guru_bk' => 'Guru BK',
        'judul_raport' => 'LAPORAN PRESTASI DAN PELANGGARAN SISWA',
        'sub_judul' => 'Sistem E-Point Siswa',
        'logo_url' => 'gambar/sistem/logo.png'
    );
}

// Ambil tahun ajaran aktif
$ta_aktif_query = mysqli_query($koneksi, "SELECT * FROM ta WHERE ta_status = 1 LIMIT 1");
$ta_aktif = mysqli_fetch_assoc($ta_aktif_query);

if (!$ta_aktif) {
    die('Tahun ajaran aktif tidak ditemukan');
}

$ta_aktif_id = $ta_aktif['ta_id'];
$ta_aktif_nama = $ta_aktif['ta_nama'];

// Ambil data kelas dengan filter tahun ajaran aktif
$kelas_query = mysqli_query($koneksi, "SELECT k.*, j.jurusan_nama, ta.ta_nama 
    FROM kelas k 
    JOIN jurusan j ON k.kelas_jurusan = j.jurusan_id 
    JOIN ta ON k.kelas_ta = ta.ta_id 
    WHERE k.kelas_id = '$kelas_id' AND ta.ta_status = 1");
$kelas = mysqli_fetch_assoc($kelas_query);

if (!$kelas) {
    die('Data kelas tidak ditemukan atau kelas tidak terdaftar di tahun ajaran aktif');
}

// Pastikan tahun ajaran yang ditampilkan adalah tahun ajaran aktif
$kelas['ta_nama'] = $ta_aktif_nama;

// Ambil data siswa di kelas (deduplikasi NIS ganda)
$dedupe_sql = laporan_dedupe_siswa_sql($kelas_id, $koneksi);
$siswa_query = mysqli_query($koneksi, "SELECT s.*, ks.ks_id 
    FROM siswa s 
    JOIN kelas_siswa ks ON s.siswa_id = ks.ks_siswa 
    WHERE ks.ks_kelas = '$kelas_id' 
    $dedupe_sql
    ORDER BY s.siswa_nama");

$siswa_data = array();
$max_nis_length = 0;
while($s = mysqli_fetch_assoc($siswa_query)) {
    $siswa_data[] = $s;
    // Hitung panjang NIS terpanjang
    $nis_length = strlen($s['siswa_nis']);
    if($nis_length > $max_nis_length) {
        $max_nis_length = $nis_length;
    }
}

// Hitung lebar kolom dinamis
$page_width = 190; // Lebar area isi dalam mm (F4 215 mm - margin 2 x 12.5 mm)
$col_no = 10; // Kolom No
$col_prestasi = 20; // Kolom Prestasi
$col_pelanggaran = 20; // Kolom Pelanggaran
$col_point = 20; // Kolom Point Bersih
$col_status = 25; // Kolom Status

// Hitung lebar NIS berdasarkan karakter (1 karakter ≈ 1.5mm untuk font Arial 9pt)
$col_nis = max(35, $max_nis_length * 1.5 + 8); // Minimal 35mm, tambah 8mm untuk padding

// Hitung lebar nama yang tersisa
$fixed_width = $col_no + $col_prestasi + $col_pelanggaran + $col_point + $col_status;
$available_width = $page_width - $fixed_width - $col_nis;
$col_nama = max(40, $available_width); // Minimal 40mm untuk nama

// Jika masih tidak cukup, kurangi lebar NIS
if($col_nama < 40) {
    $col_nis = $page_width - $fixed_width - 40;
    $col_nama = 40;
}

if (empty($siswa_data)) {
    die('Tidak ada siswa di kelas ini');
}

// Debug: tampilkan lebar kolom (hapus setelah testing)
// echo "Debug - Max NIS Length: $max_nis_length<br>";
// echo "Debug - Col NIS: $col_nis mm<br>";
// echo "Debug - Col Nama: $col_nama mm<br>";
// echo "Debug - Total Width: " . ($col_no + $col_nama + $col_nis + $col_prestasi + $col_pelanggaran + $col_point + $col_status) . " mm<br>";

// Buat PDF
// Kertas F4 (215 x 330 mm) agar raport muat dalam 1 halaman
$pdf = new FPDF('P', 'mm', array(215, 330));
// Margin kiri/kanan 12.5 mm: lebar isi tetap 190 mm seperti layout A4, posisi tetap di tengah
$pdf->SetMargins(12.5, 10, 12.5);
$pdf->AddPage();

// Header dengan Logo
$pdf->SetFont('Arial', 'B', 16);

// Cek apakah logo ada dan benar-benar gambar yang valid (FPDF strict terhadap format)
$logo_path = '../' . $config['logo_url'];
$logo_info = (file_exists($logo_path) && is_readable($logo_path)) ? @getimagesize($logo_path) : false;
$logo_types = [IMAGETYPE_PNG => 'PNG', IMAGETYPE_JPEG => 'JPG', IMAGETYPE_GIF => 'GIF'];
if ($logo_info && isset($logo_types[$logo_info[2]])) {
    // Tambahkan logo lebih ke atas (margin top lebih kecil)
    // Format diambil dari isi file, bukan ekstensi (mis. JPG yang dinamai .png)
    $pdf->Image($logo_path, ($pdf->GetPageWidth() - 30) / 2, 5, 30, 20, $logo_types[$logo_info[2]]); // x, y, width, height, type
    $pdf->Ln(15); // Spasi setelah logo (dipadatkan)
} else {
    // Jika logo tidak ada / tidak valid, tambahkan spasi saja
    $pdf->Ln(4);
}

$pdf->Cell(0, 8, pdftext($config['nama_madrasah']), 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, pdftext($config['alamat_madrasah']), 0, 1, 'C');
$pdf->Cell(0, 5, pdftext('Telp: (031) 3930037 | Email: mayasmu@gmail.com'), 0, 1, 'C');
// Perkecil spasi setelah telp/email agar header lebih rapat
$pdf->Ln(2);

// Judul Raport
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 8, pdftext($config['judul_raport']), 0, 1, 'C');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 5, pdftext($config['sub_judul']), 0, 1, 'C');
$pdf->Ln(3);

// Informasi Kelas
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'INFORMASI KELAS', 0, 1, 'L');
$pdf->SetFont('Arial', '', 11);

$pdf->Cell(40, 6, 'Kelas', 0, 0, 'L');
$pdf->Cell(5, 6, ':', 0, 0, 'C');
$pdf->Cell(0, 6, pdftext($kelas['kelas_nama']), 0, 1, 'L');

$pdf->Cell(40, 6, 'Jurusan', 0, 0, 'L');
$pdf->Cell(5, 6, ':', 0, 0, 'C');
$pdf->Cell(0, 6, pdftext($kelas['jurusan_nama']), 0, 1, 'L');

$pdf->Cell(40, 6, 'Tahun Ajaran', 0, 0, 'L');
$pdf->Cell(5, 6, ':', 0, 0, 'C');
$pdf->Cell(0, 6, pdftext($kelas['ta_nama']), 0, 1, 'L');

$pdf->Cell(40, 6, 'Jumlah Siswa', 0, 0, 'L');
$pdf->Cell(5, 6, ':', 0, 0, 'C');
$pdf->Cell(0, 6, count($siswa_data) . ' orang', 0, 1, 'L');

if ($use_date_filter && $tgl_dari && $tgl_sampai) {
    $pdf->Cell(40, 6, 'Periode Laporan', 0, 0, 'L');
    $pdf->Cell(5, 6, ':', 0, 0, 'C');
    $pdf->Cell(0, 6, pdftext(date('d-m-Y', strtotime($tgl_dari)) . ' s/d ' . date('d-m-Y', strtotime($tgl_sampai))), 0, 1, 'L');
}

$pdf->Ln(3);

// Tabel Data Siswa
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'DATA SISWA', 0, 1, 'L');
$pdf->SetFont('Arial', '', 9);

// Header tabel dengan lebar dinamis
$pdf->Cell($col_no, 8, 'No', 1, 0, 'C');
$pdf->Cell($col_nama, 8, 'Nama Siswa', 1, 0, 'C');
$pdf->Cell($col_nis, 8, 'NIS', 1, 0, 'C');
$pdf->Cell($col_prestasi, 8, 'Prestasi', 1, 0, 'C');
$pdf->Cell($col_pelanggaran, 8, 'Pelanggaran', 1, 0, 'C');
$pdf->Cell($col_point, 8, 'Point Bersih', 1, 0, 'C');
$pdf->Cell($col_status, 8, 'Status', 1, 1, 'C');

$no = 1;
$total_prestasi_kelas = 0;
$total_pelanggaran_kelas = 0;

foreach($siswa_data as $siswa) {
    $siswa_id = $siswa['siswa_id'];
    $prestasi_sub = laporan_prestasi_subquery_sql("'$siswa_id'", $tgl_dari_sql, $tgl_sampai_sql, $ta_aktif_id, $use_date_filter && $tgl_dari && $tgl_sampai);
    $pelanggaran_sub = laporan_pelanggaran_subquery_sql("'$siswa_id'", $tgl_dari_sql, $tgl_sampai_sql, $ta_aktif_id, $use_date_filter && $tgl_dari && $tgl_sampai);

    $prestasi_result = mysqli_query($koneksi, "SELECT $prestasi_sub AS total");
    $prestasi_row = mysqli_fetch_assoc($prestasi_result);
    $total_prestasi = (int) ($prestasi_row['total'] ?: 0);

    $pelanggaran_result = mysqli_query($koneksi, "SELECT $pelanggaran_sub AS total");
    $pelanggaran_row = mysqli_fetch_assoc($pelanggaran_result);
    $total_pelanggaran = (int) ($pelanggaran_row['total'] ?: 0);
    
    $point_bersih = $total_prestasi - $total_pelanggaran;
    $status = $point_bersih >= 0 ? 'Baik' : 'Perhatian';
    
    $total_prestasi_kelas += $total_prestasi;
    $total_pelanggaran_kelas += $total_pelanggaran;
    
    $pdf->Cell($col_no, 6, $no++, 1, 0, 'C');
    
    // Potong nama jika terlalu panjang (gunakan mb_* agar tidak memotong di tengah karakter UTF-8)
    $nama_display = (string) $siswa['siswa_nama'];
    $max_nama_chars = (int) floor($col_nama / 2); // Estimasi karakter per mm
    if(mb_strlen($nama_display, 'UTF-8') > $max_nama_chars) {
        $nama_display = mb_substr($nama_display, 0, $max_nama_chars - 3, 'UTF-8') . '...';
    }
    $pdf->Cell($col_nama, 6, pdftext($nama_display), 1, 0, 'L');
    
    $pdf->Cell($col_nis, 6, pdftext($siswa['siswa_nis']), 1, 0, 'C');
    $pdf->Cell($col_prestasi, 6, $total_prestasi, 1, 0, 'C');
    $pdf->Cell($col_pelanggaran, 6, $total_pelanggaran, 1, 0, 'C');
    $pdf->Cell($col_point, 6, $point_bersih, 1, 0, 'C');
    $pdf->Cell($col_status, 6, $status, 1, 1, 'C');
}

// Total kelas
$pdf->SetFont('Arial', 'B', 9);
$total_width = $col_no + $col_nama + $col_nis;
$pdf->Cell($total_width, 6, 'TOTAL KELAS', 1, 0, 'R');
$pdf->Cell($col_prestasi, 6, $total_prestasi_kelas, 1, 0, 'C');
$pdf->Cell($col_pelanggaran, 6, $total_pelanggaran_kelas, 1, 0, 'C');
$pdf->Cell($col_point, 6, ($total_prestasi_kelas - $total_pelanggaran_kelas), 1, 0, 'C');
$pdf->Cell($col_status, 6, '', 1, 1, 'C');

$pdf->Ln(5);

// Statistik Kelas
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'STATISTIK KELAS', 0, 1, 'L');
$pdf->SetFont('Arial', '', 11);

$pdf->Cell(40, 7, 'Total Point Prestasi', 0, 0, 'L');
$pdf->Cell(7, 7, ':', 0, 0, 'C');
$pdf->Cell(0, 7, $total_prestasi_kelas, 0, 1, 'L');

$pdf->Cell(40, 7, 'Total Point Pelanggaran', 0, 0, 'L');
$pdf->Cell(7, 7, ':', 0, 0, 'C');
$pdf->Cell(0, 7, $total_pelanggaran_kelas, 0, 1, 'L');

$pdf->Cell(40, 7, 'Point Bersih Kelas', 0, 0, 'L');
$pdf->Cell(7, 7, ':', 0, 0, 'C');
$pdf->Cell(0, 7, ($total_prestasi_kelas - $total_pelanggaran_kelas), 0, 1, 'L');

$pdf->Cell(40, 7, 'Rata-rata Point/Siswa', 0, 0, 'L');
$pdf->Cell(7, 7, ':', 0, 0, 'C');
$pdf->Cell(0, 7, round(($total_prestasi_kelas - $total_pelanggaran_kelas) / count($siswa_data), 2), 0, 1, 'L');

$pdf->Ln(5);

// Tanda Tangan
$pdf->SetFont('Arial', '', 11);
// Posisi tanggal di sebelah kanan
$pdf->Cell(0, 6, pdftext($config['kota'] . ', ' . format_tanggal_id(time())), 0, 1, 'R');
$pdf->Ln(5);

// Tanda Tangan Guru BK dan Waka (Baris Pertama)
$pdf->Cell(95, 6, 'Guru BK', 0, 0, 'C');
$pdf->Cell(95, 6, 'Waka Kesiswaan', 0, 1, 'C');
$pdf->Ln(12);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(95, 6, pdftext($config['nama_guru_bk']), 0, 0, 'C');
$pdf->Cell(95, 6, pdftext($config['nama_waka']), 0, 1, 'C');

$pdf->SetFont('Arial', '', 10);
$pdf->Cell(95, 6, '', 0, 0, 'C'); // Empty cell untuk guru BK (tidak ada NIP)
$pdf->Ln(3);

// Tanda Tangan Kepala (Baris Kedua - Tengah) - Label dinamis berdasarkan jenis institusi
$kepala_label = ($config['jenis_institusi'] == 'Sekolah') ? 'Kepala Sekolah' : 'Kepala Madrasah';
$pdf->Cell(0, 6, $kepala_label, 0, 1, 'C');
$pdf->Ln(12);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 6, pdftext($config['nama_kepala']), 0, 1, 'C');

$pdf->SetFont('Arial', '', 10);

// Output PDF
$pdf->Output('Raport_Kelas_' . $kelas['kelas_nama'] . '_' . date('Y-m-d') . '.pdf', 'D');
?>
