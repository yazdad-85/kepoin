<?php
include '../koneksi.php';
include '../library/fpdf185/fpdf.php';
include 'functions_laporan.php';

// Helper format tanggal Indonesia dengan fallback jika Intl tidak tersedia
function format_tanggal_id($dateInput) {
    $timestamp = is_numeric($dateInput) ? (int) $dateInput : strtotime($dateInput);
    // Gunakan IntlDateFormatter agar nama bulan selalu Bahasa Indonesia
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
    // Fallback ke strftime jika Intl tidak ada
    return strftime('%d %B %Y', $timestamp);
}

// Ambil ID siswa dari URL
$siswa_id = $_GET['id'];

$use_date_filter = !empty($_GET['tanggal_dari']) && !empty($_GET['tanggal_sampai']);
$tgl_dari = $use_date_filter ? normalize_laporan_date($_GET['tanggal_dari']) : '';
$tgl_sampai = $use_date_filter ? normalize_laporan_date($_GET['tanggal_sampai']) : '';
$kelas_filter_id = isset($_GET['kelas_id']) && $_GET['kelas_id'] !== '' ? mysqli_real_escape_string($koneksi, $_GET['kelas_id']) : '';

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

// Ambil data siswa dengan filter tahun ajaran aktif
$siswa_query = mysqli_query($koneksi, "SELECT s.*, k.kelas_nama, j.jurusan_nama, ta.ta_nama 
    FROM siswa s 
    LEFT JOIN kelas_siswa ks ON s.siswa_id = ks.ks_siswa 
    LEFT JOIN kelas k ON ks.ks_kelas = k.kelas_id 
    LEFT JOIN jurusan j ON k.kelas_jurusan = j.jurusan_id 
    LEFT JOIN ta ON k.kelas_ta = ta.ta_id 
    WHERE s.siswa_id = '$siswa_id' AND ta.ta_status = 1");
$siswa = mysqli_fetch_assoc($siswa_query);

if (!$siswa) {
    die('Data siswa tidak ditemukan atau siswa tidak terdaftar di tahun ajaran aktif');
}

// Pastikan tahun ajaran yang ditampilkan adalah tahun ajaran aktif
$siswa['ta_nama'] = $ta_aktif_nama;

// Ambil data prestasi dan pelanggaran sesuai filter laporan atau tahun ajaran aktif
$siswa_nis_subquery = "(SELECT s_link.siswa_id FROM siswa s_link WHERE s_link.siswa_nis = (SELECT s_nis.siswa_nis FROM siswa s_nis WHERE s_nis.siswa_id = '$siswa_id'))";

if ($use_date_filter && $tgl_dari && $tgl_sampai) {
    $tgl_dari_sql = mysqli_real_escape_string($koneksi, $tgl_dari);
    $tgl_sampai_sql = mysqli_real_escape_string($koneksi, $tgl_sampai);

    $prestasi_query = mysqli_query($koneksi, "SELECT p.prestasi_nama, p.prestasi_point, ip.waktu 
        FROM input_prestasi ip 
        JOIN prestasi p ON ip.prestasi = p.prestasi_id 
        WHERE ip.siswa IN $siswa_nis_subquery
        AND DATE(ip.waktu) BETWEEN '$tgl_dari_sql' AND '$tgl_sampai_sql'
        ORDER BY ip.waktu DESC");

    $pelanggaran_query = mysqli_query($koneksi, "SELECT pl.pelanggaran_nama, pl.pelanggaran_point, ip.waktu 
        FROM input_pelanggaran ip 
        JOIN pelanggaran pl ON ip.pelanggaran = pl.pelanggaran_id 
        WHERE ip.siswa IN $siswa_nis_subquery
        AND DATE(ip.waktu) BETWEEN '$tgl_dari_sql' AND '$tgl_sampai_sql'
        ORDER BY ip.waktu DESC");
} else {
    $prestasi_query = mysqli_query($koneksi, "SELECT p.prestasi_nama, p.prestasi_point, ip.waktu 
        FROM input_prestasi ip 
        JOIN prestasi p ON ip.prestasi = p.prestasi_id 
        JOIN kelas k ON ip.kelas = k.kelas_id 
        WHERE ip.siswa IN $siswa_nis_subquery
        AND k.kelas_ta = '$ta_aktif_id'
        ORDER BY ip.waktu DESC");

    $pelanggaran_query = mysqli_query($koneksi, "SELECT pl.pelanggaran_nama, pl.pelanggaran_point, ip.waktu 
        FROM input_pelanggaran ip 
        JOIN pelanggaran pl ON ip.pelanggaran = pl.pelanggaran_id 
        JOIN kelas k ON ip.kelas = k.kelas_id 
        WHERE ip.siswa IN $siswa_nis_subquery
        AND k.kelas_ta = '$ta_aktif_id'
        ORDER BY ip.waktu DESC");
}

// Hitung total point
$total_prestasi = 0;
$total_pelanggaran = 0;

$prestasi_data = array();
while($p = mysqli_fetch_assoc($prestasi_query)) {
    $prestasi_data[] = $p;
    $total_prestasi += $p['prestasi_point'];
}

$pelanggaran_data = array();
while($pl = mysqli_fetch_assoc($pelanggaran_query)) {
    $pelanggaran_data[] = $pl;
    $total_pelanggaran += $pl['pelanggaran_point'];
}

// Padatkan layout bila baris data banyak agar lebih sering muat 1 halaman F4
$total_rows = count($prestasi_data) + count($pelanggaran_data);
if ($total_rows > 25) {
    $row_h = 4.0;
    $section_gap = 2;
    $sig_gap = 6;
    $footer_gap = 3;
} elseif ($total_rows > 15) {
    $row_h = 4.5;
    $section_gap = 2;
    $sig_gap = 8;
    $footer_gap = 3;
} else {
    $row_h = 6;
    $section_gap = 3;
    $sig_gap = 12;
    $footer_gap = 5;
}

// Buat PDF
// Kertas F4 (215 x 330 mm) agar raport muat dalam 1 halaman
$pdf = new FPDF('P', 'mm', array(215, 330));
// Margin kiri/kanan 12.5 mm: lebar isi tetap 190 mm seperti layout A4, posisi tetap di tengah
$pdf->SetMargins(12.5, 10, 12.5);
$pdf->SetAutoPageBreak(true, 12);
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
    // Jika logo tidak ada, tambahkan spasi
$pdf->Ln(4);
}

$pdf->Cell(0, 8, $config['nama_madrasah'], 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, $config['alamat_madrasah'], 0, 1, 'C');
$pdf->Cell(0, 5, 'Telp: (024) 123456 | Email: info@mayasmu.sch.id', 0, 1, 'C');
// Perkecil spasi setelah telp/email agar header lebih rapat
$pdf->Ln(2);

// Judul Raport
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 8, $config['judul_raport'], 0, 1, 'C');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 5, $config['sub_judul'], 0, 1, 'C');
$pdf->Ln(3);

// Identitas Siswa
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'IDENTITAS SISWA', 0, 1, 'L');
$pdf->SetFont('Arial', '', 11);

$pdf->Cell(40, 6, 'Nama Siswa', 0, 0, 'L');
$pdf->Cell(5, 6, ':', 0, 0, 'C');
$pdf->Cell(0, 6, $siswa['siswa_nama'], 0, 1, 'L');

$pdf->Cell(40, 6, 'NIS', 0, 0, 'L');
$pdf->Cell(5, 6, ':', 0, 0, 'C');
$pdf->Cell(0, 6, $siswa['siswa_nis'], 0, 1, 'L');

$pdf->Cell(40, 6, 'Kelas', 0, 0, 'L');
$pdf->Cell(5, 6, ':', 0, 0, 'C');
$pdf->Cell(0, 6, $siswa['kelas_nama'] ?: 'Belum ada kelas', 0, 1, 'L');

$pdf->Cell(40, 6, 'Jurusan', 0, 0, 'L');
$pdf->Cell(5, 6, ':', 0, 0, 'C');
$pdf->Cell(0, 6, $siswa['jurusan_nama'] ?: 'Belum ada jurusan', 0, 1, 'L');

$pdf->Cell(40, 6, 'Tahun Ajaran', 0, 0, 'L');
$pdf->Cell(5, 6, ':', 0, 0, 'C');
$pdf->Cell(0, 6, $siswa['ta_nama'] ?: 'Belum ada tahun ajaran', 0, 1, 'L');

if ($use_date_filter && $tgl_dari && $tgl_sampai) {
    $pdf->Cell(40, 6, 'Periode Laporan', 0, 0, 'L');
    $pdf->Cell(5, 6, ':', 0, 0, 'C');
    $pdf->Cell(0, 6, date('d-m-Y', strtotime($tgl_dari)) . ' s/d ' . date('d-m-Y', strtotime($tgl_sampai)), 0, 1, 'L');
}

$pdf->Ln($section_gap);

// Data Prestasi
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'DATA PRESTASI', 0, 1, 'L');
$pdf->SetFont('Arial', '', 10);

