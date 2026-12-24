<?php
namespace AstroPHP\Internal\Generated;
final class C1003 {
public static function f1003($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$t1 = ($l4 !== 1);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 8; $t4 = unpack('P', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l1; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$t8 = $l2; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l4 === 4294967295);
if ($t9) { break 2; }
$t10 = ($l4 === 0);
if ($t10) { break 2; }
$t11 = $l2 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
C84::f84(unpack('V', $__astroPHP_M, $t11)[1], ($l4 << (2 & 31)) & 0xFFFFFFFF, 4);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t12 = $l1 + 12; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l5 = ord($__astroPHP_M[$t12]);
$t13 = $l5;
if ($t13 === 0) { break 2; } elseif ($t13 === 1) { break 1; } elseif ($t13 === 2) { break 3; } else { break 2; }
} while (false);
$t14 = $l2 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l0 + 8; $t16 = unpack('V', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l0; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l0 + 12; $t21 = (2 - $l4) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255);
$t22 = $l2 + 13; if ($t22 < 0 || $t22 + 2 > $__astroPHP_N) __oob($t22);
$t23 = $l0 + 13; $t24 = (ord($__astroPHP_M[$t22]) | (ord($__astroPHP_M[$t22 + 1]) << 8)); if ($t23 < 0 || $t23 + 2 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255);
$t25 = $l2 + 15; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = $l0 + 15; $t27 = ord($__astroPHP_M[$t25]); if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
break 8;
} while (false);
$t28 = ($l4 === 0);
if ($t28) { break 2; }
break 3;
} while (false);
$t29 = ($l4 === 0);
if ($t29) { break 2; }
} while (false);
do {
do {
$t30 = $l1; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = ((unpack('V', $__astroPHP_M, $t30)[1]) === 4294967295);
if ($t31) { break 1; }
$t32 = $l1 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l4 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l6 = unpack('V', $__astroPHP_M, $t33)[1];
break 2;
} while (false);
do {
$t34 = $l1 + 4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ((unpack('V', $__astroPHP_M, $t34)[1]) === 1);
if ($t35) { break 1; }
$l4 = 0;
$l6 = 4;
break 2;
} while (false);
$l4 = 1;
$l6 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l7 = $l6;
$l6 = $l4;
do {
do {
$t36 = $l2; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l8 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = ($l8 === 4294967295);
if ($t37) { break 1; }
$t38 = $l2 + 8; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l4 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l2 + 4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l9 = unpack('V', $__astroPHP_M, $t39)[1];
break 2;
} while (false);
do {
$t40 = $l2 + 4; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ((unpack('V', $__astroPHP_M, $t40)[1]) === 1);
if ($t41) { break 1; }
$l4 = 0;
$l9 = 4;
break 2;
} while (false);
$l4 = 1;
$l9 = ($l2 + 8) & 0xFFFFFFFF;
} while (false);
$l10 = $l9;
do {
do {
$l4 = $l4;
$t42 = ($l6 === $l4);
if ($t42) { break 1; }
$l4 = (((int)(($l6 > $l4))) - ((int)(($l6 < $l4)))) & 0xFFFFFFFF;
break 2;
} while (false);
$l4 = ($l10 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l11 = $l4;
$l4 = $l4;
$l6 = ($l7 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$l11 = $l11;
do {
$l9 = $l6;
$l12 = (int)(($l7 === $l9));
$t43 = ($l12 === 0);
if ($t43) { break 1; }
$l13 = $l11;
break 3;
} while (false);
$l14 = ($l9 + 4294967292) & 0xFFFFFFFF;
$l6 = ($l4 + 4294967292) & 0xFFFFFFFF;
do {
do {
$l13 = (int)(($l10 === $l4));
$t44 = ($l13 === 0);
if ($t44) { break 1; }
$l15 = 1;
$l16 = 0;
break 2;
} while (false);
$t45 = $l14; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l15 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l6; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l16 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = (((int)(($l15 > $l16))) - ((int)(($l15 < $l16)))) & 0xFFFFFFFF;
$l16 = (int)(($l15 === $l16));
$l15 = ($l16) ? 4294967294 : $t47;
$l16 = $l16;
} while (false);
$l17 = ($l13) ? $l11 : $l6;
$l11 = $l17;
$l4 = ($l13) ? $l4 : $l6;
$l6 = ($l12) ? $l9 : $l14;
$l13 = $l17;
$l14 = $l15;
$t48 = $l16;
if ($t48) { continue 1; }
break;
}
} while (false);
$l6 = $l13;
$l4 = $l14;
$t49 = ($l7 !== $l9);
if ($t49) { break 1; }
$l4 = (($l10 !== $l6)) ? 4294967295 : 0;
} while (false);
$t50 = $l4 & 255;
if ($t50 === 0) { break 3; } elseif ($t50 === 1) { break 4; } else { break 2; }
} while (false);
do {
do {
do {
$t51 = $l1; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l4 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l2; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l6 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = (((($l4 === 4294967295)) ? 1 : $l4) >= ((($l6 === 4294967295)) ? 1 : $l6));
if ($t53) { break 1; }
$t54 = $l2 + 8; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l3 + 40; $t56 = unpack('V', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l2; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$t58 = $l3 + 32; $t59 = unpack('P', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
C983::f983(($l3 + 32) & 0xFFFFFFFF, $l1);
$t60 = $l3 + 40; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l3 + 24; $t62 = unpack('V', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l3 + 32; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$t64 = $l3 + 16; $t65 = unpack('P', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$l2 = $l1;
$l9 = $l4;
$t66 = ((($l4 + 4294967295) & 0xFFFFFFFF) < 4294967294);
if ($t66) { break 2; }
break 3;
} while (false);
$t67 = $l1 + 8; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = $l3 + 40; $t69 = unpack('V', $__astroPHP_M, $t67)[1]; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l1; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
$t71 = $l3 + 32; $t72 = unpack('P', $__astroPHP_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
C983::f983(($l3 + 32) & 0xFFFFFFFF, $l2);
$t73 = $l3 + 40; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = $l3 + 24; $t75 = unpack('V', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l3 + 32; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$t77 = $l3 + 16; $t78 = unpack('P', $__astroPHP_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
$l2 = $l2;
$l9 = $l6;
$t79 = ((($l6 + 4294967295) & 0xFFFFFFFF) > 4294967293);
if ($t79) { break 2; }
} while (false);
$t80 = $l2 + 4; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
C84::f84(unpack('V', $__astroPHP_M, $t80)[1], ($l9 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t81 = $l3 + 16; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l4 = unpack('V', $__astroPHP_M, $t81)[1];
do {
do {
$t82 = ($l5 === 1);
if ($t82) { break 1; }
do {
do {
$t83 = ($l4 === 4294967295);
if ($t83) { break 1; }
$t84 = $l3 + 24; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l4 = (int)(((unpack('V', $__astroPHP_M, $t84)[1]) === 0));
break 2;
} while (false);
$t85 = $l3 + 20; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l4 = (unpack('V', $__astroPHP_M, $t85)[1]) ^ 1;
} while (false);
$l4 = ($l4) ? 1 : $l5;
break 2;
} while (false);
$t86 = (((($l3 + 16) & 0xFFFFFFFF) + ((($l4 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t87 = 0; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
do {
$t88 = ($l4 !== 4294967295);
if ($t88) { break 1; }
$t89 = $l3 + 20; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = unpack('V', $__astroPHP_M, $t89)[1];
if ($t90) { break 1; }
$t91 = $l3 + 16; $t92 = 4294967295; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
__st64($__astroPHP_M, $t91, $t92);
} while (false);
C984::f984(($l3 + 16) & 0xFFFFFFFF);
$l4 = 1;
} while (false);
$t93 = $l3 + 24; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = $l0 + 8; $t95 = unpack('V', $__astroPHP_M, $t93)[1]; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l3 + 16; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
$t97 = $l0; $t98 = unpack('P', $__astroPHP_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
__st64($__astroPHP_M, $t97, $t98);
$t99 = $l0 + 12; $t100 = $l4; if ($t99 < 0 || $t99 + 1 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255);
break 5;
} while (false);
$t101 = $l2 + 8; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$t102 = $l3 + 24; $t103 = unpack('V', $__astroPHP_M, $t101)[1]; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l2; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
$t105 = $l3 + 16; $t106 = unpack('P', $__astroPHP_M, $t104)[1]; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
__st64($__astroPHP_M, $t105, $t106);
$t107 = $l1 + 8; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = $l3 + 40; $t109 = unpack('V', $__astroPHP_M, $t107)[1]; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l1; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
$t111 = $l3 + 32; $t112 = unpack('P', $__astroPHP_M, $t110)[1]; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
__st64($__astroPHP_M, $t111, $t112);
C995::f995(($l3 + 16) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
$t113 = $l3 + 24; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$t114 = $l3 + 8; $t115 = unpack('V', $__astroPHP_M, $t113)[1]; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l3 + 16; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
$t117 = $l3; $t118 = unpack('P', $__astroPHP_M, $t116)[1]; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
__st64($__astroPHP_M, $t117, $t118);
do {
$t119 = $l3 + 32; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l4 = unpack('V', $__astroPHP_M, $t119)[1];
$t120 = ($l4 === 4294967295);
if ($t120) { break 1; }
$t121 = ($l4 === 0);
if ($t121) { break 1; }
$t122 = $l3 + 36; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
C84::f84(unpack('V', $__astroPHP_M, $t122)[1], ($l4 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t123 = $l3; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l4 = unpack('V', $__astroPHP_M, $t123)[1];
do {
do {
$t124 = $l5 & 1;
if ($t124) { break 1; }
$l6 = (2 - $l5) & 0xFFFFFFFF;
do {
do {
$t125 = ($l4 === 4294967295);
if ($t125) { break 1; }
$t126 = $l3 + 8; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$l4 = (int)(((unpack('V', $__astroPHP_M, $t126)[1]) === 0));
break 2;
} while (false);
$t127 = $l3 + 4; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l4 = (unpack('V', $__astroPHP_M, $t127)[1]) ^ 1;
} while (false);
$l4 = ($l4) ? 1 : $l6;
break 2;
} while (false);
$t128 = (($l3 + ((($l4 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t129 = 0; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
do {
$t130 = ($l4 !== 4294967295);
if ($t130) { break 1; }
$t131 = $l3 + 4; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$t132 = unpack('V', $__astroPHP_M, $t131)[1];
if ($t132) { break 1; }
$t133 = $l3; $t134 = 4294967295; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
__st64($__astroPHP_M, $t133, $t134);
} while (false);
C984::f984($l3);
$l4 = 1;
} while (false);
$t135 = $l3 + 8; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$t136 = $l0 + 8; $t137 = unpack('V', $__astroPHP_M, $t135)[1]; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l3; if ($t138 < 0 || $t138 + 8 > $__astroPHP_N) __oob($t138);
$t139 = $l0; $t140 = unpack('P', $__astroPHP_M, $t138)[1]; if ($t139 < 0 || $t139 + 8 > $__astroPHP_N) __oob($t139);
__st64($__astroPHP_M, $t139, $t140);
$t141 = $l0 + 12; $t142 = $l4; if ($t141 < 0 || $t141 + 1 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255);
break 4;
} while (false);
$t143 = 0 + 1105504; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
$t144 = $l0 + 8; $t145 = unpack('P', $__astroPHP_M, $t143)[1]; if ($t144 < 0 || $t144 + 8 > $__astroPHP_N) __oob($t144);
__st64($__astroPHP_M, $t144, $t145);
$t146 = 0 + 1105496; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
$t147 = $l0; $t148 = unpack('P', $__astroPHP_M, $t146)[1]; if ($t147 < 0 || $t147 + 8 > $__astroPHP_N) __oob($t147);
__st64($__astroPHP_M, $t147, $t148);
$t149 = ($l8 === 4294967295);
if ($t149) { break 2; }
$t150 = ($l8 === 0);
if ($t150) { break 2; }
$t151 = $l2 + 4; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
C84::f84(unpack('V', $__astroPHP_M, $t151)[1], ($l8 << (2 & 31)) & 0xFFFFFFFF, 4);
break 2;
} while (false);
$t152 = $l1 + 8; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$t153 = $l3 + 24; $t154 = unpack('V', $__astroPHP_M, $t152)[1]; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l1; if ($t155 < 0 || $t155 + 8 > $__astroPHP_N) __oob($t155);
$t156 = $l3 + 16; $t157 = unpack('P', $__astroPHP_M, $t155)[1]; if ($t156 < 0 || $t156 + 8 > $__astroPHP_N) __oob($t156);
__st64($__astroPHP_M, $t156, $t157);
$t158 = $l2 + 8; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$t159 = $l3 + 40; $t160 = unpack('V', $__astroPHP_M, $t158)[1]; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$__astroPHP_M[$t159] = chr($t160 & 255); $__astroPHP_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroPHP_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroPHP_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l2; if ($t161 < 0 || $t161 + 8 > $__astroPHP_N) __oob($t161);
$t162 = $l3 + 32; $t163 = unpack('P', $__astroPHP_M, $t161)[1]; if ($t162 < 0 || $t162 + 8 > $__astroPHP_N) __oob($t162);
__st64($__astroPHP_M, $t162, $t163);
C995::f995(($l3 + 16) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
$t164 = $l3 + 24; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$t165 = $l3 + 8; $t166 = unpack('V', $__astroPHP_M, $t164)[1]; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l3 + 16; if ($t167 < 0 || $t167 + 8 > $__astroPHP_N) __oob($t167);
$t168 = $l3; $t169 = unpack('P', $__astroPHP_M, $t167)[1]; if ($t168 < 0 || $t168 + 8 > $__astroPHP_N) __oob($t168);
__st64($__astroPHP_M, $t168, $t169);
do {
$t170 = $l3 + 32; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$l4 = unpack('V', $__astroPHP_M, $t170)[1];
$t171 = ($l4 === 4294967295);
if ($t171) { break 1; }
$t172 = ($l4 === 0);
if ($t172) { break 1; }
$t173 = $l3 + 36; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
C84::f84(unpack('V', $__astroPHP_M, $t173)[1], ($l4 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t174 = $l3; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$l4 = unpack('V', $__astroPHP_M, $t174)[1];
do {
do {
$t175 = ($l5 === 1);
if ($t175) { break 1; }
do {
do {
$t176 = ($l4 === 4294967295);
if ($t176) { break 1; }
$t177 = $l3 + 8; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$l4 = (int)(((unpack('V', $__astroPHP_M, $t177)[1]) === 0));
break 2;
} while (false);
$t178 = $l3 + 4; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$l4 = (unpack('V', $__astroPHP_M, $t178)[1]) ^ 1;
} while (false);
$l4 = ($l4) ? 1 : $l5;
break 2;
} while (false);
$t179 = (($l3 + ((($l4 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t180 = 0; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$__astroPHP_M[$t179] = chr($t180 & 255); $__astroPHP_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroPHP_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroPHP_M[$t179 + 3] = chr(($t180 >> 24) & 255);
do {
$t181 = ($l4 !== 4294967295);
if ($t181) { break 1; }
$t182 = $l3 + 4; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$t183 = unpack('V', $__astroPHP_M, $t182)[1];
if ($t183) { break 1; }
$t184 = $l3; $t185 = 4294967295; if ($t184 < 0 || $t184 + 8 > $__astroPHP_N) __oob($t184);
__st64($__astroPHP_M, $t184, $t185);
} while (false);
C984::f984($l3);
$l4 = 1;
} while (false);
$t186 = $l3 + 8; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$t187 = $l0 + 8; $t188 = unpack('V', $__astroPHP_M, $t186)[1]; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$__astroPHP_M[$t187] = chr($t188 & 255); $__astroPHP_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroPHP_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroPHP_M[$t187 + 3] = chr(($t188 >> 24) & 255);
$t189 = $l3; if ($t189 < 0 || $t189 + 8 > $__astroPHP_N) __oob($t189);
$t190 = $l0; $t191 = unpack('P', $__astroPHP_M, $t189)[1]; if ($t190 < 0 || $t190 + 8 > $__astroPHP_N) __oob($t190);
__st64($__astroPHP_M, $t190, $t191);
$t192 = $l0 + 12; $t193 = $l4; if ($t192 < 0 || $t192 + 1 > $__astroPHP_N) __oob($t192);
$__astroPHP_M[$t192] = chr($t193 & 255);
break 2;
} while (false);
$t194 = $l1; if ($t194 < 0 || $t194 + 4 > $__astroPHP_N) __oob($t194);
$l4 = unpack('V', $__astroPHP_M, $t194)[1];
$t195 = ($l4 === 4294967295);
if ($t195) { break 1; }
$t196 = ($l4 === 0);
if ($t196) { break 1; }
$t197 = $l1 + 4; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
C84::f84(unpack('V', $__astroPHP_M, $t197)[1], ($l4 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
