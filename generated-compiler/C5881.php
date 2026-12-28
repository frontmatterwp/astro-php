<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5881 {
public static function f5881($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C5878::f5878(($l0 + 8) & 0xFFFFFFFF, $l1, 1150464, 14);
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 57; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 1);
if ($t3) { break 2; }
} while (false);
$t4 = $l2 + 28; $t5 = ($l1 + 204) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 224; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l2 + 24; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 220; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l2 + 20; $t11 = unpack('V', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 104; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l2 + 16; $t14 = unpack('V', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
do {
$t15 = C5653::f5653(($l2 + 16) & 0xFFFFFFFF, 1);
$t16 = $t15;
if ($t16) { break 1; }
C5839::f5839(($l2 + 8) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
do {
$t17 = $l2 + 8; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l3 = ord($__astroCompiler_M[$t17]);
$t18 = ($l3 + 4294967145) & 0xFFFFFFFF;
if ($t18 === 0) { break 3; } elseif ($t18 === 1) { break 2; } elseif ($t18 === 2) { break 3; } else { break 1; }
} while (false);
$t19 = ($l3 === 75);
if ($t19) { break 2; }
} while (false);
do {
$t20 = $l0 + 56; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ((ord($__astroCompiler_M[$t20])) === 0);
if ($t21) { break 1; }
$t22 = $l0; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l0 + 4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = C5826::f5826(1153535, 2, unpack('V', $__astroCompiler_M, $t22)[1], unpack('V', $__astroCompiler_M, $t23)[1]);
C5648::f5648($l1, $t24);
} while (false);
$t25 = $l0 + 57; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ((ord($__astroCompiler_M[$t25])) === 0);
if ($t26) { break 1; }
$t27 = $l0; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l0 + 4; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = C5826::f5826(1153646, 3, unpack('V', $__astroCompiler_M, $t27)[1], unpack('V', $__astroCompiler_M, $t28)[1]);
C5648::f5648($l1, $t29);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
