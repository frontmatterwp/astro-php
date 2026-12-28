<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11624 {
public static function f11624($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 12; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
do {
$t2 = ($l1 < 128);
if ($t2) { break 1; }
$l3 = ($l1 & 63) | 4294967168;
$l4 = $l1 >> (6 & 31);
do {
$t3 = ($l1 >= 2048);
if ($t3) { break 1; }
$t4 = $l2 + 13; $t5 = $l3; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l2 + 12; $t7 = $l4 | 192; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$l1 = 2;
break 3;
} while (false);
$l5 = $l1 >> (12 & 31);
$l4 = ($l4 & 63) | 4294967168;
do {
$t8 = ($l1 > 65535);
if ($t8) { break 1; }
$t9 = $l2 + 14; $t10 = $l3; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l2 + 13; $t12 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
$t13 = $l2 + 12; $t14 = $l5 | 224; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$l1 = 3;
break 3;
} while (false);
$t15 = $l2 + 15; $t16 = $l3; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$t17 = $l2 + 14; $t18 = $l4; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
$t19 = $l2 + 13; $t20 = ($l5 & 63) | 4294967168; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = $l2 + 12; $t22 = ($l1 >> (18 & 31)) | 4294967280; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$l1 = 4;
break 2;
} while (false);
$t23 = $l2 + 12; $t24 = $l1; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$l1 = 1;
} while (false);
$l5 = 0;
do {
$t25 = $l0 + 8; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l3 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l3 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l6 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l3 + 8; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$l8 = unpack('P', $__astroCompiler_M, $t27)[1];
$l4 = ($l6 - ((((__ltu64($l8, 4294967295)) ? $l8 : 4294967295) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (($l4 > $l6)) ? 0 : $l4;
$l7 = (($l1 < $l4)) ? $l1 : $l4;
$t28 = ($l7 === 0);
if ($t28) { break 1; }
$t29 = $l3; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l9 = $l6;
__copy($__astroCompiler_M, ((unpack('V', $__astroCompiler_M, $t29)[1]) + ((((__ltu64($l8, $l9)) ? $l8 : $l9) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF, $l7);
} while (false);
$t30 = $l3 + 8; $t31 = __add64($l8, $l7); if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
do {
$t32 = ($l4 >= $l1);
if ($t32) { break 1; }
$l5 = 0;
$t33 = 0 + 1235424; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$l8 = unpack('P', $__astroCompiler_M, $t33)[1];
$t34 = (($l8 & 255) === 255);
if ($t34) { break 1; }
do {
$t35 = $l0; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$t36 = ((ord($__astroCompiler_M[$t35])) !== 3);
if ($t36) { break 1; }
C11860::f11860(($l0 + 4) & 0xFFFFFFFF);
} while (false);
$t37 = $l0; $t38 = $l8; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$l5 = 1;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
