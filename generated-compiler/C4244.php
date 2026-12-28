<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4244 {
public static function f4244($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l11 = unpack('P', $__astroCompiler_M, $t0)[1];
C3552::f3552($l0, 108);
C3594::f3594(($l3 + 8) & 0xFFFFFFFF, $l0, 131, 100, ($l11 & 0xFFFFFFFF), ((__shru64($l11, 32)) & 0xFFFFFFFF));
$t1 = $l3 + 16; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l11 = unpack('P', $__astroCompiler_M, $t1)[1];
$t2 = $l3 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
$t4 = $l3 + 24; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) !== 1);
if ($t5) { break 1; }
$t6 = $l3 + 28; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 548; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C4161::f4161(1115665, 28, unpack('V', $__astroCompiler_M, $t6)[1], unpack('V', $__astroCompiler_M, $t7)[1]);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $t8);
} while (false);
C3552::f3552($l0, 131);
do {
$t9 = ($l4 === 1);
if ($t9) { break 1; }
$t10 = $l0 + 548; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = C4438::f4438($l1, unpack('V', $__astroCompiler_M, $t10)[1]);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $t11);
} while (false);
do {
do {
do {
$t12 = C4185::f4185($l0);
$l6 = $t12;
$t13 = ($l6 === 0);
if ($t13) { break 1; }
C4423::f4423($l0);
$t14 = $l0 + 548; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l7 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = C4239::f4239($l2, 9);
$l8 = $t15;
$t16 = C4239::f4239($l2, 10);
$l9 = $t16;
do {
do {
$t17 = $l0 + 544; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l10 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l10 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l2 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l2 + 16; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l0 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = ($l0 < 36);
if ($t20) { break 1; }
$l0 = (($l0 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t21 = $l2; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ($l0 < (unpack('V', $__astroCompiler_M, $t21)[1]));
if ($t22) { break 1; }
$t23 = $l2 + 16; $t24 = $l0; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
break 2;
} while (false);
$t25 = C7214::f7214($l10, 4, 36);
$l0 = $t25;
$t26 = ($l0 === 0);
if ($t26) { break 4; }
} while (false);
$t27 = $l0 + 33; $t28 = $l9; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
$t29 = $l0 + 32; $t30 = $l8; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
$t31 = $l0 + 28; $t32 = 4294967295; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 24; $t34 = $l6; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 16; $t36 = $l11; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l0 + 12; $t38 = $l4; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l0 + 8; $t40 = $l5; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0 + 4; $t42 = $l7; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0; $t44 = $l1; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
break 2;
} while (false);
$t45 = $l0 + 548; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = C4439::f4439($l1, unpack('V', $__astroCompiler_M, $t45)[1]);
$t47 = C3537::f3537($l0, $t46);
$l0 = $t47;
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
