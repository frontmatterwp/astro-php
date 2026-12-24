<?php
namespace AstroPHP\Internal\Generated;
final class C1672 {
public static function f1672($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 >= $l4);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = ((unpack('V', $__astroPHP_M, $t3)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = $l5 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 42);
if ($t5) { break 1; }
$t6 = $l5 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l1 + 24; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$t9 = $l1 + 20; $t10 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = ($l5 < $l4);
if ($t11) { break 2; }
$l4 = 1;
break 3;
} while (false);
$t12 = $l1 + 20; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l3 >= $l4);
if ($t13) { break 3; }
$t14 = $l1 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l5 = ((unpack('V', $__astroPHP_M, $t14)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t15 = $l5 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ((unpack('V', $__astroPHP_M, $t15)[1]) !== 43);
if ($t16) { break 3; }
$t17 = $l5 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l1 + 24; $t19 = unpack('V', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$t20 = $l1 + 20; $t21 = $l5; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = ($l5 < $l4);
if ($t22) { break 4; }
$l4 = 1;
break 5;
} while (false);
$l4 = 1;
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l5 = ((unpack('V', $__astroPHP_M, $t23)[1]) + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t24 = $l5 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ((unpack('V', $__astroPHP_M, $t24)[1]) !== 63);
if ($t25) { break 1; }
$t26 = $l5 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l1 + 24; $t28 = unpack('V', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1 + 20; $t30 = ($l3 + 2) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$l4 = 0;
} while (false);
$t31 = $l0 + 8; $t32 = 0; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = $l0; $t34 = 0; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = $l0 + 24; $t36 = $l4; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255);
break 19;
} while (false);
$t37 = $l1 + 20; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l3 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = ($l3 >= $l4);
if ($t38) { break 3; }
$t39 = $l1 + 4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l5 = ((unpack('V', $__astroPHP_M, $t39)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t40 = $l5 + 8; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ((unpack('V', $__astroPHP_M, $t40)[1]) !== 63);
if ($t41) { break 3; }
$t42 = $l5 + 4; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = $l1 + 24; $t44 = unpack('V', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$t45 = $l1 + 20; $t46 = $l5; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = ($l5 < $l4);
if ($t47) { break 4; }
$l4 = 1;
break 5;
} while (false);
$l4 = 1;
$t48 = $l1 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l5 = ((unpack('V', $__astroPHP_M, $t48)[1]) + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t49 = $l5 + 8; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = ((unpack('V', $__astroPHP_M, $t49)[1]) !== 63);
if ($t50) { break 1; }
$t51 = $l5 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = $l1 + 24; $t53 = unpack('V', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 20; $t55 = ($l3 + 2) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$l4 = 0;
} while (false);
$t56 = $l0 + 24; $t57 = $l4; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255);
$t58 = $l0 + 8; $t59 = 0; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$t60 = $l0; $t61 = 1; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
break 16;
} while (false);
$t62 = $l1 + 20; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l6 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = ($l6 >= $l4);
if ($t63) { break 7; }
$t64 = $l1 + 4; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l3 = ((unpack('V', $__astroPHP_M, $t64)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t65 = $l3 + 8; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = ((unpack('V', $__astroPHP_M, $t65)[1]) !== 123);
if ($t66) { break 7; }
$t67 = $l1 + 24; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l7 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = $l3 + 4; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l8 = unpack('V', $__astroPHP_M, $t68)[1];
$t69 = $l1 + 24; $t70 = $l8; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$l9 = ($l6 + 1) & 0xFFFFFFFF;
$t71 = $l1 + 20; $t72 = $l9; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$l12 = 0;
$l3 = 1;
$t73 = ($l9 >= $l4);
if ($t73) { break 5; }
$t74 = $l1 + 4; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l3 = ((((($l6 << (4 & 31)) & 0xFFFFFFFF) + (unpack('V', $__astroPHP_M, $t74)[1])) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF;
$l13 = 0;
$l10 = $l9;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l10;
$l14 = $l12;
$l12 = $l13;
$l3 = $l3;
$t75 = (($l3 + 4) & 0xFFFFFFFF); if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l10 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = (((($l10 ^ 55296) + 4294965248) & 0xFFFFFFFF) > 1112063);
if ($t76) { break 5; }
$l10 = ($l10 + 4294967248) & 0xFFFFFFFF;
$t77 = ($l10 > 9);
if ($t77) { break 5; }
C1942::f1942($l2, $l12, 0, 10, 0);
$t78 = $l2 + 8; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$l11 = (int)(((unpack('P', $__astroPHP_M, $t78)[1]) !== 0));
$t79 = $l11;
if ($t79) { break 2; }
$t80 = $l2; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
$l12 = ($l11) ? $l14 : (unpack('P', $__astroPHP_M, $t80)[1]);
$l14 = __add64($l12, $l10);
$t81 = __ltu64($l14, $l12);
if ($t81) { break 2; }
$t82 = $l3; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = $l1 + 24; $t84 = unpack('V', $__astroPHP_M, $t82)[1]; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t85 = $l1 + 20; $t86 = $l5; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$l13 = $l14;
$l12 = $l12;
$l10 = $l5;
$t87 = ($l4 !== $l5);
if ($t87) { continue 1; }
break;
}
$l12 = $l14;
$l4 = $l4;
break 5;
} while (false);
$l12 = 0;
$t88 = $l1 + 56; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l4 = unpack('V', $__astroPHP_M, $t88)[1];
$t89 = $l1 + 24; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = C1663::f1663(($l4 + $l8) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroPHP_M, $t89)[1])) & 0xFFFFFFFF, 1117058, 7);
$l4 = $t90;
$l3 = 1;
$l13 = 2;
break 6;
} while (false);
$l4 = 1;
$t91 = $l1 + 4; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l5 = ((unpack('V', $__astroPHP_M, $t91)[1]) + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t92 = $l5 + 8; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$t93 = ((unpack('V', $__astroPHP_M, $t92)[1]) !== 63);
if ($t93) { break 1; }
$t94 = $l5 + 4; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$t95 = $l1 + 24; $t96 = unpack('V', $__astroPHP_M, $t94)[1]; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l1 + 20; $t98 = ($l3 + 2) & 0xFFFFFFFF; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$l4 = 0;
} while (false);
$t99 = $l0 + 24; $t100 = $l4; if ($t99 < 0 || $t99 + 1 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255);
$t101 = $l0 + 16; $t102 = 1; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
__st64($__astroPHP_M, $t101, $t102);
$t103 = $l0 + 8; $t104 = 1; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
__st64($__astroPHP_M, $t103, $t104);
$t105 = $l0; $t106 = 0; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
__st64($__astroPHP_M, $t105, $t106);
break 13;
} while (false);
$l12 = $l12;
$l4 = $l5;
} while (false);
$l12 = $l12;
$l3 = (int)(($l4 === $l9));
} while (false);
$l13 = $l12;
do {
$t107 = ($l3 === 0);
if ($t107) { break 1; }
$t108 = $l1 + 24; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$t109 = ((unpack('V', $__astroPHP_M, $t108)[1]) !== $l8);
if ($t109) { break 1; }
$l12 = 0;
$l3 = 0;
$l13 = 0;
break 2;
} while (false);
$l12 = $l13 & -4294967296;
$l4 = ($l13 & 0xFFFFFFFF);
$l3 = 0;
$l13 = 1;
} while (false);
$l13 = $l13;
$l4 = $l4;
$l12 = $l12;
do {
$t110 = ($l3 === 0);
if ($t110) { break 1; }
$t111 = $l0 + 8; $t112 = -1; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
__st64($__astroPHP_M, $t111, $t112);
$t113 = $l0; $t114 = $l4; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
break 10;
} while (false);
do {
$t115 = (((($l13 & 0xFFFFFFFF)) & 1) === 0);
if ($t115) { break 1; }
$l14 = $l12 | $l4;
do {
$t116 = $l1 + 20; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$l3 = unpack('V', $__astroPHP_M, $t116)[1];
$t117 = $l1 + 8; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l4 = unpack('V', $__astroPHP_M, $t117)[1];
$t118 = ($l3 >= $l4);
if ($t118) { break 1; }
$t119 = $l1 + 4; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l5 = ((unpack('V', $__astroPHP_M, $t119)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t120 = $l5 + 8; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$t121 = ((unpack('V', $__astroPHP_M, $t120)[1]) !== 125);
if ($t121) { break 1; }
$t122 = $l5 + 4; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$t123 = $l1 + 24; $t124 = unpack('V', $__astroPHP_M, $t122)[1]; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l1 + 20; $t126 = ($l3 + 1) & 0xFFFFFFFF; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = __ltu64(9007199254740991, $l12);
if ($t127) { break 9; }
$t128 = $l1 + 20; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$l3 = unpack('V', $__astroPHP_M, $t128)[1];
$t129 = ($l3 < $l4);
if ($t129) { break 7; }
$l4 = 1;
break 8;
} while (false);
$t130 = $l1 + 20; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l3 = unpack('V', $__astroPHP_M, $t130)[1];
$t131 = ($l3 >= $l4);
if ($t131) { break 1; }
$t132 = $l1 + 4; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$l5 = ((unpack('V', $__astroPHP_M, $t132)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t133 = $l5 + 8; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$t134 = ((unpack('V', $__astroPHP_M, $t133)[1]) !== 44);
if ($t134) { break 1; }
$t135 = $l5 + 4; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$t136 = $l1 + 24; $t137 = unpack('V', $__astroPHP_M, $t135)[1]; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$t138 = $l1 + 20; $t139 = $l5; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255); $__astroPHP_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroPHP_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroPHP_M[$t138 + 3] = chr(($t139 >> 24) & 255);
do {
$t140 = ($l5 >= $l4);
if ($t140) { break 1; }
$t141 = $l1 + 4; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$l5 = ((unpack('V', $__astroPHP_M, $t141)[1]) + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t142 = $l5 + 8; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$t143 = ((unpack('V', $__astroPHP_M, $t142)[1]) !== 125);
if ($t143) { break 1; }
$t144 = $l5 + 4; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$t145 = $l1 + 24; $t146 = unpack('V', $__astroPHP_M, $t144)[1]; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255); $__astroPHP_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroPHP_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroPHP_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l1 + 20; $t148 = ($l3 + 2) & 0xFFFFFFFF; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = __ltu64(9007199254740991, $l12);
if ($t149) { break 6; }
$t150 = $l1 + 20; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$l3 = unpack('V', $__astroPHP_M, $t150)[1];
$t151 = ($l3 < $l4);
if ($t151) { break 4; }
$l4 = 1;
break 5;
} while (false);
C1681::f1681(($l2 + 16) & 0xFFFFFFFF, $l1);
$t152 = $l2 + 24; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$l4 = unpack('V', $__astroPHP_M, $t152)[1];
do {
$t153 = $l2 + 16; if ($t153 < 0 || $t153 + 8 > $__astroPHP_N) __oob($t153);
$l13 = unpack('P', $__astroPHP_M, $t153)[1];
$t154 = ($l13 !== 2);
if ($t154) { break 1; }
$t155 = $l0 + 8; $t156 = -1; if ($t155 < 0 || $t155 + 8 > $__astroPHP_N) __oob($t155);
__st64($__astroPHP_M, $t155, $t156);
$t157 = $l0; $t158 = $l4; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255); $__astroPHP_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroPHP_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroPHP_M[$t157 + 3] = chr(($t158 >> 24) & 255);
break 11;
} while (false);
$t159 = ($l13 !== 1);
if ($t159) { break 1; }
$t160 = $l1 + 20; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$l3 = unpack('V', $__astroPHP_M, $t160)[1];
$t161 = $l1 + 8; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$l5 = unpack('V', $__astroPHP_M, $t161)[1];
$t162 = ($l3 >= $l5);
if ($t162) { break 1; }
$t163 = $l1 + 4; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$l10 = ((unpack('V', $__astroPHP_M, $t163)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t164 = $l10 + 8; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$t165 = ((unpack('V', $__astroPHP_M, $t164)[1]) !== 125);
if ($t165) { break 1; }
$t166 = $l2 + 28; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$l15 = unpack('V', $__astroPHP_M, $t166)[1];
$t167 = $l10 + 4; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$t168 = $l1 + 24; $t169 = unpack('V', $__astroPHP_M, $t167)[1]; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$__astroPHP_M[$t168] = chr($t169 & 255); $__astroPHP_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroPHP_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroPHP_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$t170 = $l1 + 20; $t171 = ($l3 + 1) & 0xFFFFFFFF; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$__astroPHP_M[$t170] = chr($t171 & 255); $__astroPHP_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroPHP_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroPHP_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$l15 = $l15 << (32 & 63);
$l16 = $l15 | $l4;
$t172 = __ltu64($l16, $l14);
if ($t172) { break 9; }
do {
$t173 = __ltu64(($l15 | $l12), 9007199254740992);
if ($t173) { break 1; }
$t174 = $l1 + 56; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$l4 = unpack('V', $__astroPHP_M, $t174)[1];
$t175 = $l1 + 24; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$t176 = C1682::f1682(($l4 + $l7) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroPHP_M, $t175)[1])) & 0xFFFFFFFF);
$l1 = $t176;
$t177 = $l0 + 8; $t178 = -1; if ($t177 < 0 || $t177 + 8 > $__astroPHP_N) __oob($t177);
__st64($__astroPHP_M, $t177, $t178);
$t179 = $l0; $t180 = $l1; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$__astroPHP_M[$t179] = chr($t180 & 255); $__astroPHP_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroPHP_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroPHP_M[$t179 + 3] = chr(($t180 >> 24) & 255);
break 11;
} while (false);
do {
do {
$t181 = $l1 + 20; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$l3 = unpack('V', $__astroPHP_M, $t181)[1];
$t182 = ($l3 < $l5);
if ($t182) { break 1; }
$l4 = 1;
break 2;
} while (false);
$l4 = 1;
$t183 = $l1 + 4; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$l5 = ((unpack('V', $__astroPHP_M, $t183)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t184 = $l5 + 8; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$t185 = ((unpack('V', $__astroPHP_M, $t184)[1]) !== 63);
if ($t185) { break 1; }
$t186 = $l5 + 4; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$t187 = $l1 + 24; $t188 = unpack('V', $__astroPHP_M, $t186)[1]; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$__astroPHP_M[$t187] = chr($t188 & 255); $__astroPHP_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroPHP_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroPHP_M[$t187 + 3] = chr(($t188 >> 24) & 255);
$t189 = $l1 + 20; $t190 = ($l3 + 1) & 0xFFFFFFFF; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$__astroPHP_M[$t189] = chr($t190 & 255); $__astroPHP_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroPHP_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroPHP_M[$t189 + 3] = chr(($t190 >> 24) & 255);
$l4 = 0;
} while (false);
$t191 = $l0 + 24; $t192 = $l4; if ($t191 < 0 || $t191 + 1 > $__astroPHP_N) __oob($t191);
$__astroPHP_M[$t191] = chr($t192 & 255);
$t193 = $l0 + 16; $t194 = $l16; if ($t193 < 0 || $t193 + 8 > $__astroPHP_N) __oob($t193);
__st64($__astroPHP_M, $t193, $t194);
$t195 = $l0 + 8; $t196 = $l13; if ($t195 < 0 || $t195 + 8 > $__astroPHP_N) __oob($t195);
__st64($__astroPHP_M, $t195, $t196);
$t197 = $l0; $t198 = $l14; if ($t197 < 0 || $t197 + 8 > $__astroPHP_N) __oob($t197);
__st64($__astroPHP_M, $t197, $t198);
break 10;
} while (false);
$t199 = $l1 + 24; $t200 = $l7; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$__astroPHP_M[$t199] = chr($t200 & 255); $__astroPHP_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroPHP_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroPHP_M[$t199 + 3] = chr(($t200 >> 24) & 255);
$t201 = $l1 + 20; $t202 = $l6; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
$__astroPHP_M[$t201] = chr($t202 & 255); $__astroPHP_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroPHP_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroPHP_M[$t201 + 3] = chr(($t202 >> 24) & 255);
} while (false);
$t203 = $l0 + 8; $t204 = 2; if ($t203 < 0 || $t203 + 8 > $__astroPHP_N) __oob($t203);
__st64($__astroPHP_M, $t203, $t204);
break 8;
} while (false);
$l4 = 1;
$t205 = $l1 + 4; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$l5 = ((unpack('V', $__astroPHP_M, $t205)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t206 = $l5 + 8; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$t207 = ((unpack('V', $__astroPHP_M, $t206)[1]) !== 63);
if ($t207) { break 1; }
$t208 = $l5 + 4; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$t209 = $l1 + 24; $t210 = unpack('V', $__astroPHP_M, $t208)[1]; if ($t209 < 0 || $t209 + 4 > $__astroPHP_N) __oob($t209);
$__astroPHP_M[$t209] = chr($t210 & 255); $__astroPHP_M[$t209 + 1] = chr(($t210 >> 8) & 255); $__astroPHP_M[$t209 + 2] = chr(($t210 >> 16) & 255); $__astroPHP_M[$t209 + 3] = chr(($t210 >> 24) & 255);
$t211 = $l1 + 20; $t212 = ($l3 + 1) & 0xFFFFFFFF; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$__astroPHP_M[$t211] = chr($t212 & 255); $__astroPHP_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroPHP_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroPHP_M[$t211 + 3] = chr(($t212 >> 24) & 255);
$l4 = 0;
} while (false);
$t213 = $l0 + 24; $t214 = $l4; if ($t213 < 0 || $t213 + 1 > $__astroPHP_N) __oob($t213);
$__astroPHP_M[$t213] = chr($t214 & 255);
$t215 = $l0 + 8; $t216 = 0; if ($t215 < 0 || $t215 + 8 > $__astroPHP_N) __oob($t215);
__st64($__astroPHP_M, $t215, $t216);
$t217 = $l0; $t218 = $l14; if ($t217 < 0 || $t217 + 8 > $__astroPHP_N) __oob($t217);
__st64($__astroPHP_M, $t217, $t218);
break 6;
} while (false);
$t219 = $l1 + 56; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$l4 = unpack('V', $__astroPHP_M, $t219)[1];
$t220 = $l1 + 24; if ($t220 < 0 || $t220 + 4 > $__astroPHP_N) __oob($t220);
$t221 = C1682::f1682(($l4 + $l7) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroPHP_M, $t220)[1])) & 0xFFFFFFFF);
$l1 = $t221;
$t222 = $l0 + 8; $t223 = -1; if ($t222 < 0 || $t222 + 8 > $__astroPHP_N) __oob($t222);
__st64($__astroPHP_M, $t222, $t223);
$t224 = $l0; $t225 = $l1; if ($t224 < 0 || $t224 + 4 > $__astroPHP_N) __oob($t224);
$__astroPHP_M[$t224] = chr($t225 & 255); $__astroPHP_M[$t224 + 1] = chr(($t225 >> 8) & 255); $__astroPHP_M[$t224 + 2] = chr(($t225 >> 16) & 255); $__astroPHP_M[$t224 + 3] = chr(($t225 >> 24) & 255);
break 5;
} while (false);
$l4 = 1;
$t226 = $l1 + 4; if ($t226 < 0 || $t226 + 4 > $__astroPHP_N) __oob($t226);
$l5 = ((unpack('V', $__astroPHP_M, $t226)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t227 = $l5 + 8; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$t228 = ((unpack('V', $__astroPHP_M, $t227)[1]) !== 63);
if ($t228) { break 1; }
$t229 = $l5 + 4; if ($t229 < 0 || $t229 + 4 > $__astroPHP_N) __oob($t229);
$t230 = $l1 + 24; $t231 = unpack('V', $__astroPHP_M, $t229)[1]; if ($t230 < 0 || $t230 + 4 > $__astroPHP_N) __oob($t230);
$__astroPHP_M[$t230] = chr($t231 & 255); $__astroPHP_M[$t230 + 1] = chr(($t231 >> 8) & 255); $__astroPHP_M[$t230 + 2] = chr(($t231 >> 16) & 255); $__astroPHP_M[$t230 + 3] = chr(($t231 >> 24) & 255);
$t232 = $l1 + 20; $t233 = ($l3 + 1) & 0xFFFFFFFF; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$__astroPHP_M[$t232] = chr($t233 & 255); $__astroPHP_M[$t232 + 1] = chr(($t233 >> 8) & 255); $__astroPHP_M[$t232 + 2] = chr(($t233 >> 16) & 255); $__astroPHP_M[$t232 + 3] = chr(($t233 >> 24) & 255);
$l4 = 0;
} while (false);
$t234 = $l0 + 24; $t235 = $l4; if ($t234 < 0 || $t234 + 1 > $__astroPHP_N) __oob($t234);
$__astroPHP_M[$t234] = chr($t235 & 255);
$t236 = $l0 + 16; $t237 = $l14; if ($t236 < 0 || $t236 + 8 > $__astroPHP_N) __oob($t236);
__st64($__astroPHP_M, $t236, $t237);
$t238 = $l0 + 8; $t239 = $l13; if ($t238 < 0 || $t238 + 8 > $__astroPHP_N) __oob($t238);
__st64($__astroPHP_M, $t238, $t239);
$t240 = $l0; $t241 = $l14; if ($t240 < 0 || $t240 + 8 > $__astroPHP_N) __oob($t240);
__st64($__astroPHP_M, $t240, $t241);
break 3;
} while (false);
$t242 = $l1 + 56; if ($t242 < 0 || $t242 + 4 > $__astroPHP_N) __oob($t242);
$l4 = unpack('V', $__astroPHP_M, $t242)[1];
$t243 = $l1 + 24; if ($t243 < 0 || $t243 + 4 > $__astroPHP_N) __oob($t243);
$t244 = C1682::f1682(($l4 + $l7) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroPHP_M, $t243)[1])) & 0xFFFFFFFF);
$l1 = $t244;
$t245 = $l0 + 8; $t246 = -1; if ($t245 < 0 || $t245 + 8 > $__astroPHP_N) __oob($t245);
__st64($__astroPHP_M, $t245, $t246);
$t247 = $l0; $t248 = $l1; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$__astroPHP_M[$t247] = chr($t248 & 255); $__astroPHP_M[$t247 + 1] = chr(($t248 >> 8) & 255); $__astroPHP_M[$t247 + 2] = chr(($t248 >> 16) & 255); $__astroPHP_M[$t247 + 3] = chr(($t248 >> 24) & 255);
break 2;
} while (false);
$t249 = $l1 + 56; if ($t249 < 0 || $t249 + 4 > $__astroPHP_N) __oob($t249);
$l4 = unpack('V', $__astroPHP_M, $t249)[1];
$t250 = $l1 + 24; if ($t250 < 0 || $t250 + 4 > $__astroPHP_N) __oob($t250);
$t251 = C1683::f1683(($l4 + $l7) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroPHP_M, $t250)[1])) & 0xFFFFFFFF);
$l1 = $t251;
$t252 = $l0 + 8; $t253 = -1; if ($t252 < 0 || $t252 + 8 > $__astroPHP_N) __oob($t252);
__st64($__astroPHP_M, $t252, $t253);
$t254 = $l0; $t255 = $l1; if ($t254 < 0 || $t254 + 4 > $__astroPHP_N) __oob($t254);
$__astroPHP_M[$t254] = chr($t255 & 255); $__astroPHP_M[$t254 + 1] = chr(($t255 >> 8) & 255); $__astroPHP_M[$t254 + 2] = chr(($t255 >> 16) & 255); $__astroPHP_M[$t254 + 3] = chr(($t255 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
