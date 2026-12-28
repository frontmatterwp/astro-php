<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10523 {
public static function f10523($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ((((__s32($l3) > __s32(15))) ? $l3 : 15) + 4294967281) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } else { break 1; }
} while (false);
do {
do {
do {
do {
do {
$t2 = ((__s32($l3) > __s32(12))) ? (($l3 + 4294967283) & 0xFFFFFFFF) : 3;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } else { break 1; }
} while (false);
C10755::f10755(((($l2 + 8) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
C10756::f10756(((($l2 + 8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t3 = $l2 + 8; $t4 = 13; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
break 4;
} while (false);
C10755::f10755(((($l2 + 8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t5 = $l2 + 8; $t6 = 14; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 3;
} while (false);
C10755::f10755(((($l2 + 8) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
$t7 = $l1 + 60; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l3 = ord($__astroCompiler_M[$t7]);
C10756::f10756(((($l2 + 8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t8 = $l2 + 8; $t9 = 15; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 68; $t11 = $l3; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
break 2;
} while (false);
C10755::f10755(((($l2 + 8) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF, ($l1 + 88) & 0xFFFFFFFF);
C10756::f10756(($l2 + 8) & 0xFFFFFFFF, $l1);
$t12 = $l1 + 100; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l3 = ord($__astroCompiler_M[$t12]);
C10756::f10756(((($l2 + 8) & 0xFFFFFFFF) + 44) & 0xFFFFFFFF, ($l1 + 44) & 0xFFFFFFFF);
$t13 = $l2 + 108; $t14 = $l3; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$t15 = $l1 + 101; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = $l2 + 109; $t17 = ord($__astroCompiler_M[$t15]); if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255);
} while (false);
__copy($__astroCompiler_M, $l0, ($l2 + 8) & 0xFFFFFFFF, 104);
break 4;
} while (false);
$t18 = C10791::f10791();
$l3 = $t18;
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C10523::f10523(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t19)[1]);
__copy($__astroCompiler_M, $l3, ($l2 + 8) & 0xFFFFFFFF, 104);
$t20 = $l0; $t21 = 16; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 4; $t23 = $l3; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
break 3;
} while (false);
$t24 = $l1 + 16; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l3 = ord($__astroCompiler_M[$t24]);
C10994::f10994(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t25 = $l0; $t26 = 17; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0 + 16; $t28 = $l3; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
break 2;
} while (false);
C10495::f10495(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t29 = $l0; $t30 = 18; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
