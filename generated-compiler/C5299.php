<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5299 {
public static function f5299($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = ($l0 + 80) & 0xFFFFFFFF;
C5273::f5273(($l3 + 8) & 0xFFFFFFFF, $l1, $l4);
do {
$l5 = ($l0 + 60) & 0xFFFFFFFF;
$t1 = $l3 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l3 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$l8 = ($l1 << (32 & 63)) | (($l1 ^ (__rotl32($l6, 16))));
$t3 = C5258::f5258($l5, $l8, ($l3 + 8) & 0xFFFFFFFF);
$l7 = $t3;
$t4 = $l7;
if ($t4) { break 1; }
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l3 + 44; $t7 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l3 + 40; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l3 + 32; $t11 = 4; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l3 + 28; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l3 + 24; $t15 = $l6; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3 + 20; $t17 = $l7; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = C5300::f5300($l5, $l8);
$l1 = $t18;
do {
$t19 = $l0 + 68; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = unpack('V', $__astroCompiler_M, $t19)[1];
if ($t20) { break 1; }
$t21 = $l5; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = (((unpack('V', $__astroCompiler_M, $t21)[1]) + $l1) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = (((ord($__astroCompiler_M[$t22])) & 1) === 0);
if ($t23) { break 1; }
C5301::f5301($l5, $l4);
$t24 = C5300::f5300($l5, $l8);
$l1 = $t24;
} while (false);
$t25 = C5302::f5302($l5, $l8, $l1, ($l3 + 20) & 0xFFFFFFFF);
$l7 = $t25;
} while (false);
$t26 = $l2; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C5283::f5283(($l7 + 4294967280) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t26)[1]);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
