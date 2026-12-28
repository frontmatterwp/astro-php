<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3978 {
public static function f3978($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C4616::f4616(($l3 + 72) & 0xFFFFFFFF, $l0, $l1, $l2);
$t0 = $l3 + 72; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
$t1 = $l3 + 76; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2) { break 1; }
$t3 = $l3 + 78; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l5 = ord($__astroCompiler_M[$t3]);
$t4 = $l3 + 77; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l6 = ord($__astroCompiler_M[$t4]);
$l7 = ($l4 + 8) & 0xFFFFFFFF;
C6306::f6306(($l3 + 64) & 0xFFFFFFFF, $l7);
$t5 = $l3 + 64; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l3 + 68; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 304; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 308; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C7106::f7106(($l3 + 56) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1], unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1]);
$t9 = $l3 + 60; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l8 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l3 + 56; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l9 = unpack('V', $__astroCompiler_M, $t10)[1];
do {
$t11 = $l0 + 352; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l10 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l0 + 344; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ($l10 !== (unpack('V', $__astroCompiler_M, $t12)[1]));
if ($t13) { break 1; }
C4559::f4559(($l0 + 344) & 0xFFFFFFFF);
} while (false);
$t14 = $l0 + 348; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l11 = ((unpack('V', $__astroCompiler_M, $t14)[1]) + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t15 = $l11 + 4; $t16 = $l8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l11; $t18 = $l9; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 352; $t20 = ($l10 + 1) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
do {
do {
$t21 = $l6 & 1;
if ($t21) { break 1; }
C4617::f4617(($l3 + 96) & 0xFFFFFFFF, $l0, $l2);
$t22 = $l0 + 221; $t23 = $l5; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
$t24 = $l3 + 112; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l3 + 80; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l3 + 120; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l3 + 88; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
break 2;
} while (false);
C4618::f4618(($l3 + 96) & 0xFFFFFFFF, $l0, $l7, $l2);
$t30 = $l0 + 221; $t31 = $l5; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
$t32 = $l0 + 288; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l10 = unpack('V', $__astroCompiler_M, $t32)[1];
C3604::f3604($l0);
C3604::f3604($l0);
C4619::f4619(($l3 + 80) & 0xFFFFFFFF, $l0, $l10, $l2);
} while (false);
do {
$t33 = $l0 + 352; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l2 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = ($l2 === 0);
if ($t34) { break 1; }
$t35 = $l0 + 352; $t36 = ($l2 + 4294967295) & 0xFFFFFFFF; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
do {
$t37 = $l3 + 80; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = ((unpack('V', $__astroCompiler_M, $t37)[1]) !== 1);
if ($t38) { break 1; }
$t39 = $l3 + 88; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l1 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l3 + 84; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l2 = unpack('V', $__astroCompiler_M, $t40)[1];
C6306::f6306(($l3 + 16) & 0xFFFFFFFF, $l7);
$t41 = $l3 + 20; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l4 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l3 + 16; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l10 = unpack('V', $__astroCompiler_M, $t42)[1];
C6306::f6306(($l3 + 8) & 0xFFFFFFFF, $l7);
$t43 = $l3 + 8; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l3 + 12; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = $l0 + 304; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 308; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
C7106::f7106($l3, unpack('V', $__astroCompiler_M, $t43)[1], unpack('V', $__astroCompiler_M, $t44)[1], unpack('V', $__astroCompiler_M, $t45)[1], unpack('V', $__astroCompiler_M, $t46)[1]);
$t47 = $l3; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l3 + 4; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = C4578::f4578($l10, $l4, $l2, $l1, unpack('V', $__astroCompiler_M, $t47)[1], unpack('V', $__astroCompiler_M, $t48)[1]);
$t50 = C3538::f3538($l0, $t49);
$l0 = $t50;
break 4;
} while (false);
$t51 = $l3 + 84; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l2 = unpack('V', $__astroCompiler_M, $t51)[1];
$l10 = ($l2 + 8) & 0xFFFFFFFF;
$t52 = C4579::f4579($l7, $l10);
$t53 = $t52;
if ($t53) { break 2; }
C6306::f6306(($l3 + 48) & 0xFFFFFFFF, $l7);
$t54 = $l3 + 52; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l5 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l3 + 48; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l6 = unpack('V', $__astroCompiler_M, $t55)[1];
C6306::f6306(($l3 + 40) & 0xFFFFFFFF, $l10);
$t56 = $l3 + 44; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l10 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l3 + 40; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l8 = unpack('V', $__astroCompiler_M, $t57)[1];
C6306::f6306(($l3 + 32) & 0xFFFFFFFF, $l7);
$t58 = $l3 + 32; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = $l3 + 36; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = $l0 + 304; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = $l0 + 308; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
C7106::f7106(($l3 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t58)[1], unpack('V', $__astroCompiler_M, $t59)[1], unpack('V', $__astroCompiler_M, $t60)[1], unpack('V', $__astroCompiler_M, $t61)[1]);
$t62 = $l3 + 24; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = $l3 + 28; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = C4578::f4578($l6, $l5, $l8, $l10, unpack('V', $__astroCompiler_M, $t62)[1], unpack('V', $__astroCompiler_M, $t63)[1]);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $t64);
break 2;
} while (false);
$l2 = 0;
$t65 = $l3 + 104; $t66 = 0; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l3 + 96; $t68 = 4; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l0 + 544; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l3 + 108; $t71 = unpack('V', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
} while (false);
$t72 = $l0 + 544; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = $l0 + 548; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = C3667::f3667(unpack('V', $__astroCompiler_M, $t72)[1], $l1, unpack('V', $__astroCompiler_M, $t73)[1], $l4, ($l3 + 96) & 0xFFFFFFFF, $l2);
$l0 = $t74;
} while (false);
$__astroCompiler_G0 = ($l3 + 128) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
