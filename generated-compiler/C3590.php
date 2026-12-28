<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3590 {
public static function f3590($l0, $l1) {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
$t0 = C4378::f4378($l1);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
C4379::f4379(($l2 + 40) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 44; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 40; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l5 = ord($__astroCompiler_M[$t4]);
$t5 = $l1 + 553; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = (((ord($__astroCompiler_M[$t5])) & 32) === 0);
if ($t6) { break 2; }
break 3;
} while (false);
C4380::f4380(($l2 + 8) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l1 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l5 = ord($__astroCompiler_M[$t8]);
break 3;
} while (false);
$t9 = $l1 + 297; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = (ord($__astroCompiler_M[$t9])) & 1;
if ($t10) { break 1; }
$t11 = C3601::f3601($l1, 19);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$t13 = $l1 + 553; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l6 = ord($__astroCompiler_M[$t13]);
$t14 = $l1 + 553; $t15 = $l6 | 32; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
C3590::f3590(($l2 + 32) & 0xFFFFFFFF, $l1);
$t16 = $l2 + 36; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l7 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l2 + 32; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l8 = ord($__astroCompiler_M[$t17]);
$t18 = $l1 + 553; $t19 = $l6; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
$t20 = $l1 + 288; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$l15 = unpack('P', $__astroCompiler_M, $t20)[1];
C3552::f3552($l1, 126);
$t21 = $l1 + 553; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l6 = ord($__astroCompiler_M[$t21]);
$t22 = $l1 + 553; $t23 = $l6 & 223; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
C3590::f3590(($l2 + 24) & 0xFFFFFFFF, $l1);
$t24 = $l2 + 28; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l9 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l2 + 24; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l10 = ord($__astroCompiler_M[$t25]);
$t26 = $l1 + 553; $t27 = $l6; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
C4025::f4025($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
$t28 = $l1 + 553; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$l6 = ord($__astroCompiler_M[$t28]);
$t29 = $l1 + 553; $t30 = $l6 & 223; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
C3590::f3590(($l2 + 16) & 0xFFFFFFFF, $l1);
$t31 = $l2 + 20; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l11 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l2 + 16; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$l12 = ord($__astroCompiler_M[$t32]);
$t33 = $l1 + 553; $t34 = $l6; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
$t35 = $l1 + 548; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l13 = unpack('V', $__astroCompiler_M, $t35)[1];
do {
do {
do {
$t36 = $l1 + 544; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l14 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l14 + 8; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l6 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l6 + 16; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l1 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = ($l1 < 48);
if ($t39) { break 1; }
$l1 = (($l1 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t40 = $l6; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = ($l1 < (unpack('V', $__astroCompiler_M, $t40)[1]));
if ($t41) { break 1; }
$t42 = $l6 + 16; $t43 = $l1; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
break 2;
} while (false);
$t44 = C7214::f7214($l14, 4, 48);
$l1 = $t44;
$t45 = ($l1 === 0);
if ($t45) { break 2; }
} while (false);
$t46 = $l1 + 40; $t47 = 4294967295; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l1 + 36; $t49 = $l11; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 32; $t51 = $l12; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255);
$t52 = $l1 + 28; $t53 = $l9; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 24; $t55 = $l10; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255);
$t56 = $l1 + 20; $t57 = $l7; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 16; $t59 = $l8; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255);
$t60 = $l1 + 12; $t61 = $l4; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l1 + 8; $t63 = $l5; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255);
$t64 = $l1 + 4; $t65 = $l13; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l1; $t67 = $l3; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$l5 = 15;
break 3;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = $l4;
} while (false);
$t68 = $l0; $t69 = $l5; if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255);
$t70 = $l0 + 4; $t71 = $l1; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
