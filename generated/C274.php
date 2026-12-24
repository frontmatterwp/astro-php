<?php
namespace AstroPHP\Internal\Generated;
final class C274 {
public static function f274($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 28; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l5 + 32; $t4 = ($l5 + 28) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
do {
do {
do {
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t5 = ($l3 < $l6);
if ($t5) { break 1; }
do {
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l2 = unpack('V', $__astroPHP_M, $t6)[1];
$l2 = (($l2 < 8)) ? $l2 : (__mul32(((($l2 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7));
$t7 = ($l3 <= ($l2 >> (1 & 31)));
if ($t7) { break 1; }
$l7 = ($l1 + 16) & 0xFFFFFFFF;
do {
do {
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l3 = (($l3 > $l2)) ? $l3 : $l2;
$t8 = ($l3 < 15);
if ($t8) { break 1; }
$t9 = ($l3 > 536870911);
if ($t9) { break 5; }
$l3 = __divu((($l3 << (3 & 31)) & 0xFFFFFFFF), 7);
$l3 = (1 << (((32 - (__clz32((($l3 - ((int)(($l3 !== 0)))) & 0xFFFFFFFF)))) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
break 2;
} while (false);
$l3 = (($l3 < 4)) ? 4 : ((($l3 & 8) + 8) & 0xFFFFFFFF);
} while (false);
C1639::f1639(($l5 + 64) & 0xFFFFFFFF, $l7, 36, 8, $l3, $l4);
$t10 = $l5 + 72; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l5 + 68; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l3 = unpack('V', $__astroPHP_M, $t11)[1];
do {
$t12 = $l5 + 64; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l4;
if ($t13) { break 1; }
$l2 = $l2;
$l3 = $l3;
$l4 = 0;
break 5;
} while (false);
$t14 = $l5 + 76; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l8 = unpack('V', $__astroPHP_M, $t14)[1];
do {
$l9 = ($l3 + 9) & 0xFFFFFFFF;
$t15 = ($l9 === 0);
if ($t15) { break 1; }
__fill($__astroPHP_M, $l4, 255, $l9);
} while (false);
$l2 = $l2;
$l3 = $l3;
$l4 = $l4;
$l8 = $l8;
break 4;
} while (false);
C270::f270($l1, ($l5 + 32) & 0xFFFFFFFF, 1079056, 36);
$l6 = 4294967295;
break 4;
} while (false);
C1847::f1847(($l5 + 8) & 0xFFFFFFFF, $l4);
$t16 = $l5 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l3 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l5 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l6 = unpack('V', $__astroPHP_M, $t17)[1];
break 3;
} while (false);
C1847::f1847(($l5 + 16) & 0xFFFFFFFF, $l4);
$t18 = $l5 + 20; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l2 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l5 + 16; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l3 = unpack('V', $__astroPHP_M, $t19)[1];
$l4 = 0;
} while (false);
$l9 = $l8;
$l8 = $l3;
$l3 = $l2;
do {
$l2 = $l4;
$t20 = $l2;
if ($t20) { break 1; }
$l3 = $l3;
$l6 = $l8;
break 2;
} while (false);
$t21 = $l5 + 60; $t22 = $l9; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l5 + 56; $t24 = $l3; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l5 + 52; $t26 = $l8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l5 + 48; $t28 = $l2; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l5 + 40; $t30 = 34359738404; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l5 + 36; $t32 = $l7; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$l10 = ($l5 + 48) & 0xFFFFFFFF;
do {
$t33 = ($l6 === 0);
if ($t33) { break 1; }
$t34 = $l1; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l2 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l2; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$l14 = ((unpack('P', $__astroPHP_M, $t35)[1]) ^ -1) & -9187201950435737472;
$l3 = 0;
$l6 = $l6;
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$l7 = $l6;
$l3 = $l3;
do {
do {
$l14 = $l14;
$t36 = ($l14 === 0);
if ($t36) { break 1; }
$l6 = $l2;
$l3 = $l3;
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
$t37 = $l2; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$l14 = (unpack('P', $__astroPHP_M, $t37)[1]) & -9187201950435737472;
$t38 = ($l14 === -9187201950435737472);
if ($t38) { continue 1; }
break;
}
$l6 = $l2;
$l3 = $l4;
$l14 = $l14 ^ -9187201950435737472;
} while (false);
$l2 = $l6;
$t39 = $l5 + 32; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = (unpack('V', $__astroPHP_M, $t39)[1]); if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l1; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l14 = $l14;
$l4 = $l3;
$l8 = (((((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31)) + $l4) & 0xFFFFFFFF;
$t42 = C1641::f1641(unpack('V', $__astroPHP_M, $t40)[1], ((((unpack('V', $__astroPHP_M, $t41)[1]) + (__mul32(((0 - $l8) & 0xFFFFFFFF), 36))) & 0xFFFFFFFF) + 4294967260) & 0xFFFFFFFF);
$l15 = $t42;
do {
do {
$t43 = $l5 + 48; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l3 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = $l5 + 52; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l6 = unpack('V', $__astroPHP_M, $t44)[1];
$l9 = ($l15 & 0xFFFFFFFF);
$l11 = $l6 & $l9;
$t45 = (($l3 + $l11) & 0xFFFFFFFF); if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$l15 = (unpack('P', $__astroPHP_M, $t45)[1]) & -9187201950435737472;
$t46 = ($l15 === 0);
if ($t46) { break 1; }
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
$t47 = (($l3 + $l13) & 0xFFFFFFFF); if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$l16 = (unpack('P', $__astroPHP_M, $t47)[1]) & -9187201950435737472;
$l15 = $l16;
$l12 = ($l12 + 8) & 0xFFFFFFFF;
$l13 = $l13;
$t48 = ($l16 === 0);
if ($t48) { continue 1; }
break;
}
} while (false);
$l16 = __add64($l14, -1);
$l11 = ((((((__ctz64($l15)) & 0xFFFFFFFF)) >> (3 & 31)) + $l11) & 0xFFFFFFFF) & $l6;
$l6 = $l11;
do {
$t49 = (($l3 + $l11) & 0xFFFFFFFF); if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$t50 = (__s32((__s8_32(ord($__astroPHP_M[$t49])))) < __s32(0));
if ($t50) { break 1; }
$t51 = $l3; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$l6 = (((__ctz64(((unpack('P', $__astroPHP_M, $t51)[1]) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
} while (false);
$t52 = $l5 + 52; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l11 = unpack('V', $__astroPHP_M, $t52)[1];
$l6 = $l6;
$t53 = ($l3 + $l6) & 0xFFFFFFFF;
$l3 = $l9 >> (25 & 31);
$t54 = $t53; $t55 = $l3; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255);
$t56 = $l5 + 48; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = (((((unpack('V', $__astroPHP_M, $t56)[1]) + ($l11 & (($l6 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t58 = $l3; if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255);
$t59 = $l5 + 48; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l3 = ((unpack('V', $__astroPHP_M, $t59)[1]) + (__mul32(($l6 ^ 4294967295), 36))) & 0xFFFFFFFF;
$t60 = $l1; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l6 = ((unpack('V', $__astroPHP_M, $t60)[1]) + (__mul32(($l8 ^ 4294967295), 36))) & 0xFFFFFFFF;
$t61 = $l6 + 24; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
$t62 = $l3 + 24; $t63 = unpack('P', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
$t64 = $l6 + 32; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = $l3 + 32; $t66 = unpack('V', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l6 + 16; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
$t68 = $l3 + 16; $t69 = unpack('P', $__astroPHP_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
$t70 = $l6 + 8; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
$t71 = $l3 + 8; $t72 = unpack('P', $__astroPHP_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
$t73 = $l6; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$t74 = $l3; $t75 = unpack('P', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$l14 = $l16 & $l14;
$l3 = $l4;
$l4 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l6 = $l4;
$l2 = $l2;
$t76 = $l4;
if ($t76) { continue 1; }
break;
}
} while (false);
$t77 = $l1 + 12; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l3 = unpack('V', $__astroPHP_M, $t77)[1];
$t78 = $l5 + 60; $t79 = $l3; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l5 + 56; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = $l5 + 56; $t82 = ((unpack('V', $__astroPHP_M, $t80)[1]) - $l3) & 0xFFFFFFFF; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
C1778::f1778($l1, $l10, 4);
do {
$t83 = $l5 + 52; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l3 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = ($l3 === 0);
if ($t84) { break 1; }
do {
do {
$t85 = $l5 + 40; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l14 = __mul64((unpack('V', $__astroPHP_M, $t85)[1]), ((($l3 + 1) & 0xFFFFFFFF)));
$t86 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
if ($t86) { break 1; }
$t87 = $l5 + 44; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l6 = unpack('V', $__astroPHP_M, $t87)[1];
$l2 = ($l14 & 0xFFFFFFFF);
$l4 = ((($l6 + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t88 = ($l4 < $l2);
if ($t88) { break 1; }
do {
$l3 = ($l3 + 9) & 0xFFFFFFFF;
$l7 = $l4 & ((0 - $l6) & 0xFFFFFFFF);
$l1 = ($l3 + $l7) & 0xFFFFFFFF;
$t89 = ($l1 >= $l3);
if ($t89) { break 1; }
$l4 = 0;
break 3;
} while (false);
$l4 = 0;
$t90 = ($l1 > ((2147483648 - $l6) & 0xFFFFFFFF));
if ($t90) { break 2; }
$l3 = $l7;
$l2 = $l1;
$l4 = $l6;
break 2;
} while (false);
$l4 = 0;
} while (false);
$l6 = $l4;
$l3 = $l3;
$l2 = $l2;
$t91 = ($l2 === 0);
if ($t91) { break 1; }
$t92 = $l5 + 48; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
C84::f84(((unpack('V', $__astroPHP_M, $t92)[1]) - $l3) & 0xFFFFFFFF, $l2, $l6);
} while (false);
$l6 = 4294967295;
} while (false);
$t93 = $l0 + 4; $t94 = $l3; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l0; $t96 = $l6; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
