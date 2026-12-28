<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6896 {
public static function f6896($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
C156::f156(($l6 + 36) & 0xFFFFFFFF, $l2, $l3, $l4);
do {
do {
$t0 = $l6 + 36; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l7 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l7 === 0);
if ($t1) { break 1; }
$t2 = $l6 + 44; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l8 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l6 + 40; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l9 = unpack('V', $__astroCompiler_M, $t3)[1];
C3343::f3343(($l6 + 24) & 0xFFFFFFFF, $l7, $l9);
do {
$t4 = $l6 + 24; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l10 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l10;
if ($t5) { break 1; }
C5363::f5363(($l6 + 16) & 0xFFFFFFFF, $l5, $l7, $l9);
$t6 = $l6 + 16; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 4; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l0; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
break 3;
} while (false);
do {
do {
$t11 = $l6 + 28; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l7 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l7 === $l9);
if ($t12) { break 1; }
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t13 = ($l4 === 0);
if ($t13) { break 2; }
$l4 = 2147483648 >> ((__clz32((__divu((($l7 + 4294967288) & 0xFFFFFFFF), $l4)))) & 31);
C156::f156(($l6 + 36) & 0xFFFFFFFF, $l2, $l3, $l4);
$t14 = $l6 + 44; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l8 = unpack('V', $__astroCompiler_M, $t14)[1];
} while (false);
$t15 = $l0 + 12; $t16 = 0; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l2 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t17 = $l0 + 4; $t18 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = ($l10 + $l8) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 8; $t22 = (($l2 < 8)) ? $l2 : (__mul32(($l4 >> (3 & 31)), 7)); if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
break 3;
} while (false);
C11819::f11819(1161036);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11640::f11640(($l6 + 8) & 0xFFFFFFFF, $l5);
$t23 = $l6 + 8; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 4; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l0; $t27 = 0; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l6 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