if (!empty($prestasi_data)) {
    $pdf->Cell(10, $row_h, 'No', 1, 0, 'C');
    $pdf->Cell(80, $row_h, 'Nama Prestasi', 1, 0, 'C');
    $pdf->Cell(20, $row_h, 'Point', 1, 0, 'C');
    $pdf->Cell(30, $row_h, 'Tanggal', 1, 0, 'C');
    $pdf->Cell(30, $row_h, 'Waktu', 1, 1, 'C');
    
    $no = 1;
    foreach($prestasi_data as $p) {
        $pdf->Cell(10, $row_h, $no++, 1, 0, 'C');
        $pdf->Cell(80, $row_h, substr($p['prestasi_nama'], 0, 35), 1, 0, 'L');
        $pdf->Cell(20, $row_h, $p['prestasi_point'], 1, 0, 'C');
        $pdf->Cell(30, $row_h, date('d-m-Y', strtotime($p['waktu'])), 1, 0, 'C');
        $pdf->Cell(30, $row_h, date('H:i', strtotime($p['waktu'])), 1, 1, 'C');
    }
    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(90, $row_h, 'TOTAL PRESTASI', 1, 0, 'R');
    $pdf->Cell(20, $row_h, $total_prestasi, 1, 0, 'C');
    $pdf->Cell(60, $row_h, '', 1, 1, 'C');
} else {
    $pdf->Cell(0, $row_h, 'Tidak ada data prestasi', 1, 1, 'C');
}

