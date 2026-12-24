<?php
namespace AstroPHP\Internal\Generated;
final class C587 {
public static function f587($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l1 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l5 = ord($__astroPHP_M[$t0]);
$t1 = $l2 + 16; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l6 = ord($__astroPHP_M[$t1]);
$l7 = ($l5 & 4294967289) | (($l6 << (2 & 31)) & 0xFFFFFFFF);
$t2 = $l1 + 553; $t3 = $l7; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l8 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l9 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l10 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l11 = unpack('V', $__astroPHP_M, $t7)[1];
do {
do {
do {
$t8 = $l1 + 296; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l12 = ord($__astroPHP_M[$t8]);
$t9 = ($l12 !== 109);
if ($t9) { break 1; }
$t10 = C609::f609($l1);
$l2 = $t10;
break 2;
} while (false);
$t11 = $l1 + 553; $t12 = $l7 & 125; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
C177::f177(($l4 + 16) & 0xFFFFFFFF, $l1, $l3);
$t13 = $l4 + 16; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l3 = ord($__astroPHP_M[$t13]);
$t14 = $l4 + 20; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l13 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l1 + 553; $t16 = $l7; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l4 + 28; $t18 = $l13; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l4 + 24; $t20 = $l3; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
C1504::f1504(($l4 + 8) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t21 = $l4 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l14 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l4 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l15 = unpack('V', $__astroPHP_M, $t22)[1];
do {
do {
$t23 = $l1 + 544; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l16 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l16 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l7 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l7 + 16; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l17 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = ($l17 >= 20);
if ($t26) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
$l17 = (($l17 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t27 = $l7; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ($l17 < (unpack('V', $__astroPHP_M, $t27)[1]));
if ($t28) { break 1; }
$t29 = $l7 + 16; $t30 = $l17; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$l2 = $l17;
} while (false);
$l7 = $l2;
$l2 = $l7;
do {
$t31 = $l7;
if ($t31) { break 1; }
$t32 = C1786::f1786($l16, 4, 20);
$l2 = $t32;
} while (false);
$l2 = $l2;
$t33 = ($l2 === 0);
if ($t33) { break 2; }
$t34 = $l2 + 16; $t35 = 4294967295; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 12; $t37 = $l13; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l2 + 8; $t39 = $l3; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255);
$t40 = $l2 + 4; $t41 = $l14; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l2; $t43 = $l15; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
do {
do {
$t44 = $l1 + 544; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l7 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l7 + 8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l13 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l13 + 16; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l17 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = ($l17 >= 8);
if ($t47) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l17 = (($l17 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t48 = $l13; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = ($l17 < (unpack('V', $__astroPHP_M, $t48)[1]));
if ($t49) { break 1; }
$t50 = $l13 + 16; $t51 = $l17; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$l3 = $l17;
} while (false);
$l13 = $l3;
$l3 = $l13;
do {
$t52 = $l13;
if ($t52) { break 1; }
$t53 = C1786::f1786($l7, 4, 8);
$l3 = $t53;
} while (false);
$l3 = $l3;
$t54 = ($l3 === 0);
if ($t54) { break 2; }
$t55 = $l3 + 4; $t56 = $l2; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l3; $t58 = 6; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
do {
do {
$t59 = $l7 + 8; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l13 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l13 + 16; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l17 = unpack('V', $__astroPHP_M, $t60)[1];
$t61 = ($l17 >= 44);
if ($t61) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
$l17 = (($l17 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t62 = $l13; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = ($l17 < (unpack('V', $__astroPHP_M, $t62)[1]));
if ($t63) { break 1; }
$t64 = $l13 + 16; $t65 = $l17; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$l2 = $l17;
} while (false);
$l13 = $l2;
$l2 = $l13;
do {
$t66 = $l13;
if ($t66) { break 1; }
$t67 = C1786::f1786($l7, 4, 44);
$l2 = $t67;
} while (false);
$l2 = $l2;
$t68 = ($l2 === 0);
if ($t68) { break 2; }
$t69 = $l2 + 40; $t70 = 4294967295; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l2 + 36; $t72 = $l7; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l2 + 28; $t74 = 4294967297; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
__st64($__astroPHP_M, $t73, $t74);
$t75 = $l2 + 24; $t76 = $l3; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l2 + 20; $t78 = $l7; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l2 + 16; $t80 = 0; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l2 + 8; $t82 = 4; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
__st64($__astroPHP_M, $t81, $t82);
$t83 = $l2 + 4; $t84 = $l14; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l2; $t86 = $l15; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$l2 = $l2;
} while (false);
$l7 = $l2;
$t87 = $l1 + 553; if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$t88 = $l1 + 553; $t89 = ((ord($__astroPHP_M[$t87])) & 249) | ($l5 & 6); if ($t88 < 0 || $t88 + 1 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255);
$t90 = $l1 + 548; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l5 = unpack('V', $__astroPHP_M, $t90)[1];
do {
do {
$t91 = $l1 + 544; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l13 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = $l13 + 8; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l2 = unpack('V', $__astroPHP_M, $t92)[1];
$t93 = $l2 + 16; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l3 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = ($l3 >= 36);
if ($t94) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l3 = (($l3 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t95 = $l2; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$t96 = ($l3 < (unpack('V', $__astroPHP_M, $t95)[1]));
if ($t96) { break 1; }
$t97 = $l2 + 16; $t98 = $l3; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$l1 = $l3;
} while (false);
$l2 = $l1;
$l1 = $l2;
do {
$t99 = $l2;
if ($t99) { break 1; }
$t100 = C1786::f1786($l13, 4, 36);
$l1 = $t100;
} while (false);
$l1 = $l1;
$t101 = ($l1 === 0);
if ($t101) { break 1; }
$t102 = $l1 + 34; $t103 = 0; if ($t102 < 0 || $t102 + 2 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255);
$t104 = $l1 + 33; $t105 = $l6; if ($t104 < 0 || $t104 + 1 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255);
$t106 = $l1 + 24; $t107 = 4294967295; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
__st64($__astroPHP_M, $t106, $t107);
$t108 = $l1 + 20; $t109 = $l7; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l1 + 16; $t111 = $l9; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l1 + 12; $t113 = $l10; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l1 + 8; $t115 = $l11; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l1 + 4; $t117 = $l5; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l1; $t119 = $l8; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l1 + 32; $t121 = (int)(($l12 !== 109)); if ($t120 < 0 || $t120 + 1 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255);
$t122 = $l0 + 4; $t123 = $l1; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l0; $t125 = 11; if ($t124 < 0 || $t124 + 1 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255);
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
