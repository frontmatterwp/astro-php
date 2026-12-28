<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4121 {
public static function f4121($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 207; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 288; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l9 = unpack('P', $__astroCompiler_M, $t1)[1];
C3604::f3604($l1);
$t2 = $l1 + 553; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l4 = ord($__astroCompiler_M[$t2]);
$t3 = $l1 + 553; $t4 = ($l4 & 238) | 1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255);
$t5 = $l1 + 288; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$l6 = ($l9 & 0xFFFFFFFF);
C3582::f3582(($l2 + 24) & 0xFFFFFFFF, $l1, 133, 100, $l6, ((__shru64($l9, 32)) & 0xFFFFFFFF));
$t6 = $l1 + 553; $t7 = $l4; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
do {
do {
do {
$t8 = $l2 + 40; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) !== 1);
if ($t9) { break 1; }
$t10 = $l2 + 44; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 548; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = C4161::f4161(1115367, 25, unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t11)[1]);
$l4 = $t12;
break 2;
} while (false);
do {
do {
$t13 = $l2 + 28; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l4 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l4 === 0);
if ($t14) { break 1; }
$t15 = $l1 + 548; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l7 = unpack('V', $__astroCompiler_M, $t15)[1];
C3552::f3552($l1, 133);
do {
$t16 = ($l4 === 1);
if ($t16) { break 1; }
$t17 = $l1 + 544; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C4130::f4130(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t17)[1], $l5, $l7, ($l2 + 24) & 0xFFFFFFFF);
$l4 = 25;
$t18 = $l2 + 20; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l5 = unpack('V', $__astroCompiler_M, $t18)[1];
break 3;
} while (false);
C4037::f4037(($l2 + 8) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, 0);
$l4 = 11;
$t19 = $l2 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('V', $__astroCompiler_M, $t19)[1];
do {
do {
$t20 = $l2 + 8; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$l7 = ord($__astroCompiler_M[$t20]);
$t21 = ($l7 === 11);
if ($t21) { break 1; }
$l4 = 19;
$t22 = ($l7 === 19);
if ($t22) { break 2; }
$l4 = $l7;
break 4;
} while (false);
$t23 = $l5 + 35; $t24 = 1; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$t25 = (($l3 & 1) === 0);
if ($t25) { break 3; }
$t26 = $l5 + 34; $t27 = 1; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
break 3;
} while (false);
$t28 = $l5 + 69; $t29 = 1; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
$t30 = (($l3 & 1) === 0);
if ($t30) { break 2; }
$t31 = $l5 + 68; $t32 = 1; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
break 2;
} while (false);
C3552::f3552($l1, 133);
$t33 = $l1 + 548; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = C4162::f4162($l6, unpack('V', $__astroCompiler_M, $t33)[1]);
$l4 = $t34;
break 2;
} while (false);
do {
$t35 = $l1 + 358; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$t36 = ord($__astroCompiler_M[$t35]);
if ($t36) { break 1; }
$l1 = $l5;
break 3;
} while (false);
$t37 = $l1 + 548; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l3 = unpack('V', $__astroCompiler_M, $t37)[1];
do {
do {
do {
$t38 = $l1 + 544; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l8 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l8 + 8; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l7 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l7 + 16; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l1 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = ($l1 < 20);
if ($t41) { break 1; }
$l1 = (($l1 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t42 = $l7; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = ($l1 < (unpack('V', $__astroCompiler_M, $t42)[1]));
if ($t43) { break 1; }
$t44 = $l7 + 16; $t45 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
break 2;
} while (false);
$t46 = C7214::f7214($l8, 4, 20);
$l1 = $t46;
$t47 = ($l1 === 0);
if ($t47) { break 2; }
} while (false);
$t48 = $l1 + 16; $t49 = 4294967295; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 12; $t51 = $l5; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l1 + 8; $t53 = $l4; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
$t54 = $l1 + 4; $t55 = $l3; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l1; $t57 = $l6; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$l4 = 24;
break 3;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3540::f3540($l2, $l1, $l4);
$t58 = $l2 + 4; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l1 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l2; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$l4 = ord($__astroCompiler_M[$t59]);
} while (false);
$t60 = $l0; $t61 = $l4; if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255);
$t62 = $l0 + 4; $t63 = $l1; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
