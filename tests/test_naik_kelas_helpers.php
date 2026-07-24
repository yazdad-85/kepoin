<?php
require_once __DIR__ . '/../admin/functions_naik_kelas.php';
require_once __DIR__ . '/../functions_academic_year.php';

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

$range = getAcademicYearDateRange('2025/2026');
assert_eq($range['start'], '2025-07-01', 'TA start');
assert_eq($range['end'], '2026-06-30', 'TA end');

$range2 = getAcademicYearDateRange('2024/2025 ');
assert_eq($range2['start'], '2024-07-01', 'TA start trimmed');

$sql2 = buildBkTaFilterSqlWithRangeEscaped('k.tanggal_pelaporan', 'k.siswa_id', '2025-07-01', '2026-06-30', 4);
assert_eq(strpos($sql2, '2025-07-01') !== false, true, 'SQL has start');
assert_eq(strpos($sql2, 'kelas_ta') !== false, true, 'SQL has kelas_ta');
assert_eq(strpos($sql2, 'siswa_id') !== false, true, 'SQL has siswa join path');

echo "All tests passed.\n";
