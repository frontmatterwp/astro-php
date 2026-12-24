<?php
namespace AstroPHP\Internal\Generated;
final class C709 {
public static function f709($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 12; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l5 = ($l1 + 16) & 0xFFFFFFFF;
$t2 = C1641::f1641($l5, ($l4 + 12) & 0xFFFFFFFF);
$l14 = $t2;
do {
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = unpack('V', $__astroPHP_M, $t3)[1];
if ($t4) { break 1; }
C274::f274($l4, $l1, 1, $l5, 1);
} while (false);
$l15 = __shru64($l14, 25);
$l16 = __mul64(($l15 & 127), 72340172838076673);
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
$l5 = $l7 & (($l14 & 0xFFFFFFFF));
$l8 = 0;
$l9 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l9;
$l9 = $l8;
$l11 = $l12;
do {
$l5 = $l5;
$t7 = (($l6 + $l5) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l17 = unpack('P', $__astroPHP_M, $t7)[1];
$l14 = $l17 ^ $l16;
$l14 = (($l14 ^ -1) & (__add64($l14, -72340172838076673))) & -9187201950435737472;
$t8 = ($l14 === 0);
if ($t8) { break 1; }
$l14 = $l14;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l14 = $l14;
$l13 = ((((((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31)) + $l5) & 0xFFFFFFFF) & $l7;
$l12 = $l13;
$l8 = 0;
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = C1727::f1727(($l4 + 12) & 0xFFFFFFFF, ((((unpack('V', $__astroPHP_M, $t9)[1]) + (__mul32(((0 - $l13) & 0xFFFFFFFF), 36))) & 0xFFFFFFFF) + 4294967260) & 0xFFFFFFFF);
$t11 = $t10;
if ($t11) { break 4; }
$l18 = (__add64($l14, -1)) & $l14;
$l14 = $l18;
$t12 = (((int)(($l18 === 0))) === 0);
if ($t12) { continue 1; }
break;
}
} while (false);
do {
do {
$t13 = ($l9 === 0);
if ($t13) { break 1; }
$l12 = $l11;
$l8 = 1;
break 2;
} while (false);
$l14 = $l17 & -9187201950435737472;
$l12 = ((((((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31)) + $l5) & 0xFFFFFFFF) & $l7;
$l8 = (int)(($l14 !== 0));
} while (false);
$l12 = $l12;
do {
do {
$l8 = $l8;
$t14 = ($l8 === 0);
if ($t14) { break 1; }
$t15 = ((($l17 & ($l17 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t15) { break 2; }
} while (false);
$l9 = ($l10 + 8) & 0xFFFFFFFF;
$l5 = (($l9 + $l5) & 0xFFFFFFFF) & $l7;
$l12 = $l12;
$l8 = $l8;
$l9 = $l9;
continue 2;
} while (false);
break;
}
do {
do {
$t16 = (($l6 + $l12) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = (__s32((__s8_32(ord($__astroPHP_M[$t16])))) >= __s32(0));
if ($t17) { break 1; }
$l12 = $l12;
break 2;
} while (false);
$t18 = $l6; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l12 = (((__ctz64(((unpack('P', $__astroPHP_M, $t18)[1]) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
} while (false);
$l8 = 1;
} while (false);
$l5 = $l12;
$t19 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l7 = unpack('V', $__astroPHP_M, $t19)[1];
$l12 = $l8;
$l5 = ($l12) ? $l5 : (($l7 + (__mul32(((0 - $l5) & 0xFFFFFFFF), 36))) & 0xFFFFFFFF);
do {
do {
$t20 = ($l12 === 0);
if ($t20) { break 1; }
$l12 = ($l7 + $l5) & 0xFFFFFFFF;
$t21 = $l12; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l8 = ord($__astroPHP_M[$t21]);
$l9 = (($l15 & 0xFFFFFFFF)) & 127;
$t22 = $l12; $t23 = $l9; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
$t24 = $l1 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = (((($l7 + ((unpack('V', $__astroPHP_M, $t24)[1]) & (($l5 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t26 = $l9; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
$t27 = $l0 + 28; $t28 = 255; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
$t29 = $l1 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 12; $t31 = ((unpack('V', $__astroPHP_M, $t29)[1]) + 1) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l1 + 8; $t34 = ((unpack('V', $__astroPHP_M, $t32)[1]) - ($l8 & 1)) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l1 = ($l7 + (__mul32(((0 - $l5) & 0xFFFFFFFF), 36))) & 0xFFFFFFFF;
$t35 = (($l1 + 4294967260) & 0xFFFFFFFF); $t36 = $l2; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$l1 = ($l1 + 4294967264) & 0xFFFFFFFF;
$t37 = $l3; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l1; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l3 + 8; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$t41 = $l1 + 8; $t42 = unpack('P', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l3 + 16; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$t44 = $l1 + 16; $t45 = unpack('P', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
$t46 = $l3 + 24; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$t47 = $l1 + 24; $t48 = unpack('P', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
break 2;
} while (false);
$l1 = ($l5 + 4294967264) & 0xFFFFFFFF;
$t49 = $l1 + 24; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = $l0 + 24; $t51 = unpack('P', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$t52 = $l1 + 16; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$t53 = $l0 + 16; $t54 = unpack('P', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
$t55 = $l1 + 8; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$t56 = $l0 + 8; $t57 = unpack('P', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$t58 = $l1; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$t59 = $l0; $t60 = unpack('P', $__astroPHP_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$t61 = $l3; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
$t62 = $l1; $t63 = unpack('P', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
$t64 = $l3 + 8; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
$t65 = $l1 + 8; $t66 = unpack('P', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
__st64($__astroPHP_M, $t65, $t66);
$t67 = $l3 + 16; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
$t68 = $l1 + 16; $t69 = unpack('P', $__astroPHP_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
$t70 = $l3 + 24; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
$t71 = $l1 + 24; $t72 = unpack('P', $__astroPHP_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
} while (false);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
