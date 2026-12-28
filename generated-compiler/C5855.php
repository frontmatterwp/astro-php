<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5855 {
public static function f5855($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 20; $t1 = 4294967295; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 104; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 220; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 224; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l2 + 44; $t6 = ($l1 + 204) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 40; $t8 = $l5; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 36; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 32; $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$l4 = ($l0 + 16) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5839::f5839(($l2 + 8) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
do {
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l3 = ord($__astroCompiler_M[$t13]);
$t14 = ($l3 === 57);
if ($t14) { break 1; }
$t15 = ($l3 === 255);
if ($t15) { break 3; }
do {
do {
$t16 = ($l3 === 0);
if ($t16) { break 1; }
$t17 = ($l3 === 68);
if ($t17) { break 2; }
$t18 = ($l3 === 80);
if ($t18) { break 2; }
$t19 = (((($l3 + 4294967250) & 0xFFFFFFFF) & 255) >= 5);
if ($t19) { continue 4; }
$t20 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = unpack('V', $__astroCompiler_M, $t20)[1];
if ($t21) { continue 4; }
break 5;
} while (false);
do {
$t22 = $l0 + 16; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l3 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = ($l3 === 0);
if ($t23) { break 1; }
do {
$t24 = $l2 + 20; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = ((unpack('V', $__astroCompiler_M, $t24)[1]) !== 4294967295);
if ($t25) { break 1; }
C5843::f5843(($l2 + 20) & 0xFFFFFFFF, $l1);
$t26 = $l4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l3 = unpack('V', $__astroCompiler_M, $t26)[1];
} while (false);
$t27 = $l0 + 20; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l2 + 24; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l4 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l2 + 28; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
C5397::f5397($l2, $l3, unpack('V', $__astroCompiler_M, $t27)[1], $l4, ($l4 + (((unpack('V', $__astroCompiler_M, $t29)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 2);
$t30 = $l2; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l2 + 4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l0 + 8; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 12; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = C5815::f5815(unpack('V', $__astroCompiler_M, $t30)[1], unpack('V', $__astroCompiler_M, $t31)[1], unpack('V', $__astroCompiler_M, $t32)[1], unpack('V', $__astroCompiler_M, $t33)[1]);
C5648::f5648($l1, $t34);
break 5;
} while (false);
$t35 = $l0; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 4; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = C5812::f5812(unpack('V', $__astroCompiler_M, $t35)[1], unpack('V', $__astroCompiler_M, $t36)[1]);
C5648::f5648($l1, $t37);
break 4;
} while (false);
do {
$t38 = $l4; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = ((unpack('V', $__astroCompiler_M, $t38)[1]) === 0);
if ($t39) { break 1; }
$t40 = $l0 + 8; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 12; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = C5819::f5819(unpack('V', $__astroCompiler_M, $t40)[1], unpack('V', $__astroCompiler_M, $t41)[1]);
C5648::f5648($l1, $t42);
break 4;
} while (false);
$t43 = $l0; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l0 + 4; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = C5812::f5812(unpack('V', $__astroCompiler_M, $t43)[1], unpack('V', $__astroCompiler_M, $t44)[1]);
C5648::f5648($l1, $t45);
break 3;
} while (false);
$t46 = $l2 + 12; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l3 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l4; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = ((unpack('V', $__astroCompiler_M, $t47)[1]) === 0);
if ($t48) { continue 1; }
$t49 = C5662::f5662($l4, ($l3 + 16) & 0xFFFFFFFF);
$t50 = ($t49 === 0);
if ($t50) { continue 1; }
break;
}
do {
$t51 = $l3 + 32; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$l4 = ord($__astroCompiler_M[$t51]);
$t52 = ($l4 > 16);
if ($t52) { break 1; }
$t53 = ((1 << ($l4 & 31)) & 0xFFFFFFFF) & 68496;
if ($t53) { break 2; }
} while (false);
$t54 = $l0 + 12; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l4 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l0 + 8; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l0 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l3 + 12; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l5 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l3 + 8; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l3 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l2 + 52; $t59 = 8; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l2 + 48; $t61 = 1153513; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l2 + 60; $t63 = 10; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l2 + 56; $t65 = ($l2 + 48) & 0xFFFFFFFF; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
C5646::f5646(($l2 + 64) & 0xFFFFFFFF, 1076287, ($l2 + 56) & 0xFFFFFFFF);
$t66 = C6881::f6881(($l2 + 64) & 0xFFFFFFFF);
$l6 = $t66;
C5247::f5247(($l2 + 64) & 0xFFFFFFFF, $l3, $l5, 1151513, 34);
C5247::f5247(($l2 + 88) & 0xFFFFFFFF, $l0, $l4, 1151547, 14);
$t67 = C5308::f5308($l6, ($l2 + 64) & 0xFFFFFFFF);
C5648::f5648($l1, $t67);
} while (false);
C5385::f5385(($l2 + 20) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l2 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
