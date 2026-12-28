<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4099 {
public static function f4099($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l12 = unpack('P', $__astroCompiler_M, $t0)[1];
$l4 = ($l12 & 0xFFFFFFFF);
$l5 = (($l4 + 94) & 0xFFFFFFFF) & 255;
$t1 = ($l5 >= 4);
if ($t1) { break 1; }
$t2 = $l1 + 304; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l1 + 308; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l13 = unpack('P', $__astroCompiler_M, $t4)[1];
$l6 = ((($l13 & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF;
$t5 = $l5 + 1137004; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l7 = ord($__astroCompiler_M[$t5]);
C3087::f3087(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1], $l6, ((((__shru64($l13, 32)) & 0xFFFFFFFF)) - $l7) & 0xFFFFFFFF, 1115236);
$l8 = 0;
$t6 = $l3 + 36; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 32; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l9 = unpack('V', $__astroCompiler_M, $t7)[1];
do {
$t8 = (((int)((($l12 & 65536) === 0))) === 0);
if ($t8) { break 1; }
$l10 = $l5;
$l11 = $l9;
break 4;
} while (false);
C4013::f4013(($l3 + 24) & 0xFFFFFFFF, $l1);
$t9 = $l3 + 28; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l10 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l3 + 24; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l11 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l11 === 0);
if ($t11) { break 2; }
$t12 = C3508::f3508($l9, $l5, 13);
$t13 = ($t12 === 0);
if ($t13) { break 2; }
$t14 = $l1 + 544; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l8 = unpack('V', $__astroCompiler_M, $t14)[1];
C3914::f3914(($l3 + 52) & 0xFFFFFFFF, $l9, $l5, 1114611, 2, 1115252, 1);
C3367::f3367(($l3 + 16) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF);
$t15 = $l3 + 16; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l3 + 20; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C3915::f3915(($l3 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t15)[1], unpack('V', $__astroCompiler_M, $t16)[1], 13, 1115252, 1);
C3367::f3367(($l3 + 8) & 0xFFFFFFFF, ($l3 + 40) & 0xFFFFFFFF);
$t17 = $l3 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l3 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C2474::f2474($l3, unpack('V', $__astroCompiler_M, $t17)[1], unpack('V', $__astroCompiler_M, $t18)[1], $l8);
$t19 = $l3 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l9 = unpack('V', $__astroCompiler_M, $t20)[1];
C3759::f3759(($l3 + 40) & 0xFFFFFFFF);
C3759::f3759(($l3 + 52) & 0xFFFFFFFF);
break 2;
} while (false);
C11753::f11753(1113514, 40, 1115256);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t21 = $l1 + 299; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l8 = (ord($__astroCompiler_M[$t21])) & 1;
} while (false);
C3604::f3604($l1);
$t22 = $l1 + 548; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l7 = ((unpack('V', $__astroCompiler_M, $t22)[1]) - $l7) & 0xFFFFFFFF;
do {
$t23 = $l2;
if ($t23) { break 1; }
$t24 = $l11;
if ($t24) { break 1; }
$t25 = C4100::f4100($l6, $l7);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t25);
} while (false);
$t26 = $l0 + 29; $t27 = $l8; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
$t28 = $l0 + 24; $t29 = 4294967295; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 20; $t31 = $l10; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 16; $t33 = $l11; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 12; $t35 = $l5; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0 + 8; $t37 = $l9; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 4; $t39 = $l7; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0; $t41 = $l6; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$l1 = $l4 & 255;
$t42 = $l0 + 28; $t43 = ((int)(($l1 === 162))) | ((int)(($l1 === 165))); if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
