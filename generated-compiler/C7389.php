<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7389 {
public static function f7389($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 24; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 16; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l5 + 12; $t5 = $l4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l5 + 8; $t7 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l5 + 20; $t9 = $l2; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l5 + 28; $t11 = ($l1 + $l2) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l5 + 32; $t13 = 0; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
C7390::f7390(($l5 + 36) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
$t14 = $l5 + 44; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l5 + 36; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l6 = unpack('V', $__astroCompiler_M, $t15)[1];
$l7 = ($l6) ? (unpack('V', $__astroCompiler_M, $t14)[1]) : 0;
$t16 = $l5 + 40; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l8 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l5 + 28; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l2 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l5 + 24; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l9 = unpack('V', $__astroCompiler_M, $t18)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = $l2;
$t19 = ($l9 === $l3);
if ($t19) { break 2; }
$l2 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t20 = $l5 + 28; $t21 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
do {
$t22 = $l2; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$l4 = __s8_32(ord($__astroCompiler_M[$t22]));
$t23 = (__s32($l4) > __s32(4294967295));
if ($t23) { break 1; }
$l2 = ($l3 + 4294967294) & 0xFFFFFFFF;
$t24 = $l5 + 28; $t25 = $l2; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
do {
do {
$t26 = $l2; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$l10 = ord($__astroCompiler_M[$t26]);
$l11 = __s8_32($l10 & 255);
$t27 = (__s32($l11) < __s32(4294967232));
if ($t27) { break 1; }
$l10 = $l10 & 31;
break 2;
} while (false);
$l2 = ($l3 + 4294967293) & 0xFFFFFFFF;
$t28 = $l5 + 28; $t29 = $l2; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
do {
do {
$t30 = $l2; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$l10 = ord($__astroCompiler_M[$t30]);
$l12 = __s8_32($l10 & 255);
$t31 = (__s32($l12) < __s32(4294967232));
if ($t31) { break 1; }
$l10 = $l10 & 15;
break 2;
} while (false);
$l2 = ($l3 + 4294967292) & 0xFFFFFFFF;
$t32 = $l5 + 28; $t33 = $l2; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$l10 = ((((ord($__astroCompiler_M[$t34])) & 7) << (6 & 31)) & 0xFFFFFFFF) | ($l12 & 63);
} while (false);
$l10 = (($l10 << (6 & 31)) & 0xFFFFFFFF) | ($l11 & 63);
} while (false);
$l4 = (($l10 << (6 & 31)) & 0xFFFFFFFF) | ($l4 & 63);
} while (false);
$t35 = C7391::f7391(($l5 + 8) & 0xFFFFFFFF, $l4);
$t36 = $t35;
if ($t36) { continue 1; }
break;
}
$t37 = $l5 + 32; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l7 = ((($l3 - $l9) & 0xFFFFFFFF) + (unpack('V', $__astroCompiler_M, $t37)[1])) & 0xFFFFFFFF;
} while (false);
$l2 = ($l6) ? $l8 : 0;
$t38 = $l0 + 4; $t39 = ($l7 - $l2) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0; $t41 = ($l1 + $l2) & 0xFFFFFFFF; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
