<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7256 {
public static function f7256($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l0 + 976; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = ($l3 < $l1);
if ($t1) { break 1; }
$t2 = ($l3 >= 27);
if ($t2) { break 2; }
$l4 = ($l0 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ($l1 + 1) & 0xFFFFFFFF;
do {
$l6 = ((($l3 - $l1) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF;
$t3 = ($l6 === 0);
if ($t3) { break 1; }
__copy($__astroCompiler_M, ($l0 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l4, $l6);
} while (false);
$l6 = ($l0 + 112) & 0xFFFFFFFF;
C7247::f7247($l6, $l1, $l3, $l5, 1197632);
$l1 = ($l6 + (($l1 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = $l2 + 24; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 24; $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l2 + 16; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 16; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 8; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l2; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l1; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l2 + 32; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l4; $t18 = unpack('V', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 976; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = $l0 + 976; $t21 = ((ord($__astroCompiler_M[$t19])) + 1) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
return;
} while (false);
C11753::f11753(1196880, 35, 1197600);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1197512, 38, 1197616);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
