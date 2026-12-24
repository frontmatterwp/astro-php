<?php
namespace AstroPHP\Internal\Generated;
final class C1638 {
public static function f1638($l0, $l1, $l2, $l3, $l4) {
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
C1636::f1636(($l5 + 48) & 0xFFFFFFFF, 4, (($l3 > $l2)) ? $l3 : $l2, $l4);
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
$t21 = $l5 + 24; $t22 = 34359738372; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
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
$l14 = ((unpack('P', $__astroPHP_M, $t27)[1]) ^ -1) & -9187201950435737472;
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
$l14 = $l14;
$t28 = ($l14 === 0);
if ($t28) { break 1; }
$l6 = $l2;
$l2 = $l3;
$l14 = $l14;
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
$l14 = (unpack('P', $__astroPHP_M, $t29)[1]) & -9187201950435737472;
$t30 = ($l14 === -9187201950435737472);
if ($t30) { continue 1; }
break;
}
$l6 = $l2;
$l2 = $l4;
$l14 = $l14 ^ -9187201950435737472;
} while (false);
$l4 = $l6;
$t31 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l6 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l5 + 16; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = (unpack('V', $__astroPHP_M, $t32)[1]); if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = C1796::f1796(unpack('V', $__astroPHP_M, $t33)[1]);
$l9 = $t34;
do {
do {
$t35 = $l5 + 32; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l3 = unpack('V', $__astroPHP_M, $t35)[1];
$l14 = $l14;
$l2 = $l2;
$l10 = (((((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31)) + $l2) & 0xFFFFFFFF;
$t36 = (((($l6 - (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l6 = __mul32((($l9 + (unpack('V', $__astroPHP_M, $t36)[1])) & 0xFFFFFFFF), 2480367069);
$l9 = (__rotl32($l6, 15)) ^ $l6;
$t37 = $l5 + 36; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l6 = unpack('V', $__astroPHP_M, $t37)[1];
$l11 = $l9 & $l6;
$t38 = (($l3 + $l11) & 0xFFFFFFFF); if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$l15 = (unpack('P', $__astroPHP_M, $t38)[1]) & -9187201950435737472;
$t39 = ($l15 === 0);
if ($t39) { break 1; }
$l11 = $l11;
$l15 = $l15;
break 2;
} while (false);
$l12 = 8;
$l13 = $l11;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l12 = $l12;
$l13 = (($l13 + $l12) & 0xFFFFFFFF) & $l6;
$l11 = $l13;
$t40 = (($l3 + $l13) & 0xFFFFFFFF); if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$l16 = (unpack('P', $__astroPHP_M, $t40)[1]) & -9187201950435737472;
$l15 = $l16;
$l12 = ($l12 + 8) & 0xFFFFFFFF;
$l13 = $l13;
$t41 = ($l16 === 0);
if ($t41) { continue 1; }
break;
}
} while (false);
$l16 = __add64($l14, -1);
$l11 = ((((((__ctz64($l15)) & 0xFFFFFFFF)) >> (3 & 31)) + $l11) & 0xFFFFFFFF) & $l6;
$l6 = $l11;
do {
$t42 = (($l3 + $l11) & 0xFFFFFFFF); if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$t43 = (__s32((__s8_32(ord($__astroPHP_M[$t42])))) < __s32(0));
if ($t43) { break 1; }
$t44 = $l3; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$l6 = (((__ctz64(((unpack('P', $__astroPHP_M, $t44)[1]) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
} while (false);
$t45 = $l5 + 36; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l11 = unpack('V', $__astroPHP_M, $t45)[1];
$l6 = $l6;
$t46 = ($l3 + $l6) & 0xFFFFFFFF;
$l3 = $l9 >> (25 & 31);
$t47 = $t46; $t48 = $l3; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255);
$t49 = $l5 + 32; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = (((((unpack('V', $__astroPHP_M, $t49)[1]) + ($l11 & (($l6 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t51 = $l3; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255);
$t52 = $l5 + 32; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = $l1; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = (((unpack('V', $__astroPHP_M, $t53)[1]) + ((($l10 ^ 4294967295) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = (((unpack('V', $__astroPHP_M, $t52)[1]) + ((($l6 ^ 4294967295) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t56 = unpack('V', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$l14 = $l16 & $l14;
$l3 = $l2;
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l6 = $l8;
$l2 = $l4;
$t57 = $l8;
if ($t57) { continue 1; }
break;
}
} while (false);
$t58 = $l1 + 12; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l3 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = $l5 + 44; $t60 = $l3; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l5 + 40; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l5 + 40; $t63 = ((unpack('V', $__astroPHP_M, $t61)[1]) - $l3) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
C1778::f1778($l1, $l7, 4);
$t64 = $l5 + 36; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l3 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = ($l3 === 0);
if ($t65) { break 5; }
$t66 = $l5 + 24; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l14 = __mul64((unpack('V', $__astroPHP_M, $t66)[1]), ((($l3 + 1) & 0xFFFFFFFF)));
$t67 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
if ($t67) { break 3; }
$t68 = $l5 + 28; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l6 = unpack('V', $__astroPHP_M, $t68)[1];
$l2 = ($l14 & 0xFFFFFFFF);
$l4 = ((($l6 + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t69 = ($l4 < $l2);
if ($t69) { break 3; }
do {
$l3 = ($l3 + 9) & 0xFFFFFFFF;
$l8 = $l4 & ((0 - $l6) & 0xFFFFFFFF);
$l1 = ($l3 + $l8) & 0xFFFFFFFF;
$t70 = ($l1 >= $l3);
if ($t70) { break 1; }
$l4 = 0;
break 5;
} while (false);
$l4 = 0;
$t71 = ($l1 > ((2147483648 - $l6) & 0xFFFFFFFF));
if ($t71) { break 4; }
$l3 = $l8;
$l2 = $l1;
$l4 = $l6;
break 4;
} while (false);
C1847::f1847($l5, $l4);
$t72 = $l5 + 4; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l3 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l5; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l6 = unpack('V', $__astroPHP_M, $t73)[1];
break 5;
} while (false);
C1637::f1637($l1, ($l5 + 16) & 0xFFFFFFFF, 1116672, 4);
$l6 = 4294967295;
break 4;
} while (false);
$l4 = 0;
} while (false);
$l6 = $l4;
$l3 = $l3;
$l2 = $l2;
$t74 = ($l2 === 0);
if ($t74) { break 1; }
$t75 = $l5 + 32; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
C84::f84(((unpack('V', $__astroPHP_M, $t75)[1]) - $l3) & 0xFFFFFFFF, $l2, $l6);
} while (false);
$l6 = 4294967295;
} while (false);
$t76 = $l0 + 4; $t77 = $l3; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l0; $t79 = $l6; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