$pdf->Ln($section_gap);

// Data Pelanggaran
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'DATA PELANGGARAN', 0, 1, 'L');
$pdf->SetFont('Arial', '', 10);

if (!empty($pelanggaran_data)) {
    $pdf->Cell(10, $row_h, 'No', 1, 0, 'C');
    $pdf->Cell(80, $row_h, 'Nama Pelanggaran', 1, 0, 'C');
    $pdf->Cell(20, $row_h, 'Point', 1, 0, 'C');
    $pdf->Cell(30, $row_h, 'Tanggal', 1, 0, 'C');
    $pdf->Cell(30, $row_h, 'Waktu', 1, 1, 'C');
    
    $no = 1;
    foreach($pelanggaran_data as $pl) {
        $pdf->Cell(10, $row_h, $no++, 1, 0, 'C');
        $pdf->Cell(80, $row_h, substr($pl['pelanggaran_nama'], 0, 35), 1, 0, 'L');
        $pdf->Cell(20, $row_h, $pl['pelanggaran_point'], 1, 0, 'C');
        $pdf->Cell(30, $row_h, date('d-m-Y', strtotime($pl['waktu'])), 1, 0, 'C');
        $pdf->Cell(30, $row_h, date('H:i', strtotime($pl['waktu'])), 1, 1, 'C');
    }
    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(90, $row_h, 'TOTAL PELANGGARAN', 1, 0, 'R');
    $pdf->Cell(20, $row_h, $total_pelanggaran, 1, 0, 'C');
    $pdf->Cell(60, $row_h, '', 1, 1, 'C');
} else {
    $pdf->Cell(0, $row_h, 'Tidak ada data pelanggaran', 1, 1, 'C');
}

