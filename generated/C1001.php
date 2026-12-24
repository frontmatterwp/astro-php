<?php
namespace AstroPHP\Internal\Generated;
final class C1001 {
public static function f1001($l0, $l1, $l2) {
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
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l5 === 4294967295);
if ($t9) { break 2; }
$t10 = ($l5 === 0);
if ($t10) { break 2; }
$t11 = $l2 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
C84::f84(unpack('V', $__astroPHP_M, $t11)[1], ($l5 << (2 & 31)) & 0xFFFFFFFF, 4);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t12 = $l1 + 12; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l6 = ord($__astroPHP_M[$t12]);
$t13 = $l6;
if ($t13 === 0) { break 2; } elseif ($t13 === 1) { break 1; } elseif ($t13 === 2) { break 3; } else { break 2; }
} while (false);
$t14 = $l2 + 8; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = $l0 + 8; $t16 = unpack('P', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l2; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l0; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
break 5;
} while (false);
$t20 = ($l4 === 0);
if ($t20) { break 2; }
break 3;
} while (false);
$t21 = ($l4 === 0);
if ($t21) { break 2; }
} while (false);
do {
do {
do {
$t22 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l5 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l2; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l7 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = (((($l5 === 4294967295)) ? 1 : $l5) >= ((($l7 === 4294967295)) ? 1 : $l7));
if ($t24) { break 1; }
$t25 = $l2 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l3 + 40; $t27 = unpack('V', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l3 + 32; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
C983::f983(($l3 + 32) & 0xFFFFFFFF, $l1);
$t31 = $l3 + 40; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l3 + 24; $t33 = unpack('V', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l3 + 32; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l3 + 16; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$l2 = $l1;
$l8 = $l5;
$t37 = ((($l5 + 4294967295) & 0xFFFFFFFF) < 4294967294);
if ($t37) { break 2; }
break 3;
} while (false);
$t38 = $l1 + 8; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l3 + 40; $t40 = unpack('V', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l3 + 32; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
C983::f983(($l3 + 32) & 0xFFFFFFFF, $l2);
$t44 = $l3 + 40; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l3 + 24; $t46 = unpack('V', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l3 + 32; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l3 + 16; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$l2 = $l2;
$l8 = $l7;
$t50 = ((($l7 + 4294967295) & 0xFFFFFFFF) > 4294967293);
if ($t50) { break 2; }
} while (false);
$t51 = $l2 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
C84::f84(unpack('V', $__astroPHP_M, $t51)[1], ($l8 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t52 = $l3 + 16; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l5 = unpack('V', $__astroPHP_M, $t52)[1];
do {
do {
$t53 = ($l6 === 1);
if ($t53) { break 1; }
do {
do {
$t54 = ($l5 === 4294967295);
if ($t54) { break 1; }
$t55 = $l3 + 24; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l5 = (int)(((unpack('V', $__astroPHP_M, $t55)[1]) === 0));
break 2;
} while (false);
$t56 = $l3 + 20; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l5 = (unpack('V', $__astroPHP_M, $t56)[1]) ^ 1;
} while (false);
$l5 = ($l5) ? 1 : $l6;
break 2;
} while (false);
$t57 = (((($l3 + 16) & 0xFFFFFFFF) + ((($l5 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t58 = 0; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
do {
$t59 = ($l5 !== 4294967295);
if ($t59) { break 1; }
$t60 = $l3 + 20; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = unpack('V', $__astroPHP_M, $t60)[1];
if ($t61) { break 1; }
$t62 = $l3 + 16; $t63 = 4294967295; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
} while (false);
C984::f984(($l3 + 16) & 0xFFFFFFFF);
$l5 = 1;
} while (false);
$t64 = $l3 + 24; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = $l0 + 8; $t66 = unpack('V', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l3 + 16; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
$t68 = $l0; $t69 = unpack('P', $__astroPHP_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
$t70 = $l0 + 12; $t71 = $l5; if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255);
break 3;
} while (false);
do {
do {
$t72 = $l1; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = ((unpack('V', $__astroPHP_M, $t72)[1]) === 4294967295);
if ($t73) { break 1; }
$t74 = $l1 + 8; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l5 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = $l1 + 4; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l7 = unpack('V', $__astroPHP_M, $t75)[1];
break 2;
} while (false);
do {
$t76 = $l1 + 4; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = ((unpack('V', $__astroPHP_M, $t76)[1]) === 1);
if ($t77) { break 1; }
$l5 = 0;
$l7 = 4;
break 2;
} while (false);
$l5 = 1;
$l7 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l9 = $l7;
$l7 = $l5;
do {
do {
$t78 = $l2; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l10 = unpack('V', $__astroPHP_M, $t78)[1];
$t79 = ($l10 === 4294967295);
if ($t79) { break 1; }
$t80 = $l2 + 8; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l5 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l2 + 4; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l8 = unpack('V', $__astroPHP_M, $t81)[1];
break 2;
} while (false);
do {
$t82 = $l2 + 4; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = ((unpack('V', $__astroPHP_M, $t82)[1]) === 1);
if ($t83) { break 1; }
$l5 = 0;
$l8 = 4;
break 2;
} while (false);
$l5 = 1;
$l8 = ($l2 + 8) & 0xFFFFFFFF;
} while (false);
$l11 = $l8;
do {
do {
$l5 = $l5;
$t84 = ($l7 === $l5);
if ($t84) { break 1; }
$l5 = (((int)(($l7 > $l5))) - ((int)(($l7 < $l5)))) & 0xFFFFFFFF;
break 2;
} while (false);
$l5 = ($l11 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l12 = $l5;
$l5 = $l5;
$l7 = ($l9 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$l12 = $l12;
do {
$l8 = $l7;
$l13 = (int)(($l9 === $l8));
$t85 = ($l13 === 0);
if ($t85) { break 1; }
$l14 = $l12;
break 3;
} while (false);
$l15 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l7 = ($l5 + 4294967292) & 0xFFFFFFFF;
do {
do {
$l14 = (int)(($l11 === $l5));
$t86 = ($l14 === 0);
if ($t86) { break 1; }
$l16 = 1;
$l17 = 0;
break 2;
} while (false);
$t87 = $l15; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l16 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = $l7; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l17 = unpack('V', $__astroPHP_M, $t88)[1];
$t89 = (((int)(($l16 > $l17))) - ((int)(($l16 < $l17)))) & 0xFFFFFFFF;
$l17 = (int)(($l16 === $l17));
$l16 = ($l17) ? 4294967294 : $t89;
$l17 = $l17;
} while (false);
$l18 = ($l14) ? $l12 : $l7;
$l12 = $l18;
$l5 = ($l14) ? $l5 : $l7;
$l7 = ($l13) ? $l8 : $l15;
$l14 = $l18;
$l15 = $l16;
$t90 = $l17;
if ($t90) { continue 1; }
break;
}
} while (false);
$l7 = $l14;
$l5 = $l15;
$t91 = ($l9 !== $l8);
if ($t91) { break 1; }
$l5 = (($l11 !== $l7)) ? 4294967295 : 0;
} while (false);
do {
do {
do {
$t92 = $l5 & 255;
if ($t92 === 0) { break 2; } elseif ($t92 === 1) { break 3; } else { break 1; }
} while (false);
$t93 = $l2 + 8; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = $l3 + 24; $t95 = unpack('V', $__astroPHP_M, $t93)[1]; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l2; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
$t97 = $l3 + 16; $t98 = unpack('P', $__astroPHP_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
__st64($__astroPHP_M, $t97, $t98);
$t99 = $l1 + 8; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$t100 = $l3 + 40; $t101 = unpack('V', $__astroPHP_M, $t99)[1]; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l1; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
$t103 = $l3 + 32; $t104 = unpack('P', $__astroPHP_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
__st64($__astroPHP_M, $t103, $t104);
C995::f995(($l3 + 16) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
$t105 = $l3 + 24; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l7 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = $l3 + 20; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l2 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = $l3 + 16; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l5 = unpack('V', $__astroPHP_M, $t107)[1];
do {
$t108 = $l3 + 32; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l8 = unpack('V', $__astroPHP_M, $t108)[1];
$t109 = ($l8 === 4294967295);
if ($t109) { break 1; }
$t110 = ($l8 === 0);
if ($t110) { break 1; }
$t111 = $l3 + 36; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
C84::f84(unpack('V', $__astroPHP_M, $t111)[1], ($l8 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
do {
do {
$t112 = ($l5 === 4294967295);
if ($t112) { break 1; }
$l8 = (int)(($l7 === 0));
break 2;
} while (false);
$l8 = $l2 ^ 1;
} while (false);
$t113 = $l0 + 8; $t114 = $l7; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l0 + 4; $t116 = $l2; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l0; $t118 = $l5; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l0 + 12; $t120 = ($l8 & 1) ? 1 : $l4; if ($t119 < 0 || $t119 + 1 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255);
break 4;
} while (false);
$t121 = 0 + 1105504; if ($t121 < 0 || $t121 + 8 > $__astroPHP_N) __oob($t121);
$t122 = $l0 + 8; $t123 = unpack('P', $__astroPHP_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
__st64($__astroPHP_M, $t122, $t123);
$t124 = 0 + 1105496; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
$t125 = $l0; $t126 = unpack('P', $__astroPHP_M, $t124)[1]; if ($t125 < 0 || $t125 + 8 > $__astroPHP_N) __oob($t125);
__st64($__astroPHP_M, $t125, $t126);
$t127 = ($l10 === 4294967295);
if ($t127) { break 2; }
$t128 = ($l10 === 0);
if ($t128) { break 2; }
$t129 = $l2 + 4; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
C84::f84(unpack('V', $__astroPHP_M, $t129)[1], ($l10 << (2 & 31)) & 0xFFFFFFFF, 4);
break 2;
} while (false);
$t130 = $l1 + 8; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$t131 = $l3 + 24; $t132 = unpack('V', $__astroPHP_M, $t130)[1]; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l1; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
$t134 = $l3 + 16; $t135 = unpack('P', $__astroPHP_M, $t133)[1]; if ($t134 < 0 || $t134 + 8 > $__astroPHP_N) __oob($t134);
__st64($__astroPHP_M, $t134, $t135);
$t136 = $l2 + 8; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$t137 = $l3 + 40; $t138 = unpack('V', $__astroPHP_M, $t136)[1]; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255); $__astroPHP_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroPHP_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroPHP_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$t139 = $l2; if ($t139 < 0 || $t139 + 8 > $__astroPHP_N) __oob($t139);
$t140 = $l3 + 32; $t141 = unpack('P', $__astroPHP_M, $t139)[1]; if ($t140 < 0 || $t140 + 8 > $__astroPHP_N) __oob($t140);
__st64($__astroPHP_M, $t140, $t141);
C995::f995(($l3 + 16) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
$t142 = $l3 + 24; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$t143 = $l3 + 8; $t144 = unpack('V', $__astroPHP_M, $t142)[1]; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255); $__astroPHP_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroPHP_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroPHP_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l3 + 16; if ($t145 < 0 || $t145 + 8 > $__astroPHP_N) __oob($t145);
$t146 = $l3; $t147 = unpack('P', $__astroPHP_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
__st64($__astroPHP_M, $t146, $t147);
do {
$t148 = $l3 + 32; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$l5 = unpack('V', $__astroPHP_M, $t148)[1];
$t149 = ($l5 === 4294967295);
if ($t149) { break 1; }
$t150 = ($l5 === 0);
if ($t150) { break 1; }
$t151 = $l3 + 36; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
C84::f84(unpack('V', $__astroPHP_M, $t151)[1], ($l5 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t152 = $l3; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$l5 = unpack('V', $__astroPHP_M, $t152)[1];
do {
do {
$t153 = ($l6 === 1);
if ($t153) { break 1; }
do {
do {
$t154 = ($l5 === 4294967295);
if ($t154) { break 1; }
$t155 = $l3 + 8; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$l5 = (int)(((unpack('V', $__astroPHP_M, $t155)[1]) === 0));
break 2;
} while (false);
$t156 = $l3 + 4; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$l5 = (unpack('V', $__astroPHP_M, $t156)[1]) ^ 1;
} while (false);
$l5 = ($l5) ? 1 : $l6;
break 2;
} while (false);
$t157 = (($l3 + ((($l5 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t158 = 0; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255); $__astroPHP_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroPHP_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroPHP_M[$t157 + 3] = chr(($t158 >> 24) & 255);
do {
$t159 = ($l5 !== 4294967295);
if ($t159) { break 1; }
$t160 = $l3 + 4; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$t161 = unpack('V', $__astroPHP_M, $t160)[1];
if ($t161) { break 1; }
$t162 = $l3; $t163 = 4294967295; if ($t162 < 0 || $t162 + 8 > $__astroPHP_N) __oob($t162);
__st64($__astroPHP_M, $t162, $t163);
} while (false);
C984::f984($l3);
$l5 = 1;
} while (false);
$t164 = $l3 + 8; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$t165 = $l0 + 8; $t166 = unpack('V', $__astroPHP_M, $t164)[1]; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l3; if ($t167 < 0 || $t167 + 8 > $__astroPHP_N) __oob($t167);
$t168 = $l0; $t169 = unpack('P', $__astroPHP_M, $t167)[1]; if ($t168 < 0 || $t168 + 8 > $__astroPHP_N) __oob($t168);
__st64($__astroPHP_M, $t168, $t169);
$t170 = $l0 + 12; $t171 = $l5; if ($t170 < 0 || $t170 + 1 > $__astroPHP_N) __oob($t170);
$__astroPHP_M[$t170] = chr($t171 & 255);
break 2;
} while (false);
$t172 = $l1; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$l5 = unpack('V', $__astroPHP_M, $t172)[1];
$t173 = ($l5 === 4294967295);
if ($t173) { break 1; }
$t174 = ($l5 === 0);
if ($t174) { break 1; }
$t175 = $l1 + 4; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
C84::f84(unpack('V', $__astroPHP_M, $t175)[1], ($l5 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
