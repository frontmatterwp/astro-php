<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6935 {
public static function f6935($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 0;
$t0 = 0 + 1161072; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$t1 = $l2 + 40; $t2 = unpack('P', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
$t3 = 0 + 1161064; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l2 + 32; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$l4 = 0;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C6937::f6937(($l2 + 24) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 24; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) !== 1);
if ($t7) { break 2; }
$t8 = $l2 + 28; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l2 + 48; $t10 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1 + 24; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('V', $__astroCompiler_M, $t11)[1];
C6938::f6938($l1);
$t12 = $l1 + 24; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l7 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = C6873::f6873(($l2 + 32) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF);
$t14 = $t13;
if ($t14) { break 3; }
do {
do {
do {
do {
do {
do {
$l8 = ((((((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 4294967295 : $l5) + 4294967196) & 0xFFFFFFFF;
$t15 = ($l8 > 21);
if ($t15) { break 1; }
$t16 = ((((1 << ($l8 & 31)) & 0xFFFFFFFF) & 2523689) === 0);
if ($t16) { break 1; }
$t17 = ($l5 + 4294967179) & 0xFFFFFFFF;
if ($t17 === 0) { break 2; } elseif ($t17 === 1) { break 3; } else { break 5; }
} while (false);
$t18 = $l1 + 28; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l5 = unpack('V', $__astroCompiler_M, $t18)[1];
C6939::f6939(($l2 + 16) & 0xFFFFFFFF, $l1, $l6, $l7);
$t19 = $l2 + 16; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 52; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l2 + 72; $t23 = 10; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2 + 64; $t25 = 10; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 60; $t27 = 1161884; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 68; $t29 = ($l2 + 52) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
C6940::f6940(($l2 + 76) & 0xFFFFFFFF, 1074893, ($l2 + 60) & 0xFFFFFFFF);
$t30 = C6881::f6881(($l2 + 76) & 0xFFFFFFFF);
$t31 = C6877::f6877($t30, ($l5 + $l6) & 0xFFFFFFFF, ($l5 + $l7) & 0xFFFFFFFF);
$l5 = $t31;
C6867::f6867(($l2 + 60) & 0xFFFFFFFF, 1161404, 8, 1161892, 2);
$t32 = $l2 + 92; $t33 = 278; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 88; $t35 = ($l2 + 60) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
C6940::f6940(($l2 + 76) & 0xFFFFFFFF, 1050522, ($l2 + 88) & 0xFFFFFFFF);
C20::f20(($l2 + 60) & 0xFFFFFFFF);
$t36 = C7058::f7058($l5, ($l2 + 76) & 0xFFFFFFFF);
$l5 = $t36;
break 9;
} while (false);
$t37 = C6873::f6873(($l2 + 32) & 0xFFFFFFFF, 1161388);
$t38 = ($t37 === 0);
if ($t38) { break 2; }
$t39 = $l1 + 28; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l5 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = C6941::f6941(($l5 + $l6) & 0xFFFFFFFF, ($l5 + $l7) & 0xFFFFFFFF);
$l5 = $t40;
break 8;
} while (false);
$t41 = C6873::f6873(($l2 + 32) & 0xFFFFFFFF, 1161392);
$t42 = $t41;
if ($t42) { break 3; }
$l3 = 1;
} while (false);
$l4 = 1;
} while (false);
$t43 = C6942::f6942(($l2 + 32) & 0xFFFFFFFF, $l5);
continue 2;
} while (false);
break;
}
$t44 = $l1 + 28; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l5 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = C6941::f6941(($l5 + $l6) & 0xFFFFFFFF, ($l5 + $l7) & 0xFFFFFFFF);
$l5 = $t45;
break 3;
} while (false);
$t46 = $l0 + 2; $t47 = $l3; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
$t48 = $l0 + 1; $t49 = $l4; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255);
$t50 = $l0; $t51 = 0; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255);
break 3;
} while (false);
$t52 = $l1 + 28; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l5 = unpack('V', $__astroCompiler_M, $t52)[1];
C6939::f6939(($l2 + 8) & 0xFFFFFFFF, $l1, $l6, $l7);
$t53 = $l2 + 8; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l2 + 88; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = $l2 + 72; $t57 = 10; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l2 + 64; $t59 = 10; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l2 + 60; $t61 = 1161884; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l2 + 68; $t63 = ($l2 + 88) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
C6940::f6940(($l2 + 76) & 0xFFFFFFFF, 1074921, ($l2 + 60) & 0xFFFFFFFF);
$t64 = C6881::f6881(($l2 + 76) & 0xFFFFFFFF);
$t65 = C6877::f6877($t64, ($l5 + $l6) & 0xFFFFFFFF, ($l5 + $l7) & 0xFFFFFFFF);
$t66 = C6882::f6882($t65, 1162026, 25);
$l5 = $t66;
} while (false);
$t67 = $l0; $t68 = 1; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255);
$t69 = $l0 + 4; $t70 = $l5; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
} while (false);
C6943::f6943(($l2 + 32) & 0xFFFFFFFF);
C292::f292($l1);
$__astroCompiler_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
