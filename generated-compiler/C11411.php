<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11411 {
public static function f11411($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
$l3 = (int)(($l1 < 128));
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$l4 = 1;
break 2;
} while (false);
do {
$t2 = ($l1 >= 2048);
if ($t2) { break 1; }
$l4 = 2;
break 2;
} while (false);
$l4 = (($l1 < 65536)) ? 3 : 4;
} while (false);
C7306::f7306($l0, $l4);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = ((unpack('V', $__astroCompiler_M, $t3)[1]) + $l2) & 0xFFFFFFFF;
do {
do {
$t4 = $l3;
if ($t4) { break 1; }
$l3 = ($l1 & 63) | 4294967168;
$l6 = $l1 >> (6 & 31);
do {
$t5 = ($l1 >= 2048);
if ($t5) { break 1; }
$t6 = $l5 + 1; $t7 = $l3; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$t8 = $l5; $t9 = $l6 | 192; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
break 3;
} while (false);
$l7 = $l1 >> (12 & 31);
$l6 = ($l6 & 63) | 4294967168;
do {
$t10 = ($l1 > 65535);
if ($t10) { break 1; }
$t11 = $l5 + 2; $t12 = $l3; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
$t13 = $l5 + 1; $t14 = $l6; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$t15 = $l5; $t16 = $l7 | 224; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
break 3;
} while (false);
$t17 = $l5 + 3; $t18 = $l3; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
$t19 = $l5 + 2; $t20 = $l6; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = $l5 + 1; $t22 = ($l7 & 63) | 4294967168; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$t23 = $l5; $t24 = ($l1 >> (18 & 31)) | 4294967280; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
break 2;
} while (false);
$t25 = $l5; $t26 = $l1; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
} while (false);
$t27 = $l0 + 8; $t28 = ($l4 + $l2) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
