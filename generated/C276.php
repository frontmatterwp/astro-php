<?php
namespace AstroPHP\Internal\Generated;
final class C276 {
public static function f276($l0, $l1, $l2, $l3, $l4) {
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l5 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
do {
do {
do {
do {
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l6 = unpack('V', $__astroPHP_M, $t0)[1];
$l2 = ($l6 + $l2) & 0xFFFFFFFF;
$t1 = ($l2 < $l6);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$l7 = ($l6 + 1) & 0xFFFFFFFF;
$l8 = $l7 >> (3 & 31);
$l6 = (($l6 < 8)) ? $l6 : (__mul32($l8, 7));
$t3 = ($l2 <= ($l6 >> (1 & 31)));
if ($t3) { break 4; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
C277::f277(($l5 + 52) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF, 24, (($l2 > $l6)) ? $l2 : $l6, $l4);
$t4 = $l5 + 52; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l2 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2;
if ($t5) { break 2; }
$l2 = 0;
break 3;
} while (false);
do {
$t6 = $l4;
if ($t6) { break 1; }
$l6 = 0;
break 5;
} while (false);
C1871::f1871(1079718, 57, 1079748);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t7 = $l5 + 72; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l5 + 40; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l5 + 64; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l5 + 32; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$l2 = $l2;
} while (false);
$t13 = $l5 + 60; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l6 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l5 + 56; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l4 = unpack('V', $__astroPHP_M, $t14)[1];
do {
$l2 = $l2;
$t15 = $l2;
if ($t15) { break 1; }
$l2 = $l6;
$l6 = $l4;
break 3;
} while (false);
$t16 = $l5 + 40; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l5 + 24; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l5 + 32; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l5 + 16; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l5 + 12; $t23 = $l6; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l5 + 8; $t25 = $l4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l5 + 4; $t27 = $l2; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l9 = ($l5 + 16) & 0xFFFFFFFF;
do {
$t28 = $l1 + 12; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l6 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l6 === 0);
if ($t29) { break 1; }
$t30 = $l1; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l8 = unpack('V', $__astroPHP_M, $t30)[1];
$l2 = $l8;
$l6 = $l6;
$l4 = 0;
$t31 = $l8; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$l16 = ((unpack('P', $__astroPHP_M, $t31)[1]) ^ -1) & -9187201950435737472;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$l10 = $l6;
$l2 = $l2;
do {
do {
$l16 = $l16;
$t32 = ($l16 === 0);
if ($t32) { break 1; }
$l16 = $l16;
$l6 = $l4;
$l2 = $l2;
break 2;
} while (false);
$l2 = $l2;
$l6 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = ($l2 + 8) & 0xFFFFFFFF;
$l2 = $l4;
$l8 = ($l6 + 8) & 0xFFFFFFFF;
$l6 = $l8;
$t33 = $l4; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$l16 = (unpack('P', $__astroPHP_M, $t33)[1]) & -9187201950435737472;
$t34 = ($l16 === -9187201950435737472);
if ($t34) { continue 1; }
break;
}
$l16 = $l16 ^ -9187201950435737472;
$l6 = $l8;
$l2 = $l4;
} while (false);
$l8 = $l2;
$t35 = $l1; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l16 = $l16;
$l7 = $l6;
$l11 = (((((__ctz64($l16)) & 0xFFFFFFFF)) >> (3 & 31)) + $l7) & 0xFFFFFFFF;
$t36 = C271::f271($l3, ((((unpack('V', $__astroPHP_M, $t35)[1]) + (__mul32(((0 - $l11) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF);
$l17 = $t36;
do {
do {
$t37 = $l5 + 16; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l2 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l5 + 20; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l6 = unpack('V', $__astroPHP_M, $t38)[1];
$l4 = $l6 & (($l17 & 0xFFFFFFFF));
$t39 = (($l2 + $l4) & 0xFFFFFFFF); if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$l18 = (unpack('P', $__astroPHP_M, $t39)[1]) & -9187201950435737472;
$t40 = ($l18 === 0);
if ($t40) { break 1; }
$l4 = $l4;
$l18 = $l18;
break 2;
} while (false);
$l12 = 8;
$l13 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l12;
$l12 = ($l4 + 8) & 0xFFFFFFFF;
$l14 = (($l4 + $l13) & 0xFFFFFFFF) & $l6;
$l13 = $l14;
$l4 = $l14;
$t41 = (($l2 + $l14) & 0xFFFFFFFF); if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$l19 = (unpack('P', $__astroPHP_M, $t41)[1]) & -9187201950435737472;
$l18 = $l19;
$t42 = ($l19 === 0);
if ($t42) { continue 1; }
break;
}
} while (false);
$l19 = __add64($l16, -1);
$l12 = ((((((__ctz64($l18)) & 0xFFFFFFFF)) >> (3 & 31)) + $l4) & 0xFFFFFFFF) & $l6;
$l4 = $l12;
do {
$t43 = (($l2 + $l12) & 0xFFFFFFFF); if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$t44 = (__s32((__s8_32(ord($__astroPHP_M[$t43])))) < __s32(0));
if ($t44) { break 1; }
$t45 = $l2; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$l4 = (((__ctz64(((unpack('P', $__astroPHP_M, $t45)[1]) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
} while (false);
$l4 = $l4;
$l12 = ((__shru64($l17, 25)) & 0xFFFFFFFF);
$t46 = (($l2 + $l4) & 0xFFFFFFFF); $t47 = $l12; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
$t48 = (((($l2 + ((($l4 + 4294967288) & 0xFFFFFFFF) & $l6)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t49 = $l12; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255);
$t50 = $l5 + 16; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l2 = ((unpack('V', $__astroPHP_M, $t50)[1]) + (__mul32(($l4 ^ 4294967295), 24))) & 0xFFFFFFFF;
$t51 = $l1; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l6 = ((unpack('V', $__astroPHP_M, $t51)[1]) + (__mul32(($l11 ^ 4294967295), 24))) & 0xFFFFFFFF;
$t52 = $l6 + 16; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$t53 = $l2 + 16; $t54 = unpack('P', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
$t55 = $l6 + 8; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$t56 = $l2 + 8; $t57 = unpack('P', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$t58 = $l6; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$t59 = $l2; $t60 = unpack('P', $__astroPHP_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$l2 = $l8;
$l8 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l6 = $l8;
$l4 = $l7;
$l16 = $l19 & $l16;
$t61 = $l8;
if ($t61) { continue 1; }
break;
}
} while (false);
$t62 = $l1 + 12; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l2 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = $l5 + 28; $t64 = $l2; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l5 + 24; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = $l5 + 24; $t67 = ((unpack('V', $__astroPHP_M, $t65)[1]) - $l2) & 0xFFFFFFFF; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
C1778::f1778($l1, $l9, 4);
do {
$t68 = $l5 + 20; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l2 = unpack('V', $__astroPHP_M, $t68)[1];
$t69 = ($l2 === 0);
if ($t69) { break 1; }
$t70 = $l5 + 4; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = (unpack('V', $__astroPHP_M, $t70)[1]); if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = (unpack('V', $__astroPHP_M, $t71)[1]) + 8; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l4 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l4 + 16; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l8 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = $l5 + 16; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = $l5 + 12; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l6 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = $l5 + 8; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l6 = (((($l6 + (__mul32((unpack('V', $__astroPHP_M, $t76)[1]), (($l2 + 1) & 0xFFFFFFFF)))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF) & ((0 - $l6) & 0xFFFFFFFF);
$t77 = ($l8 !== (((unpack('V', $__astroPHP_M, $t74)[1]) - $l6) & 0xFFFFFFFF));
if ($t77) { break 1; }
$t78 = $l4 + 16; $t79 = ($l8 + (((($l2 + $l6) & 0xFFFFFFFF) + 9) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
} while (false);
$l6 = 4294967295;
break 2;
} while (false);
do {
$t80 = ($l7 === 0);
if ($t80) { break 1; }
$t81 = $l1; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l10 = unpack('V', $__astroPHP_M, $t81)[1];
$l4 = 0;
$l8 = ((($l8 + ((int)((($l7 & 7) !== 0)))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l6 = 8;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = ($l10 + $l4) & 0xFFFFFFFF;
$t82 = $l2; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
$l16 = unpack('P', $__astroPHP_M, $t82)[1];
$t83 = $l2; $t84 = __add64(((__shru64(($l16 ^ -1), 7)) & 72340172838076673), ($l16 | 9187201950435737471)); if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
$l6 = $l6;
$l4 = $l6;
$l2 = $l8;
$l8 = ($l2 - ((int)(($l2 !== 0)))) & 0xFFFFFFFF;
$l6 = ($l2) ? (($l6 + 8) & 0xFFFFFFFF) : $l6;
$t85 = $l2;
if ($t85) { continue 1; }
break;
}
} while (false);
$t86 = $l1; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l2 = unpack('V', $__astroPHP_M, $t86)[1];
do {
do {
$t87 = ($l7 > 7);
if ($t87) { break 1; }
$t88 = ($l7 === 0);
if ($t88) { break 2; }
__copy($__astroPHP_M, ($l2 + 8) & 0xFFFFFFFF, $l2, $l7);
break 2;
} while (false);
$t89 = $l2; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
$t90 = (($l2 + $l7) & 0xFFFFFFFF); $t91 = unpack('P', $__astroPHP_M, $t89)[1]; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
__st64($__astroPHP_M, $t90, $t91);
} while (false);
do {
$t92 = $l1 + 4; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l7 = ((unpack('V', $__astroPHP_M, $t92)[1]) + 1) & 0xFFFFFFFF;
$t93 = ($l7 === 0);
if ($t93) { break 1; }
$l6 = 1;
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l6;
do {
$t94 = $l1; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l8 = unpack('V', $__astroPHP_M, $t94)[1];
$l6 = $l4;
$t95 = (($l8 + $l6) & 0xFFFFFFFF); if ($t95 < 0 || $t95 + 1 > $__astroPHP_N) __oob($t95);
$t96 = ((ord($__astroPHP_M[$t95])) !== 128);
if ($t96) { break 1; }
$l13 = ($l8 + (__mul32(($l6 ^ 4294967295), 24))) & 0xFFFFFFFF;
$l9 = __mul32(((0 - $l6) & 0xFFFFFFFF), 24);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t97 = $l1; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = C271::f271($l3, ((((unpack('V', $__astroPHP_M, $t97)[1]) + $l9) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF);
$l16 = $t98;
$t99 = $l1 + 4; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l8 = unpack('V', $__astroPHP_M, $t99)[1];
$l10 = $l8 & (($l16 & 0xFFFFFFFF));
$l11 = $l10;
$t100 = $l1; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l4 = unpack('V', $__astroPHP_M, $t100)[1];
$t101 = (($l4 + $l10) & 0xFFFFFFFF); if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
$l18 = (unpack('P', $__astroPHP_M, $t101)[1]) & -9187201950435737472;
$l17 = $l18;
do {
$t102 = ($l18 !== 0);
if ($t102) { break 1; }
$l12 = 8;
$l14 = $l10;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l12;
$l12 = ($l11 + 8) & 0xFFFFFFFF;
$l15 = (($l11 + $l14) & 0xFFFFFFFF) & $l8;
$l14 = $l15;
$l11 = $l15;
$t103 = (($l4 + $l15) & 0xFFFFFFFF); if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$l18 = (unpack('P', $__astroPHP_M, $t103)[1]) & -9187201950435737472;
$l17 = $l18;
$t104 = ($l18 === 0);
if ($t104) { continue 1; }
break;
}
} while (false);
$l12 = ((((((__ctz64($l17)) & 0xFFFFFFFF)) >> (3 & 31)) + $l11) & 0xFFFFFFFF) & $l8;
$l11 = $l12;
do {
$t105 = (($l4 + $l12) & 0xFFFFFFFF); if ($t105 < 0 || $t105 + 1 > $__astroPHP_N) __oob($t105);
$t106 = (__s32((__s8_32(ord($__astroPHP_M[$t105])))) < __s32(0));
if ($t106) { break 1; }
$t107 = $l4; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
$l11 = (((__ctz64(((unpack('P', $__astroPHP_M, $t107)[1]) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
} while (false);
$l11 = $l11;
$t108 = ((((($l11 - $l10) & 0xFFFFFFFF) ^ (($l6 - $l10) & 0xFFFFFFFF)) & $l8) < 8);
if ($t108) { break 2; }
$l10 = ($l4 + $l11) & 0xFFFFFFFF;
$t109 = $l10; if ($t109 < 0 || $t109 + 1 > $__astroPHP_N) __oob($t109);
$l12 = ord($__astroPHP_M[$t109]);
$l14 = ((__shru64($l16, 25)) & 0xFFFFFFFF);
$t110 = $l10; $t111 = $l14; if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255);
$t112 = (((($l4 + ((($l11 + 4294967288) & 0xFFFFFFFF) & $l8)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t113 = $l14; if ($t112 < 0 || $t112 + 1 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255);
$l4 = ($l4 + (__mul32(($l11 ^ 4294967295), 24))) & 0xFFFFFFFF;
do {
$t114 = ($l12 === 255);
if ($t114) { break 1; }
C1778::f1778($l13, $l4, 6);
continue 2;
} while (false);
break;
}
$t115 = $l1; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$l8 = unpack('V', $__astroPHP_M, $t115)[1];
$t116 = (($l8 + $l6) & 0xFFFFFFFF); $t117 = 255; if ($t116 < 0 || $t116 + 1 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255);
$t118 = $l1 + 4; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$t119 = (((($l8 + ((unpack('V', $__astroPHP_M, $t118)[1]) & (($l6 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t120 = 255; if ($t119 < 0 || $t119 + 1 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255);
$t121 = $l13 + 16; if ($t121 < 0 || $t121 + 8 > $__astroPHP_N) __oob($t121);
$t122 = $l4 + 16; $t123 = unpack('P', $__astroPHP_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
__st64($__astroPHP_M, $t122, $t123);
$t124 = $l13 + 8; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
$t125 = $l4 + 8; $t126 = unpack('P', $__astroPHP_M, $t124)[1]; if ($t125 < 0 || $t125 + 8 > $__astroPHP_N) __oob($t125);
__st64($__astroPHP_M, $t125, $t126);
$t127 = $l13; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
$t128 = $l4; $t129 = unpack('P', $__astroPHP_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
__st64($__astroPHP_M, $t128, $t129);
break 2;
} while (false);
$l10 = ((__shru64($l16, 25)) & 0xFFFFFFFF);
$t130 = (($l4 + $l6) & 0xFFFFFFFF); $t131 = $l10; if ($t130 < 0 || $t130 + 1 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255);
$t132 = (((($l4 + ($l8 & (($l6 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t133 = $l10; if ($t132 < 0 || $t132 + 1 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255);
} while (false);
$l8 = (int)(($l2 < $l7));
$l6 = ($l2 + $l8) & 0xFFFFFFFF;
$l4 = $l2;
$t134 = $l8;
if ($t134) { continue 1; }
break;
}
} while (false);
$t135 = $l1 + 4; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$l2 = unpack('V', $__astroPHP_M, $t135)[1];
$t136 = $l1 + 12; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$t137 = $l1 + 8; $t138 = (((($l2 < 8)) ? $l2 : (__mul32(((($l2 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7))) - (unpack('V', $__astroPHP_M, $t136)[1])) & 0xFFFFFFFF; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255); $__astroPHP_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroPHP_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroPHP_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$l6 = 4294967295;
} while (false);
$t139 = $l0 + 4; $t140 = $l2; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l0; $t142 = $l6; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255); $__astroPHP_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroPHP_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroPHP_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
