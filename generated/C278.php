<?php
namespace AstroPHP\Internal\Generated;
final class C278 {
public static function f278($l0, $l1, $l2, $l3, $l4) {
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
C277::f277(($l5 + 52) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF, 16, (($l2 > $l6)) ? $l2 : $l6, $l4);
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
$t36 = C271::f271($l3, ((((unpack('V', $__astroPHP_M, $t35)[1]) - (($l11 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF);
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
$l2 = ((unpack('V', $__astroPHP_M, $t50)[1]) + ((($l4 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t51 = $l1; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l6 = ((unpack('V', $__astroPHP_M, $t51)[1]) + ((($l11 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t52 = $l6 + 8; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$t53 = $l2 + 8; $t54 = unpack('P', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
$t55 = $l6; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$t56 = $l2; $t57 = unpack('P', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$l2 = $l8;
$l8 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l6 = $l8;
$l4 = $l7;
$l16 = $l19 & $l16;
$t58 = $l8;
if ($t58) { continue 1; }
break;
}
} while (false);
$t59 = $l1 + 12; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l2 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l5 + 28; $t61 = $l2; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l5 + 24; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = $l5 + 24; $t64 = ((unpack('V', $__astroPHP_M, $t62)[1]) - $l2) & 0xFFFFFFFF; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
C1778::f1778($l1, $l9, 4);
do {
$t65 = $l5 + 20; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l2 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = ($l2 === 0);
if ($t66) { break 1; }
$t67 = $l5 + 4; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = (unpack('V', $__astroPHP_M, $t67)[1]); if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = (unpack('V', $__astroPHP_M, $t68)[1]) + 8; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l4 = unpack('V', $__astroPHP_M, $t69)[1];
$t70 = $l4 + 16; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l8 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = $l5 + 16; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l5 + 12; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l6 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l5 + 8; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l6 = (((($l6 + (__mul32((unpack('V', $__astroPHP_M, $t73)[1]), (($l2 + 1) & 0xFFFFFFFF)))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF) & ((0 - $l6) & 0xFFFFFFFF);
$t74 = ($l8 !== (((unpack('V', $__astroPHP_M, $t71)[1]) - $l6) & 0xFFFFFFFF));
if ($t74) { break 1; }
$t75 = $l4 + 16; $t76 = ($l8 + (((($l2 + $l6) & 0xFFFFFFFF) + 9) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
} while (false);
$l6 = 4294967295;
break 2;
} while (false);
do {
$t77 = ($l7 === 0);
if ($t77) { break 1; }
$t78 = $l1; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l10 = unpack('V', $__astroPHP_M, $t78)[1];
$l4 = 0;
$l8 = ((($l8 + ((int)((($l7 & 7) !== 0)))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l6 = 8;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = ($l10 + $l4) & 0xFFFFFFFF;
$t79 = $l2; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
$l16 = unpack('P', $__astroPHP_M, $t79)[1];
$t80 = $l2; $t81 = __add64(((__shru64(($l16 ^ -1), 7)) & 72340172838076673), ($l16 | 9187201950435737471)); if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
__st64($__astroPHP_M, $t80, $t81);
$l6 = $l6;
$l4 = $l6;
$l2 = $l8;
$l8 = ($l2 - ((int)(($l2 !== 0)))) & 0xFFFFFFFF;
$l6 = ($l2) ? (($l6 + 8) & 0xFFFFFFFF) : $l6;
$t82 = $l2;
if ($t82) { continue 1; }
break;
}
} while (false);
$t83 = $l1; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l2 = unpack('V', $__astroPHP_M, $t83)[1];
do {
do {
$t84 = ($l7 > 7);
if ($t84) { break 1; }
$t85 = ($l7 === 0);
if ($t85) { break 2; }
__copy($__astroPHP_M, ($l2 + 8) & 0xFFFFFFFF, $l2, $l7);
break 2;
} while (false);
$t86 = $l2; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
$t87 = (($l2 + $l7) & 0xFFFFFFFF); $t88 = unpack('P', $__astroPHP_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
__st64($__astroPHP_M, $t87, $t88);
} while (false);
do {
$t89 = $l1 + 4; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l7 = ((unpack('V', $__astroPHP_M, $t89)[1]) + 1) & 0xFFFFFFFF;
$t90 = ($l7 === 0);
if ($t90) { break 1; }
$l6 = 1;
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l6;
do {
$t91 = $l1; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l8 = unpack('V', $__astroPHP_M, $t91)[1];
$l6 = $l4;
$t92 = (($l8 + $l6) & 0xFFFFFFFF); if ($t92 < 0 || $t92 + 1 > $__astroPHP_N) __oob($t92);
$t93 = ((ord($__astroPHP_M[$t92])) !== 128);
if ($t93) { break 1; }
$l13 = ($l8 + ((($l6 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l9 = (((0 - $l6) & 0xFFFFFFFF) << (4 & 31)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t94 = $l1; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$t95 = C271::f271($l3, ((((unpack('V', $__astroPHP_M, $t94)[1]) + $l9) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF);
$l16 = $t95;
$t96 = $l1 + 4; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l8 = unpack('V', $__astroPHP_M, $t96)[1];
$l10 = $l8 & (($l16 & 0xFFFFFFFF));
$l11 = $l10;
$t97 = $l1; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l4 = unpack('V', $__astroPHP_M, $t97)[1];
$t98 = (($l4 + $l10) & 0xFFFFFFFF); if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
$l18 = (unpack('P', $__astroPHP_M, $t98)[1]) & -9187201950435737472;
$l17 = $l18;
do {
$t99 = ($l18 !== 0);
if ($t99) { break 1; }
$l12 = 8;
$l14 = $l10;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l12;
$l12 = ($l11 + 8) & 0xFFFFFFFF;
$l15 = (($l11 + $l14) & 0xFFFFFFFF) & $l8;
$l14 = $l15;
$l11 = $l15;
$t100 = (($l4 + $l15) & 0xFFFFFFFF); if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
$l18 = (unpack('P', $__astroPHP_M, $t100)[1]) & -9187201950435737472;
$l17 = $l18;
$t101 = ($l18 === 0);
if ($t101) { continue 1; }
break;
}
} while (false);
$l12 = ((((((__ctz64($l17)) & 0xFFFFFFFF)) >> (3 & 31)) + $l11) & 0xFFFFFFFF) & $l8;
$l11 = $l12;
do {
$t102 = (($l4 + $l12) & 0xFFFFFFFF); if ($t102 < 0 || $t102 + 1 > $__astroPHP_N) __oob($t102);
$t103 = (__s32((__s8_32(ord($__astroPHP_M[$t102])))) < __s32(0));
if ($t103) { break 1; }
$t104 = $l4; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
$l11 = (((__ctz64(((unpack('P', $__astroPHP_M, $t104)[1]) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
} while (false);
$l11 = $l11;
$t105 = ((((($l11 - $l10) & 0xFFFFFFFF) ^ (($l6 - $l10) & 0xFFFFFFFF)) & $l8) < 8);
if ($t105) { break 2; }
$l10 = ($l4 + $l11) & 0xFFFFFFFF;
$t106 = $l10; if ($t106 < 0 || $t106 + 1 > $__astroPHP_N) __oob($t106);
$l12 = ord($__astroPHP_M[$t106]);
$l14 = ((__shru64($l16, 25)) & 0xFFFFFFFF);
$t107 = $l10; $t108 = $l14; if ($t107 < 0 || $t107 + 1 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255);
$t109 = (((($l4 + ((($l11 + 4294967288) & 0xFFFFFFFF) & $l8)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t110 = $l14; if ($t109 < 0 || $t109 + 1 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255);
$l4 = ($l4 + ((($l11 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
$t111 = ($l12 === 255);
if ($t111) { break 1; }
C1778::f1778($l13, $l4, 4);
continue 2;
} while (false);
break;
}
$t112 = $l1; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$l8 = unpack('V', $__astroPHP_M, $t112)[1];
$t113 = (($l8 + $l6) & 0xFFFFFFFF); $t114 = 255; if ($t113 < 0 || $t113 + 1 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255);
$t115 = $l1 + 4; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$t116 = (((($l8 + ((unpack('V', $__astroPHP_M, $t115)[1]) & (($l6 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t117 = 255; if ($t116 < 0 || $t116 + 1 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255);
$t118 = $l13 + 8; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
$t119 = $l4 + 8; $t120 = unpack('P', $__astroPHP_M, $t118)[1]; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
__st64($__astroPHP_M, $t119, $t120);
$t121 = $l13; if ($t121 < 0 || $t121 + 8 > $__astroPHP_N) __oob($t121);
$t122 = $l4; $t123 = unpack('P', $__astroPHP_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
__st64($__astroPHP_M, $t122, $t123);
break 2;
} while (false);
$l10 = ((__shru64($l16, 25)) & 0xFFFFFFFF);
$t124 = (($l4 + $l6) & 0xFFFFFFFF); $t125 = $l10; if ($t124 < 0 || $t124 + 1 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255);
$t126 = (((($l4 + ($l8 & (($l6 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t127 = $l10; if ($t126 < 0 || $t126 + 1 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255);
} while (false);
$l8 = (int)(($l2 < $l7));
$l6 = ($l2 + $l8) & 0xFFFFFFFF;
$l4 = $l2;
$t128 = $l8;
if ($t128) { continue 1; }
break;
}
} while (false);
$t129 = $l1 + 4; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l2 = unpack('V', $__astroPHP_M, $t129)[1];
$t130 = $l1 + 12; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$t131 = $l1 + 8; $t132 = (((($l2 < 8)) ? $l2 : (__mul32(((($l2 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7))) - (unpack('V', $__astroPHP_M, $t130)[1])) & 0xFFFFFFFF; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$l6 = 4294967295;
} while (false);
$t133 = $l0 + 4; $t134 = $l2; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l0; $t136 = $l6; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
