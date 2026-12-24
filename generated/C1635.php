<?php
namespace AstroPHP\Internal\Generated;
final class C1635 {
public static function f1635($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l5 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 12; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l5 + 16; $t4 = ($l5 + 12) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
do {
do {
do {
do {
do {
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t5 = ($l3 < $l6);
if ($t5) { break 1; }
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l2 = unpack('V', $__astroPHP_M, $t6)[1];
$l2 = (($l2 < 8)) ? $l2 : (__mul32(((($l2 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7));
$t7 = ($l3 <= ($l2 >> (1 & 31)));
if ($t7) { break 2; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
C1636::f1636(($l5 + 48) & 0xFFFFFFFF, 8, (($l3 > $l2)) ? $l3 : $l2, $l4);
$t8 = $l5 + 56; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l5 + 52; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l2 = unpack('V', $__astroPHP_M, $t9)[1];
do {
$t10 = $l5 + 48; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l4 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l4;
if ($t11) { break 1; }
$l3 = $l3;
$l6 = $l2;
break 7;
} while (false);
$t12 = $l5 + 60; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l5 + 44; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l5 + 40; $t16 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l5 + 36; $t18 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l5 + 32; $t20 = $l4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l5 + 24; $t22 = 34359738376; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l5 + 20; $t24 = ($l1 + 16) & 0xFFFFFFFF; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$l7 = ($l5 + 32) & 0xFFFFFFFF;
do {
$t25 = ($l6 === 0);
if ($t25) { break 1; }
$t26 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l2 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l2; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$l13 = ((unpack('P', $__astroPHP_M, $t27)[1]) ^ -1) & -9187201950435737472;
$l3 = 0;
$l6 = $l6;
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$l8 = $l6;
$l3 = $l3;
do {
do {
$l13 = $l13;
$t28 = ($l13 === 0);
if ($t28) { break 1; }
$l6 = $l2;
$l3 = $l3;
$l13 = $l13;
break 2;
} while (false);
$l3 = $l3;
$l6 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = ($l3 + 8) & 0xFFFFFFFF;
$l3 = $l4;
$l2 = ($l6 + 8) & 0xFFFFFFFF;
$l6 = $l2;
$t29 = $l2; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$l13 = (unpack('P', $__astroPHP_M, $t29)[1]) & -9187201950435737472;
$t30 = ($l13 === -9187201950435737472);
if ($t30) { continue 1; }
break;
}
$l6 = $l2;
$l3 = $l4;
$l13 = $l13 ^ -9187201950435737472;
} while (false);
$l2 = $l6;
$t31 = $l5 + 16; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = (unpack('V', $__astroPHP_M, $t31)[1]); if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l13 = $l13;
$l4 = $l3;
$l9 = (((((__ctz64($l13)) & 0xFFFFFFFF)) >> (3 & 31)) + $l4) & 0xFFFFFFFF;
$t34 = C271::f271(unpack('V', $__astroPHP_M, $t32)[1], ((((unpack('V', $__astroPHP_M, $t33)[1]) - (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF);
$l14 = $t34;
do {
do {
$t35 = $l5 + 32; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l3 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l5 + 36; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l6 = unpack('V', $__astroPHP_M, $t36)[1];
$l10 = $l6 & (($l14 & 0xFFFFFFFF));
$t37 = (($l3 + $l10) & 0xFFFFFFFF); if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$l15 = (unpack('P', $__astroPHP_M, $t37)[1]) & -9187201950435737472;
$t38 = ($l15 === 0);
if ($t38) { break 1; }
$l10 = $l10;
$l15 = $l15;
break 2;
} while (false);
$l11 = 8;
$l12 = $l10;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l11;
$l12 = (($l12 + $l11) & 0xFFFFFFFF) & $l6;
$l10 = $l12;
$t39 = (($l3 + $l12) & 0xFFFFFFFF); if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$l16 = (unpack('P', $__astroPHP_M, $t39)[1]) & -9187201950435737472;
$l15 = $l16;
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$l12 = $l12;
$t40 = ($l16 === 0);
if ($t40) { continue 1; }
break;
}
} while (false);
$l16 = __add64($l13, -1);
$l10 = ((((((__ctz64($l15)) & 0xFFFFFFFF)) >> (3 & 31)) + $l10) & 0xFFFFFFFF) & $l6;
$l6 = $l10;
do {
$t41 = (($l3 + $l10) & 0xFFFFFFFF); if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$t42 = (__s32((__s8_32(ord($__astroPHP_M[$t41])))) < __s32(0));
if ($t42) { break 1; }
$t43 = $l3; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$l6 = (((__ctz64(((unpack('P', $__astroPHP_M, $t43)[1]) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
} while (false);
$t44 = $l5 + 36; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l10 = unpack('V', $__astroPHP_M, $t44)[1];
$l6 = $l6;
$t45 = ($l3 + $l6) & 0xFFFFFFFF;
$l3 = ((__shru64($l14, 25)) & 0xFFFFFFFF);
$t46 = $t45; $t47 = $l3; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
$t48 = $l5 + 32; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = (((((unpack('V', $__astroPHP_M, $t48)[1]) + ($l10 & (($l6 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t50 = $l3; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255);
$t51 = $l5 + 32; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = $l1; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = (((unpack('V', $__astroPHP_M, $t52)[1]) + ((($l9 ^ 4294967295) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = (((unpack('V', $__astroPHP_M, $t51)[1]) + ((($l6 ^ 4294967295) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$l13 = $l16 & $l13;
$l3 = $l4;
$l4 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l6 = $l4;
$l2 = $l2;
$t56 = $l4;
if ($t56) { continue 1; }
break;
}
} while (false);
$t57 = $l1 + 12; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l3 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l5 + 44; $t59 = $l3; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l5 + 40; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l5 + 40; $t62 = ((unpack('V', $__astroPHP_M, $t60)[1]) - $l3) & 0xFFFFFFFF; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
C1778::f1778($l1, $l7, 4);
$t63 = $l5 + 36; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l3 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = ($l3 === 0);
if ($t64) { break 5; }
$t65 = $l5 + 24; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l13 = __mul64((unpack('V', $__astroPHP_M, $t65)[1]), ((($l3 + 1) & 0xFFFFFFFF)));
$t66 = ((__shru64($l13, 32)) & 0xFFFFFFFF);
if ($t66) { break 3; }
$t67 = $l5 + 28; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l6 = unpack('V', $__astroPHP_M, $t67)[1];
$l2 = ($l13 & 0xFFFFFFFF);
$l4 = ((($l6 + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t68 = ($l4 < $l2);
if ($t68) { break 3; }
do {
$l3 = ($l3 + 9) & 0xFFFFFFFF;
$l8 = $l4 & ((0 - $l6) & 0xFFFFFFFF);
$l1 = ($l3 + $l8) & 0xFFFFFFFF;
$t69 = ($l1 >= $l3);
if ($t69) { break 1; }
$l4 = 0;
break 5;
} while (false);
$l4 = 0;
$t70 = ($l1 > ((2147483648 - $l6) & 0xFFFFFFFF));
if ($t70) { break 4; }
$l3 = $l8;
$l2 = $l1;
$l4 = $l6;
break 4;
} while (false);
C1847::f1847($l5, $l4);
$t71 = $l5 + 4; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l3 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = $l5; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l6 = unpack('V', $__astroPHP_M, $t72)[1];
break 5;
} while (false);
C1637::f1637($l1, ($l5 + 16) & 0xFFFFFFFF, 1116648, 8);
$l6 = 4294967295;
break 4;
} while (false);
$l4 = 0;
} while (false);
$l6 = $l4;
$l3 = $l3;
$l2 = $l2;
$t73 = ($l2 === 0);
if ($t73) { break 1; }
$t74 = $l5 + 32; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
C84::f84(((unpack('V', $__astroPHP_M, $t74)[1]) - $l3) & 0xFFFFFFFF, $l2, $l6);
} while (false);
$l6 = 4294967295;
} while (false);
$t75 = $l0 + 4; $t76 = $l3; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l0; $t78 = $l6; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
