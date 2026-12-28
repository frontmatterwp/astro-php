<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1291 {
public static function f1291($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l4 + 20; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 16; $t3 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$l3 = $l5 & (($l2 & 0xFFFFFFFF));
$l9 = __mul64(((__shru64($l2, 25)) & 127), 72340172838076673);
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$l7 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = (($l6 + $l3) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l10 = unpack('P', $__astroCompiler_M, $t6)[1];
$l2 = $l10 ^ $l9;
$t7 = $l4 + 24; $t8 = (($l2 ^ -1) & (__add64($l2, -72340172838076673))) & -9187201950435737472; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1214::f1214(($l4 + 8) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t9 = $l4 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((unpack('V', $__astroCompiler_M, $t9)[1]) !== 1);
if ($t10) { break 2; }
$t11 = $l4 + 12; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l8 = (((unpack('V', $__astroCompiler_M, $t11)[1]) + $l3) & 0xFFFFFFFF) & $l5;
$t12 = C1292::f1292(($l4 + 16) & 0xFFFFFFFF, $l8);
$t13 = ($t12 === 0);
if ($t13) { continue 1; }
break;
}
$t14 = $l0 + 4; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = ($l6 - (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 3;
} while (false);
do {
$t18 = ((($l10 & ($l10 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t18) { break 1; }
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l3 = (($l3 + $l7) & 0xFFFFFFFF) & $l5;
continue 2;
} while (false);
break;
}
$t19 = $l0; $t20 = 0; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 4; $t22 = $l1; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
