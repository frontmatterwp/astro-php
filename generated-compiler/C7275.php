<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7275 {
public static function f7275($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
do {
$t0 = $l1 + 976; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = ($l2 >= $l3);
if ($t2) { break 2; }
$t3 = ($l2 >= 27);
if ($t3) { break 3; }
$l4 = ($l1 + 112) & 0xFFFFFFFF;
$l5 = ($l4 + (($l2 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = $l5 + 24; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 24; $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l5 + 16; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 16; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l5 + 8; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 8; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l5; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$l5 = ($l1 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t16 = $l5; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 32; $t18 = unpack('V', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$l0 = ($l2 + 1) & 0xFFFFFFFF;
do {
$l6 = ((($l3 + ($l2 ^ 4294967295)) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF;
$t19 = ($l6 === 0);
if ($t19) { break 1; }
__copy($__astroCompiler_M, $l5, ($l1 + (($l0 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l6);
} while (false);
C7247::f7247($l4, $l0, $l3, $l2, 1197732);
$t20 = $l1 + 976; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = $l1 + 976; $t22 = ((ord($__astroCompiler_M[$t20])) + 4294967295) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
return;
} while (false);
C11753::f11753(1196848, 32, 1197648);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1197664, 34, 1197700);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l2, 27, 1197716);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
