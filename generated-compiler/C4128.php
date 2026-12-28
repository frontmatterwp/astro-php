<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4128 {
public static function f4128($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C3552::f3552($l1, 110);
do {
do {
do {
$t0 = C3601::f3601($l1, 133);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = $l1 + 553; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l5 = ord($__astroCompiler_M[$t2]);
$t3 = $l1 + 553; $t4 = $l5 | 1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255);
C3583::f3583(($l4 + 24) & 0xFFFFFFFF, $l1);
$l6 = 255;
$l7 = 0;
$t5 = $l4 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l8 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l4 + 24; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l9 = ord($__astroCompiler_M[$t6]);
do {
$t7 = C3601::f3601($l1, 100);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = $l1 + 296; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) === 133);
if ($t10) { break 1; }
C3583::f3583(($l4 + 16) & 0xFFFFFFFF, $l1);
$t11 = $l4 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l7 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l4 + 16; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l6 = ord($__astroCompiler_M[$t12]);
} while (false);
C3618::f3618($l1, 100);
do {
$t13 = C3601::f3601($l1, 133);
$t14 = $t13;
if ($t14) { break 1; }
$t15 = $l1 + 548; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = C4277::f4277($l2, unpack('V', $__astroCompiler_M, $t15)[1]);
C3540::f3540(($l4 + 8) & 0xFFFFFFFF, $l1, $t16);
$t17 = $l4 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l5 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l4 + 8; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l1 = ord($__astroCompiler_M[$t18]);
break 4;
} while (false);
$t19 = $l1 + 553; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = $l1 + 553; $t21 = ((ord($__astroCompiler_M[$t19])) & 254) | ($l5 & 1); if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
$t22 = $l1 + 548; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l10 = unpack('V', $__astroCompiler_M, $t22)[1];
do {
do {
$t23 = $l1 + 544; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l11 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l11 + 8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l12 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l12 + 16; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l5 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = ($l5 < 32);
if ($t26) { break 1; }
$l5 = (($l5 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t27 = $l12; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = ($l5 < (unpack('V', $__astroCompiler_M, $t27)[1]));
if ($t28) { break 1; }
$t29 = $l12 + 16; $t30 = $l5; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
break 2;
} while (false);
$t31 = C7214::f7214($l11, 4, 32);
$l5 = $t31;
$t32 = ($l5 === 0);
if ($t32) { break 3; }
} while (false);
$t33 = $l5 + 28; $t34 = $l3; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
$t35 = $l5 + 24; $t36 = 4294967295; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l5 + 20; $t38 = $l7; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l5 + 16; $t40 = $l6; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255);
$t41 = $l5 + 12; $t42 = $l8; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l5 + 8; $t44 = $l9; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255);
$t45 = $l5 + 4; $t46 = $l10; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l5; $t48 = $l2; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
C3959::f3959(($l1 + 360) & 0xFFFFFFFF, $l5);
$l1 = 20;
break 3;
} while (false);
$t49 = $l1 + 548; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = C4278::f4278($l2, unpack('V', $__astroCompiler_M, $t49)[1]);
C3540::f3540($l4, $l1, $t50);
$t51 = $l4 + 4; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l5 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l4; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$l1 = ord($__astroCompiler_M[$t52]);
break 2;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t53 = $l0; $t54 = $l1; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255);
$t55 = $l0 + 4; $t56 = $l5; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
