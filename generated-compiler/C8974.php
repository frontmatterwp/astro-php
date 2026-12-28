<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8974 {
public static function f8974($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$l6 = 0;
$t0 = $l5 + 28; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l7 = unpack('V', $__astroCompiler_M, $t2)[1];
$l8 = $l7 & (($l2 & 0xFFFFFFFF));
$t3 = $l5 + 24; $t4 = $l8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$l13 = __mul64(((__shru64($l2, 25)) & 127), 72340172838076673);
$t5 = $l4 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l9 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$l10 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = (($l4 + $l8) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l2 = unpack('P', $__astroCompiler_M, $t7)[1];
$t8 = $l5 + 32; $t9 = $l2; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$l14 = $l2 ^ $l13;
$t10 = $l5 + 40; $t11 = (($l14 ^ -1) & (__add64($l14, -72340172838076673))) & -9187201950435737472; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1214::f1214(($l5 + 16) & 0xFFFFFFFF, ($l5 + 40) & 0xFFFFFFFF);
$t12 = $l5 + 16; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ((unpack('V', $__astroCompiler_M, $t12)[1]) !== 1);
if ($t13) { break 2; }
$t14 = $l5 + 20; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l11 = (((unpack('V', $__astroCompiler_M, $t14)[1]) + $l8) & 0xFFFFFFFF) & $l7;
$t15 = (__indirect($l9, 'I32,I32->I32'))($l3, $l11);
$t16 = ($t15 === 0);
if ($t16) { continue 1; }
break;
}
$l8 = 0;
break 3;
} while (false);
do {
$t17 = $l6;
if ($t17) { break 1; }
C943::f943(($l5 + 8) & 0xFFFFFFFF, $l1, ($l5 + 32) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
$t18 = $l5 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l12 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l5 + 8; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l6 = unpack('V', $__astroCompiler_M, $t19)[1];
} while (false);
do {
do {
$t20 = ($l6 !== 1);
if ($t20) { break 1; }
$t21 = ((($l2 & ($l2 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t21) { break 2; }
} while (false);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$t22 = $l5 + 28; $t23 = $l10; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$l8 = (($l8 + $l10) & 0xFFFFFFFF) & $l7;
$t24 = $l5 + 24; $t25 = $l8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
continue 2;
} while (false);
break;
}
$l8 = 1;
$t26 = C942::f942($l1, $l12);
$l11 = $t26;
} while (false);
$t27 = $l0 + 4; $t28 = $l11; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0; $t30 = $l8; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
