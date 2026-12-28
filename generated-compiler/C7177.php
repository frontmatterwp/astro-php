<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7177 {
public static function f7177($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== $l2);
if ($t2) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l3 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t3 = $l1 + 4; $t4 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
$t5 = $l3; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l3 = __s8_32(ord($__astroCompiler_M[$t5]));
$t6 = (__s32($l3) > __s32(4294967295));
if ($t6) { break 1; }
$l4 = ($l2 + 4294967294) & 0xFFFFFFFF;
$t7 = $l1 + 4; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
do {
do {
$t9 = $l4; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l4 = ord($__astroCompiler_M[$t9]);
$l5 = __s8_32($l4 & 255);
$t10 = (__s32($l5) < __s32(4294967232));
if ($t10) { break 1; }
$l1 = $l4 & 31;
break 2;
} while (false);
$l4 = ($l2 + 4294967293) & 0xFFFFFFFF;
$t11 = $l1 + 4; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
do {
do {
$t13 = $l4; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l4 = ord($__astroCompiler_M[$t13]);
$l6 = __s8_32($l4 & 255);
$t14 = (__s32($l6) < __s32(4294967232));
if ($t14) { break 1; }
$l1 = $l4 & 15;
break 2;
} while (false);
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$t15 = $l1 + 4; $t16 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l1 = ((((ord($__astroCompiler_M[$t17])) & 7) << (6 & 31)) & 0xFFFFFFFF) | ($l6 & 63);
} while (false);
$l1 = (($l1 << (6 & 31)) & 0xFFFFFFFF) | ($l5 & 63);
} while (false);
$l3 = (($l1 << (6 & 31)) & 0xFFFFFFFF) | ($l3 & 63);
} while (false);
$l1 = 1;
} while (false);
$t18 = $l0 + 4; $t19 = $l3; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0; $t21 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
