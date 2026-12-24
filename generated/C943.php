<?php
namespace AstroPHP\Internal\Generated;
final class C943 {
public static function f943($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l3 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 40; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 32; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l2 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l3 + 44; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l4 = ($l2 + 284) & 0xFFFFFFFF;
$t7 = $l1 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l7 = unpack('V', $__astroPHP_M, $t8)[1];
$l8 = ($l7 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l9 = ($l2 + 320) & 0xFFFFFFFF;
$l10 = $l9;
$l11 = $l7;
$l7 = 0;
$l12 = 0;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l13 = $l12;
$l12 = $l11;
$l7 = $l7;
$l11 = $l14;
$l5 = $l5;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l14 = $l5;
$l15 = $l11;
$l7 = $l7;
do {
do {
$l5 = $l12;
$t9 = ($l5 !== $l8);
if ($t9) { break 1; }
$l12 = $l5;
$l5 = 2;
break 2;
} while (false);
$l12 = ($l5 + 8) & 0xFFFFFFFF;
$t10 = $l5 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l11 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l5; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l5 = ord($__astroPHP_M[$t11]);
} while (false);
$l16 = $l11;
$l17 = $l12;
do {
do {
$l5 = $l5;
$t12 = (($l5 & 255) !== 2);
if ($t12) { break 1; }
$l12 = $l7;
$l7 = $l15;
$l11 = 2;
$l5 = $l14;
break 2;
} while (false);
$l12 = ($l7 + 1) & 0xFFFFFFFF;
$l7 = $l7;
$l11 = $l5;
$l5 = $l16;
} while (false);
$l5 = $l5;
$l14 = $l7;
$l7 = $l12;
do {
do {
$l12 = $l11 & 255;
$t13 = ($l12 === 0);
if ($t13) { break 1; }
$t14 = ($l12 !== 2);
if ($t14) { break 2; }
$t15 = $l3 + 32; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 8; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l3 + 40; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 16; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l0 + 28; $t22 = 4294967295; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0 + 24; $t24 = $l13; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l0; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
break 7;
} while (false);
$t28 = $l5 + 24; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l3 + 72; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l5 + 16; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$t32 = $l3 + 64; $t33 = unpack('P', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l5 + 8; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l3 + 56; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l5; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l3 + 48; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
C947::f947(($l3 + 24) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF, $l2);
$t40 = $l3 + 28; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l12 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l3 + 24; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$l11 = ord($__astroPHP_M[$t41]);
do {
$t42 = $l3 + 36; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = $l3 + 40; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l15 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ((unpack('V', $__astroPHP_M, $t42)[1]) !== $l15);
if ($t44) { break 1; }
$t45 = C153::f153(($l3 + 32) & 0xFFFFFFFF, $l15, 1);
$l15 = $t45 & 255;
$t46 = ($l15 !== 2);
if ($t46) { break 4; }
} while (false);
$t47 = $l3 + 32; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l3 + 36; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l15 = unpack('V', $__astroPHP_M, $t48)[1];
$l16 = ((unpack('V', $__astroPHP_M, $t47)[1]) + (($l15 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t49 = $l16 + 4; $t50 = $l12; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l16; $t52 = $l11 & 1; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255);
$t53 = $l3 + 36; $t54 = ($l15 + 1) & 0xFFFFFFFF; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$l12 = $l17;
$l7 = $l7;
$l11 = $l14;
$l5 = $l5;
continue 2;
} while (false);
break;
}
$t55 = $l5 + 4; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l11 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l5; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l15 = unpack('V', $__astroPHP_M, $t56)[1];
do {
$t57 = ($l14 === $l6);
if ($t57) { break 1; }
$t58 = C924::f924($l15, $l11);
C144::f144($l2, $t58);
$t59 = $l2 + 544; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
C1616::f1616($l0, unpack('V', $__astroPHP_M, $t59)[1]);
break 5;
} while (false);
$t60 = $l5 + 12; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l16 = unpack('V', $__astroPHP_M, $t60)[1];
$t61 = $l3 + 52; $t62 = $l16; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l5 + 8; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$l13 = ord($__astroPHP_M[$t63]);
$t64 = $l3 + 48; $t65 = $l13; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255);
do {
$t66 = C1578::f1578(($l3 + 48) & 0xFFFFFFFF);
$t67 = $t66; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$l12 = ord($__astroPHP_M[$t67]);
$t68 = ((($l12 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t68) { break 1; }
$t69 = ($l12 === 7);
if ($t69) { break 1; }
C1504::f1504(($l3 + 16) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$t70 = $l3 + 16; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = $l3 + 20; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = C926::f926(unpack('V', $__astroPHP_M, $t70)[1], unpack('V', $__astroPHP_M, $t71)[1]);
$l18 = $t72;
do {
$t73 = $l2 + 328; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l12 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = $l2 + 320; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = ($l12 !== (unpack('V', $__astroPHP_M, $t74)[1]));
if ($t75) { break 1; }
C201::f201($l10);
} while (false);
$t76 = $l2 + 324; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = (((unpack('V', $__astroPHP_M, $t76)[1]) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t78 = $l18; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l2 + 328; $t80 = ($l12 + 1) & 0xFFFFFFFF; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
} while (false);
do {
do {
$t81 = $l2 + 280; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = unpack('V', $__astroPHP_M, $t81)[1];
if ($t82) { break 1; }
$l12 = 0;
break 2;
} while (false);
$t83 = C1641::f1641($l4, $l1);
$l24 = $t83;
$l25 = __mul64(((__shru64($l24, 25)) & 127), 72340172838076673);
$t84 = $l2 + 268; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l12 = unpack('V', $__astroPHP_M, $t84)[1];
$l18 = 0;
$t85 = $l2 + 272; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l19 = unpack('V', $__astroPHP_M, $t85)[1];
$l20 = $l19 & (($l24 & 0xFFFFFFFF));
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l21 = $l18;
do {
$l22 = $l20;
$t86 = (($l12 + $l22) & 0xFFFFFFFF); if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
$l26 = unpack('P', $__astroPHP_M, $t86)[1];
$l24 = $l26 ^ $l25;
$l24 = (($l24 ^ -1) & (__add64($l24, -72340172838076673))) & -9187201950435737472;
$t87 = ($l24 === 0);
if ($t87) { break 1; }
$l24 = $l24;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l18 = 0;
$l24 = $l24;
$l23 = ((((((__ctz64($l24)) & 0xFFFFFFFF)) >> (3 & 31)) + $l22) & 0xFFFFFFFF) & $l19;
$l20 = $l23;
$t88 = C1727::f1727($l1, ((($l12 + (__mul32(((0 - $l23) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF);
$t89 = $t88;
if ($t89) { break 4; }
$l27 = (__add64($l24, -1)) & $l24;
$l24 = $l27;
$t90 = (((int)(($l27 === 0))) === 0);
if ($t90) { continue 1; }
break;
}
} while (false);
$l18 = 1;
$t91 = (((int)(((($l26 & ($l26 << (1 & 63))) & -9187201950435737472) === 0))) === 0);
if ($t91) { break 2; }
$l20 = ($l21 + 8) & 0xFFFFFFFF;
$l18 = $l20;
$l20 = (($l22 + $l20) & 0xFFFFFFFF) & $l19;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t92 = ($l12 + (__mul32(((0 - $l20) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$l12 = $l18;
$l12 = ($l12) ? 0 : (((($l12) ? 0 : $t92) + 4294967288) & 0xFFFFFFFF);
} while (false);
do {
$l12 = $l12;
$t93 = ($l12 === 0);
if ($t93) { break 1; }
$t94 = $l12; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$t95 = $l12 + 4; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$t96 = C200::f200(1088839, 35, unpack('V', $__astroPHP_M, $t94)[1], unpack('V', $__astroPHP_M, $t95)[1]);
$l18 = $t96;
do {
$t97 = $l2 + 328; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l12 = unpack('V', $__astroPHP_M, $t97)[1];
$t98 = $l2 + 320; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$t99 = ($l12 !== (unpack('V', $__astroPHP_M, $t98)[1]));
if ($t99) { break 1; }
C201::f201($l9);
} while (false);
$t100 = $l2 + 324; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$t101 = (((unpack('V', $__astroPHP_M, $t100)[1]) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t102 = $l18; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l2 + 328; $t104 = ($l12 + 1) & 0xFFFFFFFF; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
} while (false);
C585::f585(($l3 + 8) & 0xFFFFFFFF, $l13, $l16, $l2);
$t105 = $l3 + 12; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l13 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = $l3 + 8; if ($t106 < 0 || $t106 + 1 > $__astroPHP_N) __oob($t106);
$l18 = ord($__astroPHP_M[$t106]);
do {
do {
$t107 = $l2 + 544; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l22 = unpack('V', $__astroPHP_M, $t107)[1];
$t108 = $l22 + 8; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l16 = unpack('V', $__astroPHP_M, $t108)[1];
$t109 = $l16 + 16; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l20 = unpack('V', $__astroPHP_M, $t109)[1];
$t110 = ($l20 >= 20);
if ($t110) { break 1; }
$l12 = 0;
break 2;
} while (false);
$l12 = 0;
$l20 = (($l20 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t111 = $l16; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$t112 = ($l20 < (unpack('V', $__astroPHP_M, $t111)[1]));
if ($t112) { break 1; }
$t113 = $l16 + 16; $t114 = $l20; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$l12 = $l20;
} while (false);
$l16 = $l12;
$l12 = $l16;
do {
$t115 = $l16;
if ($t115) { break 1; }
$t116 = C1786::f1786($l22, 4, 20);
$l12 = $t116;
} while (false);
$l12 = $l12;
$t117 = ($l12 === 0);
if ($t117) { break 3; }
$t118 = $l12 + 16; $t119 = 4294967295; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l12 + 12; $t121 = $l13; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l12 + 8; $t123 = $l18; if ($t122 < 0 || $t122 + 1 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255);
$t124 = $l12 + 4; $t125 = $l11; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l12; $t127 = $l15; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$l11 = $l17;
$l7 = $l7;
$l14 = $l14;
$l5 = $l5;
$l12 = $l12;
continue 2;
} while (false);
break;
}
C1790::f1790($l15 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
