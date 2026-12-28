<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5809 {
public static function f5809($l0, $l1) {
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
$l10 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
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
$t3 = $l0 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
C5808::f5808(($l2 + 16) & 0xFFFFFFFF, $l4);
$t4 = $l2 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C5707::f5707(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1], 1149512);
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
$l5 = ($l4 << (4 & 31)) & 0xFFFFFFFF;
$l7 = __mul32($l4, 12);
$l8 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
break 5;
} while (false);
$t11 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('V', $__astroCompiler_M, $t11)[1];
do {
$l7 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$t12 = ($l7 === 0);
if ($t12) { break 1; }
__copy($__astroCompiler_M, $l1, $l6, $l7);
} while (false);
$l8 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
do {
$l9 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$l10 = (int)(($l9 === 0));
$t13 = $l10;
if ($t13) { break 1; }
__copy($__astroCompiler_M, ($l1 + $l8) & 0xFFFFFFFF, ($l6 + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l9);
} while (false);
$l7 = __mul32($l4, 12);
do {
$t14 = $l10;
if ($t14) { break 1; }
__copy($__astroCompiler_M, ($l1 + $l7) & 0xFFFFFFFF, ($l6 + (__mul32($l3, 12))) & 0xFFFFFFFF, $l9);
} while (false);
$l5 = ($l4 << (4 & 31)) & 0xFFFFFFFF;
do {
$t15 = $l10;
if ($t15) { break 1; }
__copy($__astroCompiler_M, ($l1 + $l5) & 0xFFFFFFFF, ($l6 + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l9);
} while (false);
C5808::f5808($l2, $l3);
$t16 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l3 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l3 === 0);
if ($t17) { break 3; }
$t18 = $l2 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C70::f70($l6, unpack('V', $__astroCompiler_M, $t18)[1], $l3);
break 4;
} while (false);
C11812::f11812(1148456, 17, 1149512);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11732::f11732($l6, $l7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1149512);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l0 + 4; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0; $t22 = $l1; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0 + 16; $t24 = ($l1 + $l5) & 0xFFFFFFFF; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 12; $t26 = ($l1 + $l7) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0 + 8; $t28 = ($l1 + $l8) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 24; $t30 = 0; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
$t31 = $l2 + 28; $t32 = $l4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = C5709::f5709(($l2 + 24) & 0xFFFFFFFF, 1149512);
$t34 = $l0 + 24; $t35 = $t33; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
