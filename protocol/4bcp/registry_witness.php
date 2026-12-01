<?php
// SPDX-License-Identifier: Apache-2.0
// Offline PHP consumer witness, not Laravel or a seed execution.
declare(strict_types=1);
function require_true(bool $ok, string $why): void { if (!$ok) { throw new RuntimeException($why); } }
require_true(PHP_INT_SIZE >= 8, '64-bit PHP required');
$r = json_decode(file_get_contents($argv[1]), true, 512, JSON_THROW_ON_ERROR);
$ids = [];
foreach ($r['entries'] as $e) {
    $h = $e['id'];
    require_true(preg_match('/^0xFFFF[0-9A-F]{4}$/D', $h) === 1, 'ID grammar');
    $n = hexdec(substr($h, 2));
    require_true(is_int($n) && $n >= 0 && $n <= 0xFFFFFFFF && sprintf('0x%08X', $n) === $h, 'unsigned conversion');
    require_true(!isset($ids[$n]), 'duplicate');
    $ids[$n] = $e;
}
// Parse literal historical seed declarations as evidence; never execute them.
$root = dirname(__DIR__, 2);
$seed = file_get_contents($root . '/legacy/database/seeds/Vger4BCPTableSeeder.php');
preg_match_all("/'uuid_4BCP'\\s*=>\\s*(0x[0-9A-Fa-f]{8})/", $seed, $matches);
$seedIds = array_map(fn($v) => hexdec(substr($v, 2)), $matches[1]);
require_true(count($seedIds) === count(array_unique($seedIds)) && count($seedIds) === 23, 'historical seed count');
foreach ($seedIds as $id) { require_true(isset($ids[$id]), 'unregistered seed ID'); }
$missing = array_keys(array_diff_key($ids, array_flip($seedIds))); sort($missing);
require_true($missing === [0xFFFF0001,0xFFFF0002,0xFFFF0013,0xFFFF1005,0xFFFF1006], 'seed gap mismatch');
require_true(count($ids) === 28, 'registry count');
echo "PASS PHP 64-bit ID round-trip: 28; historical seed reconciliation: 23 present / 5 missing\n";
