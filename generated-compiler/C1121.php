<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1121 {
public static function f1121($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 2);
if ($t1) { break 1; }
$t2 = $l1 + 16; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = (unpack('V', $__astroCompiler_M, $t4)[1]); if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l5 = ord($__astroCompiler_M[$t5]);
$t6 = $l2 + 24; $t7 = -2810246167479189491; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l2 + 20; $t9 = ($l5) ? 1099349 : 1099336; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
do {
$t10 = ($l3 === 0);
if ($t10) { break 1; }
do {
$t11 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l5 = __s8_32(ord($__astroCompiler_M[$t11]));
$t12 = (__s32($l5) > __s32(4294967295));
if ($t12) { break 1; }
C1122::f1122($l4, $l3, ($l2 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
C7136::f7136(($l2 + 20) & 0xFFFFFFFF, (((($l5 > 96)) ? 32 : 0) ^ $l5) & 255);
$t13 = ($l3 === 1);
if ($t13) { break 1; }
C1123::f1123(($l2 + 8) & 0xFFFFFFFF, $l4, $l3, 1, 1099364);
$t14 = $l2 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l2 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C1124::f1124(($l2 + 20) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t14)[1], unpack('V', $__astroCompiler_M, $t15)[1]);
} while (false);
$t16 = $l2 + 28; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l2 + 56; $t18 = unpack('V', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l2 + 20; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 48; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
C1125::f1125($l2, ($l2 + 48) & 0xFFFFFFFF);
$t22 = $l1 + 20; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l2; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l2 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C1126::f1126(($l2 + 28) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t22)[1], unpack('V', $__astroCompiler_M, $t23)[1], unpack('V', $__astroCompiler_M, $t24)[1], 1);
$t25 = $l1 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l2 + 24; $t27 = unpack('V', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = $l2 + 20; $t30 = ord($__astroCompiler_M[$t28]); if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
$t31 = $l1 + 24; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = (unpack('V', $__astroCompiler_M, $t31)[1]); if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = $l2 + 44; $t34 = (int)(((ord($__astroCompiler_M[$t32])) !== 255)); if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
C1127::f1127(($l2 + 48) & 0xFFFFFFFF);
$t35 = C1128::f1128($l0, ($l2 + 20) & 0xFFFFFFFF);
$l1 = $t35;
break 2;
} while (false);
$t36 = C1129::f1129($l0);
$l1 = ($t36 + 16) & 0xFFFFFFFF;
} while (false);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
