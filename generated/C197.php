<?php
namespace AstroPHP\Internal\Generated;
final class C197 {
public static function f197($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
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
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$l4 = 0;
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = (((($l5 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t2) { break 1; }
$t3 = C212::f212($l5);
$l4 = $t3 ^ 1;
} while (false);
C649::f649(($l2 + 32) & 0xFFFFFFFF, $l1);
$t4 = $l2 + 40; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l6 = ord($__astroPHP_M[$t4]);
$t5 = $l2 + 36; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l7 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2 + 32; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l8 = ord($__astroPHP_M[$t6]);
do {
do {
do {
do {
do {
$t7 = $l4;
if ($t7) { break 1; }
$l4 = $l5 & 255;
$t8 = ($l4 === 5);
if ($t8) { break 1; }
$t9 = ($l4 !== 88);
if ($t9) { break 2; }
} while (false);
$t10 = $l1 + 296; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) === 99);
if ($t11) { break 1; }
do {
$t12 = (($l8 & 255) !== 64);
if ($t12) { break 1; }
$t13 = $l1 + 553; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = $l7; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l7 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
C495::f495($l1, $l5, ord($__astroPHP_M[$t13]), unpack('V', $__astroPHP_M, $t14)[1], unpack('V', $__astroPHP_M, $t15)[1]);
$t16 = $l7 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l9 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l7; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l10 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l1 + 544; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l5 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l7 + 16; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l2 + 40; $t21 = unpack('V', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l7 + 8; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l2 + 32; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
do {
do {
$t25 = $l5 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l11 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l11 + 16; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l12 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l12 >= 28);
if ($t27) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l12 = (($l12 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t28 = $l11; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = ($l12 < (unpack('V', $__astroPHP_M, $t28)[1]));
if ($t29) { break 1; }
$t30 = $l11 + 16; $t31 = $l12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$l4 = $l12;
} while (false);
$l11 = $l4;
$l4 = $l11;
do {
$t32 = $l11;
if ($t32) { break 1; }
$t33 = C1786::f1786($l5, 4, 28);
$l4 = $t33;
} while (false);
$l4 = $l4;
$t34 = ($l4 === 0);
if ($t34) { break 5; }
$t35 = $l4 + 4; $t36 = $l9; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l4; $t38 = $l10; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l4 + 20; $t40 = 4294967295; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l2 + 32; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l4 + 8; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l2 + 40; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l4 + 16; $t46 = unpack('V', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l1 + 553; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$l5 = ord($__astroPHP_M[$t47]);
$t48 = $l1 + 553; $t49 = $l5 | 1; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255);
C710::f710(($l2 + 24) & 0xFFFFFFFF, $l1, $l3, 0, $l4);
$t50 = $l2 + 28; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l11 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l2 + 24; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$l4 = ord($__astroPHP_M[$t51]);
$t52 = $l1 + 553; $t53 = $l5; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255);
$l4 = $l4;
$l5 = $l11;
$l11 = 1;
break 3;
} while (false);
C138::f138($l1);
$t54 = $l1 + 544; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
C1597::f1597($l0, unpack('V', $__astroPHP_M, $t54)[1]);
break 3;
} while (false);
do {
$t55 = $l1 + 296; if ($t55 < 0 || $t55 + 1 > $__astroPHP_N) __oob($t55);
$t56 = ((ord($__astroPHP_M[$t55])) === 99);
if ($t56) { break 1; }
C149::f149($l1, 99);
} while (false);
$t57 = $l1 + 292; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = $l1 + 548; $t59 = unpack('V', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t60 = $l2 + 32; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$l17 = unpack('P', $__astroPHP_M, $t60)[1];
$t61 = $l2 + 40; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
$t62 = $l1 + 296; $t63 = unpack('P', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
$t64 = $l1 + 288; $t65 = $l17; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
C204::f204(($l2 + 16) & 0xFFFFFFFF, $l1);
$t66 = $l2 + 20; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l5 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = $l2 + 16; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$l11 = ord($__astroPHP_M[$t67]);
$t68 = $l1 + 553; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$l9 = ord($__astroPHP_M[$t68]);
$t69 = $l1 + 553; $t70 = $l9 | 1; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255);
do {
do {
$t71 = $l1 + 296; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
$t72 = (((((unpack('P', $__astroPHP_M, $t71)[1]) & 0xFFFFFFFF)) & 255) === 103);
if ($t72) { break 1; }
$l11 = $l11;
$l5 = $l5;
break 2;
} while (false);
$t73 = $l1 + 288; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$t74 = $l1 + 548; $t75 = __shru64((unpack('P', $__astroPHP_M, $t73)[1]), 32); if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t76 = $l2 + 32; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$l18 = unpack('P', $__astroPHP_M, $t76)[1];
$t77 = $l2 + 40; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$t78 = $l1 + 296; $t79 = unpack('P', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = $l1 + 288; $t81 = $l18; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
__st64($__astroPHP_M, $t80, $t81);
C177::f177(($l2 + 8) & 0xFFFFFFFF, $l1, 1);
$t82 = $l1 + 548; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l12 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l2 + 12; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l13 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = $l2 + 8; if ($t84 < 0 || $t84 + 1 > $__astroPHP_N) __oob($t84);
$l14 = ord($__astroPHP_M[$t84]);
do {
do {
$t85 = $l1 + 544; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l15 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = $l15 + 8; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l10 = unpack('V', $__astroPHP_M, $t86)[1];
$t87 = $l10 + 16; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l16 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = ($l16 >= 28);
if ($t88) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l16 = (($l16 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t89 = $l10; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = ($l16 < (unpack('V', $__astroPHP_M, $t89)[1]));
if ($t90) { break 1; }
$t91 = $l10 + 16; $t92 = $l16; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$l4 = $l16;
} while (false);
$l10 = $l4;
$l4 = $l10;
do {
$t93 = $l10;
if ($t93) { break 1; }
$t94 = C1786::f1786($l15, 4, 28);
$l4 = $t94;
} while (false);
$l4 = $l4;
$t95 = ($l4 === 0);
if ($t95) { break 4; }
$t96 = $l4 + 24; $t97 = 4294967295; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l4 + 20; $t99 = $l13; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l4 + 16; $t101 = $l14; if ($t100 < 0 || $t100 + 1 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255);
$t102 = $l4 + 12; $t103 = $l5; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l4 + 8; $t105 = $l11; if ($t104 < 0 || $t104 + 1 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255);
$t106 = $l4 + 4; $t107 = $l12; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l4; $t109 = ($l17 & 0xFFFFFFFF); if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$l11 = 3;
$l5 = $l4;
} while (false);
$t110 = $l1 + 553; $t111 = $l9; if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255);
$l4 = $l11;
$l5 = $l5;
$l11 = 0;
} while (false);
$t112 = $l0 + 29; $t113 = $l6; if ($t112 < 0 || $t112 + 1 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255);
$t114 = $l0 + 28; $t115 = $l11; if ($t114 < 0 || $t114 + 1 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255);
$t116 = $l0 + 24; $t117 = 4294967295; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l0 + 16; $t119 = $l4; if ($t118 < 0 || $t118 + 1 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255);
$t120 = $l0 + 12; $t121 = $l7; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l0 + 8; $t123 = $l8; if ($t122 < 0 || $t122 + 1 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255);
$t124 = $l0; $t125 = $l3; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l0 + 20; $t127 = $l5; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l1 + 548; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$t129 = $l0 + 4; $t130 = unpack('V', $__astroPHP_M, $t128)[1]; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
