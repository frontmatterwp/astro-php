<?php
namespace AstroPHP\Internal\Generated;
final class C590 {
public static function f590($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$t0 = $l3 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l7 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l8 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 544; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l9 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l3 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l6 + 24; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 8; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l6 + 16; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
do {
do {
$t9 = $l9 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l10 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l10 + 16; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l11 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l11 >= 28);
if ($t11) { break 1; }
$l12 = 0;
break 2;
} while (false);
$l12 = 0;
$l11 = (($l11 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t12 = $l10; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ($l11 < (unpack('V', $__astroPHP_M, $t12)[1]));
if ($t13) { break 1; }
$t14 = $l10 + 16; $t15 = $l11; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$l12 = $l11;
} while (false);
$l10 = $l12;
$l12 = $l10;
do {
$t16 = $l10;
if ($t16) { break 1; }
$t17 = C1786::f1786($l9, 4, 28);
$l12 = $t17;
} while (false);
do {
$l12 = $l12;
$t18 = ($l12 === 0);
if ($t18) { break 1; }
$t19 = $l12 + 4; $t20 = $l7; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l12; $t22 = $l8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l12 + 20; $t24 = 4294967295; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l6 + 16; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l12 + 8; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l6 + 24; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l12 + 16; $t30 = unpack('V', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l3 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l10 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l3; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l7 = unpack('V', $__astroPHP_M, $t32)[1];
do {
do {
$t33 = $l1 + 544; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l9 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l9 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l8 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l8 + 16; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l11 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = ($l11 >= 48);
if ($t36) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l11 = (($l11 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t37 = $l8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = ($l11 < (unpack('V', $__astroPHP_M, $t37)[1]));
if ($t38) { break 1; }
$t39 = $l8 + 16; $t40 = $l11; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l3 = $l11;
} while (false);
$l8 = $l3;
$l3 = $l8;
do {
$t41 = $l8;
if ($t41) { break 1; }
$t42 = C1786::f1786($l9, 4, 48);
$l3 = $t42;
} while (false);
$l3 = $l3;
$t43 = ($l3 === 0);
if ($t43) { break 1; }
$t44 = $l3 + 40; $t45 = 280379760050175; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
$t46 = $l3 + 32; $t47 = 0; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l3 + 28; $t49 = $l12; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l3 + 24; $t51 = 0; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255);
$t52 = $l3 + 20; $t53 = $l9; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l3 + 16; $t55 = 0; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l3 + 8; $t57 = 4; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$t58 = $l3 + 4; $t59 = $l10; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l3; $t61 = $l7; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
do {
do {
$t62 = $l9 + 8; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l8 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = $l8 + 16; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l11 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = ($l11 >= 36);
if ($t64) { break 1; }
$l12 = 0;
break 2;
} while (false);
$l12 = 0;
$l11 = (($l11 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t65 = $l8; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = ($l11 < (unpack('V', $__astroPHP_M, $t65)[1]));
if ($t66) { break 1; }
$t67 = $l8 + 16; $t68 = $l11; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$l12 = $l11;
} while (false);
$l8 = $l12;
$l12 = $l8;
do {
$t69 = $l8;
if ($t69) { break 1; }
$t70 = C1786::f1786($l9, 4, 36);
$l12 = $t70;
} while (false);
$l12 = $l12;
$t71 = ($l12 === 0);
if ($t71) { break 1; }
$t72 = $l12 + 32; $t73 = 2; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255);
$t74 = $l12 + 24; $t75 = -4294967296; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = $l12 + 20; $t77 = $l9; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l12 + 12; $t79 = 4294967297; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = $l12 + 8; $t81 = $l3; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l12 + 4; $t83 = $l10; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l12; $t85 = $l7; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
do {
$t86 = $l1 + 296; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
$t87 = (((unpack('P', $__astroPHP_M, $t86)[1]) & 256) === 0);
if ($t87) { break 1; }
$t88 = $l1 + 288; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
$l13 = unpack('P', $__astroPHP_M, $t88)[1];
$t89 = C610::f610(($l13 & 0xFFFFFFFF), ((__shru64($l13, 32)) & 0xFFFFFFFF));
$l9 = $t89;
do {
$t90 = $l1 + 328; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l3 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = $l1 + 320; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$t92 = ($l3 !== (unpack('V', $__astroPHP_M, $t91)[1]));
if ($t92) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t93 = $l1 + 324; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = (((unpack('V', $__astroPHP_M, $t93)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t95 = $l9; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l1 + 328; $t97 = ($l3 + 1) & 0xFFFFFFFF; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
} while (false);
do {
$t98 = $l1 + 296; if ($t98 < 0 || $t98 + 1 > $__astroPHP_N) __oob($t98);
$t99 = ((ord($__astroPHP_M[$t98])) === 148);
if ($t99) { break 1; }
C149::f149($l1, 148);
} while (false);
$t100 = $l1 + 292; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$t101 = $l1 + 548; $t102 = unpack('V', $__astroPHP_M, $t100)[1]; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
C151::f151(($l6 + 16) & 0xFFFFFFFF, $l1);
$t103 = $l6 + 16; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$l13 = unpack('P', $__astroPHP_M, $t103)[1];
$t104 = $l6 + 24; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
$t105 = $l1 + 296; $t106 = unpack('P', $__astroPHP_M, $t104)[1]; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
__st64($__astroPHP_M, $t105, $t106);
$t107 = $l1 + 288; $t108 = $l13; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
__st64($__astroPHP_M, $t107, $t108);
$t109 = $l6 + 32; $t110 = $l4; if ($t109 < 0 || $t109 + 1 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255);
$t111 = $l6 + 16; $t112 = $l12; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l6 + 20; $t114 = 0; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
__st64($__astroPHP_M, $t113, $t114);
$t115 = $l6 + 28; $t116 = $l2; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
C587::f587(($l6 + 8) & 0xFFFFFFFF, $l1, ($l6 + 16) & 0xFFFFFFFF, $l5);
$t117 = $l6 + 8; if ($t117 < 0 || $t117 + 1 > $__astroPHP_N) __oob($t117);
$l1 = ord($__astroPHP_M[$t117]);
$t118 = $l6 + 12; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$t119 = $l0 + 4; $t120 = unpack('V', $__astroPHP_M, $t118)[1]; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l0; $t122 = $l1; if ($t121 < 0 || $t121 + 1 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255);
$__astroPHP_G0 = ($l6 + 48) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
