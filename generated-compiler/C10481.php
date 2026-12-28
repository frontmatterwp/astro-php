<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10481 {
public static function f10481($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l5 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$l6 = 0;
$t0 = $l5 + 20; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l7 = unpack('V', $__astroCompiler_M, $t2)[1];
$l8 = $l7 & (($l2 & 0xFFFFFFFF));
$t3 = $l5 + 16; $t4 = $l8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$l14 = __mul64(((__shru64($l2, 25)) & 127), 72340172838076673);
$t5 = $l4 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l9 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$l10 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = (($l4 + $l8) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l15 = unpack('P', $__astroCompiler_M, $t7)[1];
$t8 = $l5 + 24; $t9 = $l15; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$l2 = $l15 ^ $l14;
$l2 = (($l2 ^ -1) & (__add64($l2, -72340172838076673))) & -9187201950435737472;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t10 = ($l2 === 0);
if ($t10) { break 2; }
$l11 = 0;
$l12 = ((((((__ctz64($l2)) & 0xFFFFFFFF)) >> (3 & 31)) + $l8) & 0xFFFFFFFF) & $l7;
$t11 = (__indirect($l9, 'I32,I32->I32'))($l3, $l12);
$t12 = $t11;
if ($t12) { break 4; }
$l2 = (__add64($l2, -1)) & $l2;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t13 = ($l6 === 1);
if ($t13) { break 1; }
C943::f943(($l5 + 8) & 0xFFFFFFFF, $l1, ($l5 + 24) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF);
$t14 = $l5 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l13 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l5 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ((unpack('V', $__astroCompiler_M, $t15)[1]) === 1);
if ($t16) { break 1; }
$l6 = 0;
break 2;
} while (false);
$t17 = ((($l15 & ($l15 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t17) { break 2; }
$l6 = 1;
} while (false);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$t18 = $l5 + 20; $t19 = $l10; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l8 = (($l8 + $l10) & 0xFFFFFFFF) & $l7;
$t20 = $l5 + 16; $t21 = $l8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
continue 2;
} while (false);
break;
}
$l11 = 1;
$t22 = C942::f942($l1, $l13);
$l12 = $t22;
} while (false);
$t23 = $l0 + 4; $t24 = $l12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0; $t26 = $l11; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
