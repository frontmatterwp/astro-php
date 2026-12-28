<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5168 {
public static function f5168($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
do {
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l7 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l5 !== (($l7 + 4294967295) & 0xFFFFFFFF));
if ($t1) { break 1; }
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l5 + 402; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$t4 = (((ord($__astroCompiler_M[$t3]) | (ord($__astroCompiler_M[$t3 + 1]) << 8))) < 11);
if ($t4) { break 2; }
$l8 = ($l6 + 64) & 0xFFFFFFFF;
$l9 = ($l6 + 68) & 0xFFFFFFFF;
$l10 = 4;
do {
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l1 < 5);
if ($t6) { break 1; }
$l11 = ($l6 + 72) & 0xFFFFFFFF;
$l12 = ($l6 + 76) & 0xFFFFFFFF;
$l10 = $l1;
do {
do {
do {
$t7 = ($l1 + 4294967291) & 0xFFFFFFFF;
if ($t7 === 0) { break 4; } elseif ($t7 === 1) { break 2; } else { break 1; }
} while (false);
$l1 = ($l1 + 4294967289) & 0xFFFFFFFF;
$l10 = 6;
break 2;
} while (false);
$l1 = 0;
$l10 = 5;
} while (false);
$l8 = $l11;
$l9 = $l12;
} while (false);
$t8 = $l6 + 20; $t9 = $l10; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l6 + 16; $t11 = $l7; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l6 + 12; $t13 = $l5; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
C5169::f5169(($l6 + 24) & 0xFFFFFFFF, ($l6 + 12) & 0xFFFFFFFF);
$t14 = $l6 + 92; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l9; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l6 + 88; $t18 = unpack('V', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l8; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l6 + 84; $t21 = unpack('V', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
C5170::f5170(($l6 + 84) & 0xFFFFFFFF, $l2, $l3, $l4, $l6);
__copy($__astroCompiler_M, $l0, ($l6 + 24) & 0xFFFFFFFF, 56);
break 3;
} while (false);
C11753::f11753(1143504, 53, 1143560);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5170::f5170($l1, $l2, $l3, $l4, $l6);
$t22 = $l0; $t23 = 4294967295; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l6 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
