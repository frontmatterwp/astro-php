<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2911 {
public static function f2911($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l6 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l5 + 352; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C2616::f2616(($l6 + 16) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t0)[1]);
$t1 = $l6 + 20; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l6 + 28; $t3 = $l7; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 16; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l1 = ord($__astroCompiler_M[$t4]);
$t5 = $l6 + 24; $t6 = $l1; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
do {
do {
do {
$t7 = $l4;
if ($t7) { break 1; }
$l4 = 255;
$t8 = (($l1 & 255) === 7);
if ($t8) { break 2; }
} while (false);
C1016::f1016(($l6 + 32) & 0xFFFFFFFF, $l5, ($l6 + 24) & 0xFFFFFFFF, $l3, $l2);
C1074::f1074(($l6 + 8) & 0xFFFFFFFF, ($l6 + 32) & 0xFFFFFFFF, $l5);
$t9 = $l6 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
C3423::f3423(($l6 + 48) & 0xFFFFFFFF, ($l6 + 32) & 0xFFFFFFFF);
$l4 = 0;
break 2;
} while (false);
C1090::f1090(($l6 + 48) & 0xFFFFFFFF, $l7, $l5);
$l5 = 0;
} while (false);
$t10 = $l0 + 12; $t11 = $l7; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 8; $t13 = $l1; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
$t14 = $l0 + 4; $t15 = $l5; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = $l4; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255);
$t18 = $l6 + 48; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$t19 = $l0 + 16; $t20 = unpack('P', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l6 + 56; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 24; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$__astroCompiler_G0 = ($l6 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
