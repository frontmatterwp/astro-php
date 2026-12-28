<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1852 {
public static function f1852($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = C6200::f6200($l1);
C1845::f1845($l0, ($l1 + 60) & 0xFFFFFFFF);
do {
$t1 = $l1 + 36; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
C1846::f1846($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t3 = $l1 + 40; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l3 === 0);
if ($t4) { break 1; }
C1878::f1878($l0, $l3);
} while (false);
$t5 = $l1 + 44; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C1877::f1877($l0, unpack('V', $__astroCompiler_M, $t5)[1]);
do {
$t6 = $l1 + 48; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l3 === 0);
if ($t7) { break 1; }
C1853::f1853($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t8 = $l1 + 52; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l1 === 0);
if ($t9) { break 1; }
C1898::f1898($l0, $l1);
} while (false);
do {
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l0 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ($l1 === (unpack('V', $__astroCompiler_M, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l0; $t14 = ($l1 + 4294967292) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
