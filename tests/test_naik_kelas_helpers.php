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
