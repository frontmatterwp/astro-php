<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11628 {
public static function f11628($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 4; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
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
$t4 = $l2 + 5; $t5 = $l3; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l2 + 4; $t7 = $l4 | 192; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$l1 = 2;
break 3;
} while (false);
$l5 = $l1 >> (12 & 31);
$l4 = ($l4 & 63) | 4294967168;
do {
$t8 = ($l1 > 65535);
if ($t8) { break 1; }
$t9 = $l2 + 6; $t10 = $l3; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l2 + 5; $t12 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
$t13 = $l2 + 4; $t14 = $l5 | 224; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$l1 = 3;
break 3;
} while (false);
$t15 = $l2 + 7; $t16 = $l3; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$t17 = $l2 + 6; $t18 = $l4; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
$t19 = $l2 + 5; $t20 = ($l5 & 63) | 4294967168; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = $l2 + 4; $t22 = ($l1 >> (18 & 31)) | 4294967280; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$l1 = 4;
break 2;
} while (false);
$t23 = $l2 + 4; $t24 = $l1; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$l1 = 1;
} while (false);
C11587::f11587(($l2 + 8) & 0xFFFFFFFF, $l2, ($l2 + 4) & 0xFFFFFFFF, $l1);
do {
$t25 = $l2 + 8; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l1 = ord($__astroCompiler_M[$t25]);
$t26 = ($l1 === 255);
if ($t26) { break 1; }
do {
$t27 = $l0; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = ((ord($__astroCompiler_M[$t27])) !== 3);
if ($t28) { break 1; }
C11860::f11860(($l0 + 4) & 0xFFFFFFFF);
} while (false);
$t29 = $l2 + 8; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l0; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return (int)(($l1 !== 255));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
