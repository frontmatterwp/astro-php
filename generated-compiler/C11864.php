<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11864 {
public static function f11864($l0, $l1) {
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
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
$t1 = $l1 + 11; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = (ord($__astroCompiler_M[$t1])) & 24;
if ($t2) { break 1; }
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = (unpack('V', $__astroCompiler_M, $t4)[1]) + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (__indirect(unpack('V', $__astroCompiler_M, $t5)[1], 'I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t3)[1], $l0);
$l0 = $t6;
break 2;
} while (false);
$t7 = $l2 + 12; $t8 = 0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
do {
do {
$t9 = ($l0 < 128);
if ($t9) { break 1; }
$l3 = ($l0 & 63) | 4294967168;
$l4 = $l0 >> (6 & 31);
do {
$t10 = ($l0 >= 2048);
if ($t10) { break 1; }
$t11 = $l2 + 13; $t12 = $l3; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
$t13 = $l2 + 12; $t14 = $l4 | 192; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$l0 = 2;
break 3;
} while (false);
$l5 = $l0 >> (12 & 31);
$l4 = ($l4 & 63) | 4294967168;
do {
$t15 = ($l0 > 65535);
if ($t15) { break 1; }
$t16 = $l2 + 14; $t17 = $l3; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255);
$t18 = $l2 + 13; $t19 = $l4; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
$t20 = $l2 + 12; $t21 = $l5 | 224; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
$l0 = 3;
break 3;
} while (false);
$t22 = $l2 + 15; $t23 = $l3; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
$t24 = $l2 + 14; $t25 = $l4; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
$t26 = $l2 + 13; $t27 = ($l5 & 63) | 4294967168; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
$t28 = $l2 + 12; $t29 = ($l0 >> (18 & 31)) | 4294967280; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
$l0 = 4;
break 2;
} while (false);
$t30 = $l2 + 12; $t31 = $l0; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
$l0 = 1;
} while (false);
$t32 = C11799::f11799($l1, ($l2 + 12) & 0xFFFFFFFF, $l0);
$l0 = $t32;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
