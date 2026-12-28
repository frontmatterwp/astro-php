<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5790 {
public static function f5790($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3;
if ($t1) { break 1; }
$l4 = (($l1 > 4)) ? $l1 : 4;
break 2;
} while (false);
$t2 = (__s32($l3) <= __s32(4294967295));
if ($t2) { break 2; }
$l4 = ($l3 << (1 & 31)) & 0xFFFFFFFF;
$l4 = (($l4 > $l1)) ? $l4 : $l1;
} while (false);
$t3 = $l0 + 16; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
C5789::f5789(($l2 + 16) & 0xFFFFFFFF, $l4);
$t4 = $l2 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C5707::f5707(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1], 1149352);
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = C1534::f1534($l6, $l7);
$l1 = $t8;
$t9 = ($l1 === 0);
if ($t9) { break 2; }
do {
$t10 = $l3;
if ($t10) { break 1; }
$l6 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
$l7 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
break 5;
} while (false);
$t11 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l8 = unpack('V', $__astroCompiler_M, $t11)[1];
do {
$l6 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$l9 = (int)(($l6 === 0));
$t12 = $l9;
if ($t12) { break 1; }
__copy($__astroCompiler_M, $l1, $l8, $l6);
} while (false);
$l7 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
do {
$t13 = $l9;
if ($t13) { break 1; }
__copy($__astroCompiler_M, ($l1 + $l7) & 0xFFFFFFFF, ($l8 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l6);
} while (false);
$l6 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
do {
$l5 = ($l5 << (1 & 31)) & 0xFFFFFFFF;
$t14 = ($l5 === 0);
if ($t14) { break 1; }
__copy($__astroCompiler_M, ($l1 + $l6) & 0xFFFFFFFF, ($l8 + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l5);
} while (false);
C5789::f5789($l2, $l3);
$t15 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l3 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = ($l3 === 0);
if ($t16) { break 3; }
$t17 = $l2 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C70::f70($l8, unpack('V', $__astroCompiler_M, $t17)[1], $l3);
break 4;
} while (false);
C11812::f11812(1148456, 17, 1149352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11732::f11732($l6, $l7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1149352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = $l0 + 4; $t19 = $l1; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0; $t21 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 12; $t23 = ($l1 + $l6) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 8; $t25 = ($l1 + $l7) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 24; $t27 = 0; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
$t28 = $l2 + 28; $t29 = $l4; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = C5709::f5709(($l2 + 24) & 0xFFFFFFFF, 1149352);
$t31 = $l0 + 20; $t32 = $t30; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