// Cadangkan ruang footer agar RINGKASAN + TTD tidak terpotong di tengah halaman
$footer_h = $footer_gap + 8 + (3 * 6) + $footer_gap + 6 + $footer_gap + 6 + $sig_gap + 6 + 6 + 3 + 6 + $sig_gap + 6;
$bottom = $pdf->GetPageHeight() - 12;
if ($pdf->GetY() + $footer_h > $bottom) {
    $pdf->AddPage();
}
$pdf->SetAutoPageBreak(false);

$pdf->Ln($footer_gap);

// Ringkasan
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'RINGKASAN', 0, 1, 'L');
$pdf->SetFont('Arial', '', 11);

$pdf->Cell(40, 6, 'Total Point Prestasi', 0, 0, 'L');
$pdf->Cell(5, 6, ':', 0, 0, 'C');
$pdf->Cell(0, 6, $total_prestasi, 0, 1, 'L');

$pdf->Cell(40, 6, 'Total Point Pelanggaran', 0, 0, 'L');
$pdf->Cell(5, 6, ':', 0, 0, 'C');
$pdf->Cell(0, 6, $total_pelanggaran, 0, 1, 'L');

$pdf->Cell(40, 6, 'Point Bersih', 0, 0, 'L');
$pdf->Cell(5, 6, ':', 0, 0, 'C');
$pdf->Cell(0, 6, ($total_prestasi - $total_pelanggaran), 0, 1, 'L');

$pdf->Ln($footer_gap);

// Tanda Tangan
$pdf->SetFont('Arial', '', 11);
// Posisi tanggal di sebelah kanan
$pdf->Cell(0, 6, $config['kota'] . ', ' . format_tanggal_id(time()), 0, 1, 'R');
$pdf->Ln($footer_gap);

// Tanda Tangan Guru BK dan Waka (Baris Pertama)
$pdf->Cell(95, 6, 'Guru BK', 0, 0, 'C');
$pdf->Cell(95, 6, 'Waka Kesiswaan', 0, 1, 'C');
$pdf->Ln($sig_gap);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(95, 6, $config['nama_guru_bk'], 0, 0, 'C');
$pdf->Cell(95, 6, $config['nama_waka'], 0, 1, 'C');

$pdf->SetFont('Arial', '', 10);
$pdf->Cell(95, 6, '', 0, 0, 'C'); // Empty cell untuk guru BK (tidak ada NIP)

$pdf->Ln(3);

// Tanda Tangan Kepala (Baris Kedua - Tengah) - Label dinamis berdasarkan jenis institusi
$kepala_label = ($config['jenis_institusi'] == 'Sekolah') ? 'Kepala Sekolah' : 'Kepala Madrasah';
$pdf->Cell(0, 6, $kepala_label, 0, 1, 'C');
$pdf->Ln($sig_gap);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 6, $config['nama_kepala'], 0, 1, 'C');

$pdf->SetFont('Arial', '', 10);
$pdf->SetAutoPageBreak(true, 12);

// Output PDF
$pdf->Output('Raport_' . $siswa['siswa_nama'] . '_' . date('Y-m-d') . '.pdf', 'D');
?>
