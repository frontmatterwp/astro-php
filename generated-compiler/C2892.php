<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2892 {
public static function f2892($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
do {
$t0 = $l1 + 100; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) === 1);
if ($t2) { break 1; }
$l1 = 255;
$l6 = 0;
break 2;
} while (false);
$t3 = $l1 + 88; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('V', $__astroCompiler_M, $t3)[1];
$l6 = 0;
$t4 = $l5 + 60; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$l1 = 255;
$t6 = $l5 + 56; $t7 = 255; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
do {
do {
do {
$t8 = C1974::f1974($l2);
$l2 = $t8;
$t9 = $l2; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) + 4294967248) & 0xFFFFFFFF;
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 2; } elseif ($t10 === 2) { break 4; } else { break 1; }
} while (false);
$t11 = $l2 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l8 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l8 + 8; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) !== 9);
if ($t13) { break 3; }
$t14 = $l4 + 352; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l1 = unpack('V', $__astroCompiler_M, $t14)[1];
C2616::f2616(($l5 + 40) & 0xFFFFFFFF, ($l8 + 16) & 0xFFFFFFFF, $l1);
$t15 = $l5 + 44; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l5 + 60; $t17 = unpack('V', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l5 + 40; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = $l5 + 56; $t20 = ord($__astroCompiler_M[$t18]); if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
C2616::f2616(($l5 + 32) & 0xFFFFFFFF, ($l8 + 8) & 0xFFFFFFFF, $l1);
$l1 = 0;
$l6 = 1;
$t21 = $l5 + 36; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l9 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l5 + 32; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$l10 = ord($__astroCompiler_M[$t22]);
break 2;
} while (false);
$t23 = $l2 + 4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l8 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l8 + 8; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ((ord($__astroCompiler_M[$t24])) !== 9);
if ($t25) { break 2; }
$t26 = $l8 + 24; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l6 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l8 + 28; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l1 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l4 + 352; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
C2616::f2616(($l5 + 48) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t28)[1]);
$t29 = $l5 + 52; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l9 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l5 + 48; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$l10 = ord($__astroCompiler_M[$t30]);
} while (false);
$l8 = (int)(($l3 !== 0));
$t31 = $l5 + 67; $t32 = $l8; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
$t33 = $l5 + 72; $t34 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l5 + 68; $t36 = $l6; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l5 + 76; $t38 = $l8; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255);
C2893::f2893(($l5 + 80) & 0xFFFFFFFF, $l7, ($l5 + 68) & 0xFFFFFFFF);
$t39 = $l5 + 120; $t40 = $l4; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l5 + 116; $t42 = $l1; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l5 + 112; $t44 = $l6; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l5 + 104; $t46 = $l9; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l5 + 100; $t48 = $l10; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255);
$t49 = $l5 + 108; $t50 = ($l5 + 67) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l5 + 124; $t52 = ($l5 + 56) & 0xFFFFFFFF; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = C1121::f1121(($l5 + 80) & 0xFFFFFFFF, ($l5 + 100) & 0xFFFFFFFF);
C1075::f1075(($l5 + 24) & 0xFFFFFFFF, ($t53 + 8) & 0xFFFFFFFF, $l4);
$t54 = $l5 + 28; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l1 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l5 + 56; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$t56 = $l4 + 352; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
C1137::f1137(($l5 + 128) & 0xFFFFFFFF, (((int)(((ord($__astroCompiler_M[$t55])) !== 255))) + $l8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t56)[1]);
do {
$t57 = $l5 + 56; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$l6 = ord($__astroCompiler_M[$t57]);
$t58 = ($l6 === 255);
if ($t58) { break 1; }
$t59 = $l5 + 60; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
C2734::f2734(($l5 + 128) & 0xFFFFFFFF, $l6, unpack('V', $__astroCompiler_M, $t59)[1]);
} while (false);
do {
$t60 = ($l3 === 0);
if ($t60) { break 1; }
$t61 = $l4 + 352; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
C2616::f2616(($l5 + 16) & 0xFFFFFFFF, $l3, unpack('V', $__astroCompiler_M, $t61)[1]);
$t62 = $l5 + 16; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$t63 = $l5 + 20; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
C2734::f2734(($l5 + 128) & 0xFFFFFFFF, ord($__astroCompiler_M[$t62]), unpack('V', $__astroCompiler_M, $t63)[1]);
} while (false);
$t64 = $l4 + 352; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l6 = unpack('V', $__astroCompiler_M, $t64)[1];
C6306::f6306(($l5 + 8) & 0xFFFFFFFF, $l2);
$t65 = $l5 + 8; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l5 + 12; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
C1096::f1096($l5, $l6, unpack('V', $__astroCompiler_M, $t65)[1], unpack('V', $__astroCompiler_M, $t66)[1], 7, $l1, ($l5 + 128) & 0xFFFFFFFF);
$t67 = $l5 + 4; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l6 = unpack('V', $__astroCompiler_M, $t67)[1];
$l1 = 15;
} while (false);
$t68 = $l0 + 4; $t69 = $l6; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l0; $t71 = $l1; if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255);
$__astroCompiler_G0 = ($l5 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
