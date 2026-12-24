<?php
namespace AstroPHP\Internal\Generated;
final class C763 {
public static function f763($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) === 109);
if ($t2) { break 1; }
C149::f149($l1, 109);
} while (false);
$t3 = $l1 + 292; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l1 + 548; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 32; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l16 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 40; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l17 = unpack('P', $__astroPHP_M, $t7)[1];
$t8 = $l1 + 296; $t9 = $l17; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l1 + 288; $t11 = $l16; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
do {
do {
do {
$t12 = (((($l17 & 0xFFFFFFFF)) & 255) !== 65);
if ($t12) { break 1; }
do {
$t13 = $l1 + 298; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) !== 1);
if ($t14) { break 1; }
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t15 = $l1 + 292; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l1 + 548; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t18 = $l2 + 32; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l16 = unpack('P', $__astroPHP_M, $t18)[1];
$t19 = $l2 + 40; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l17 = unpack('P', $__astroPHP_M, $t19)[1];
$l4 = 0;
break 2;
} while (false);
do {
do {
$t20 = $l1 + 296; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = (((((unpack('P', $__astroPHP_M, $t20)[1]) & 0xFFFFFFFF)) & 255) !== 123);
if ($t21) { break 1; }
$t22 = $l1 + 288; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 548; $t24 = __shru64((unpack('P', $__astroPHP_M, $t22)[1]), 32); if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t25 = $l2 + 32; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$l16 = unpack('P', $__astroPHP_M, $t25)[1];
$t26 = $l2 + 40; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l17 = unpack('P', $__astroPHP_M, $t26)[1];
$t27 = $l1 + 296; $t28 = $l17; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$t29 = $l1 + 288; $t30 = $l16; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = (((($l17 & 0xFFFFFFFF)) & 255) === 65);
if ($t31) { break 2; }
} while (false);
$l4 = 255;
$t32 = $l1 + 296; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = (((((unpack('P', $__astroPHP_M, $t32)[1]) & 0xFFFFFFFF)) & 255) !== 112);
if ($t33) { break 3; }
$t34 = $l1 + 288; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l1 + 548; $t36 = __shru64((unpack('P', $__astroPHP_M, $t34)[1]), 32); if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t37 = $l2 + 32; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$l16 = unpack('P', $__astroPHP_M, $t37)[1];
$t38 = $l2 + 40; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$l17 = unpack('P', $__astroPHP_M, $t38)[1];
$t39 = $l1 + 296; $t40 = $l17; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l1 + 288; $t42 = $l16; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$l4 = 255;
$t43 = (((($l17 & 0xFFFFFFFF)) & 255) !== 65);
if ($t43) { break 3; }
do {
$t44 = $l1 + 298; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$t45 = ((ord($__astroPHP_M[$t44])) !== 1);
if ($t45) { break 1; }
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t46 = $l1 + 292; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = $l1 + 548; $t48 = unpack('V', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t49 = $l2 + 32; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$l16 = unpack('P', $__astroPHP_M, $t49)[1];
$t50 = $l2 + 40; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$l17 = unpack('P', $__astroPHP_M, $t50)[1];
$l4 = 2;
break 2;
} while (false);
do {
$t51 = $l1 + 298; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$t52 = ((ord($__astroPHP_M[$t51])) !== 1);
if ($t52) { break 1; }
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t53 = $l1 + 292; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 548; $t55 = unpack('V', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t56 = $l2 + 32; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$l16 = unpack('P', $__astroPHP_M, $t56)[1];
$t57 = $l2 + 40; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$l17 = unpack('P', $__astroPHP_M, $t57)[1];
$l4 = 1;
} while (false);
$t58 = $l1 + 288; $t59 = $l16; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$t60 = $l1 + 296; $t61 = $l17; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$l4 = $l4;
} while (false);
$l5 = $l4;
do {
$t62 = $l1 + 296; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$t63 = ((ord($__astroPHP_M[$t62])) === 108);
if ($t63) { break 1; }
C149::f149($l1, 108);
} while (false);
$t64 = $l1 + 292; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = $l1 + 548; $t66 = unpack('V', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t67 = $l2 + 32; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
$l16 = unpack('P', $__astroPHP_M, $t67)[1];
$t68 = $l2 + 40; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
$l17 = unpack('P', $__astroPHP_M, $t68)[1];
$t69 = $l1 + 296; $t70 = $l17; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
__st64($__astroPHP_M, $t69, $t70);
$t71 = $l1 + 288; $t72 = $l16; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
do {
do {
$t73 = (((((($l17 & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t73) { break 1; }
C138::f138($l1);
$t74 = $l1 + 544; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
C1604::f1604(($l2 + 24) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t74)[1]);
$t75 = $l2 + 24; if ($t75 < 0 || $t75 + 1 > $__astroPHP_N) __oob($t75);
$l4 = ord($__astroPHP_M[$t75]);
$t76 = $l2 + 28; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l1 = unpack('V', $__astroPHP_M, $t76)[1];
break 2;
} while (false);
C537::f537(($l2 + 32) & 0xFFFFFFFF, $l1);
do {
$t77 = $l1 + 296; if ($t77 < 0 || $t77 + 1 > $__astroPHP_N) __oob($t77);
$t78 = ((ord($__astroPHP_M[$t77])) === 25);
if ($t78) { break 1; }
C149::f149($l1, 25);
} while (false);
do {
$t79 = $l1 + 298; if ($t79 < 0 || $t79 + 1 > $__astroPHP_N) __oob($t79);
$t80 = ((ord($__astroPHP_M[$t79])) !== 1);
if ($t80) { break 1; }
$t81 = $l1 + 288; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$l16 = unpack('P', $__astroPHP_M, $t81)[1];
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t82 = $l1 + 292; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = $l1 + 548; $t84 = unpack('V', $__astroPHP_M, $t82)[1]; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t85 = $l2 + 64; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
$l16 = unpack('P', $__astroPHP_M, $t85)[1];
$t86 = $l2 + 72; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
$t87 = $l1 + 296; $t88 = unpack('P', $__astroPHP_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
__st64($__astroPHP_M, $t87, $t88);
$t89 = $l1 + 288; $t90 = $l16; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
__st64($__astroPHP_M, $t89, $t90);
C184::f184(($l2 + 16) & 0xFFFFFFFF, $l1);
$t91 = $l2 + 20; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l6 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = $l2 + 16; if ($t92 < 0 || $t92 + 1 > $__astroPHP_N) __oob($t92);
$l7 = ord($__astroPHP_M[$t92]);
do {
do {
$t93 = $l1 + 296; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
$t94 = (((((unpack('P', $__astroPHP_M, $t93)[1]) & 0xFFFFFFFF)) & 255) === 50);
if ($t94) { break 1; }
$l4 = 0;
$l8 = 255;
break 2;
} while (false);
do {
$t95 = $l1 + 298; if ($t95 < 0 || $t95 + 1 > $__astroPHP_N) __oob($t95);
$t96 = ((ord($__astroPHP_M[$t95])) !== 1);
if ($t96) { break 1; }
$t97 = $l1 + 288; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
$l16 = unpack('P', $__astroPHP_M, $t97)[1];
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t98 = $l1 + 292; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$t99 = $l1 + 548; $t100 = unpack('V', $__astroPHP_M, $t98)[1]; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t101 = $l2 + 64; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
$l16 = unpack('P', $__astroPHP_M, $t101)[1];
$t102 = $l2 + 72; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
$t103 = $l1 + 296; $t104 = unpack('P', $__astroPHP_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
__st64($__astroPHP_M, $t103, $t104);
$t105 = $l1 + 288; $t106 = $l16; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
__st64($__astroPHP_M, $t105, $t106);
C184::f184(($l2 + 8) & 0xFFFFFFFF, $l1);
$t107 = $l2 + 12; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l4 = unpack('V', $__astroPHP_M, $t107)[1];
$t108 = $l2 + 8; if ($t108 < 0 || $t108 + 1 > $__astroPHP_N) __oob($t108);
$l8 = ord($__astroPHP_M[$t108]);
} while (false);
$l9 = $l8;
$l10 = $l4;
do {
$t109 = $l1 + 296; if ($t109 < 0 || $t109 + 1 > $__astroPHP_N) __oob($t109);
$t110 = ((ord($__astroPHP_M[$t109])) === 131);
if ($t110) { break 1; }
C149::f149($l1, 131);
} while (false);
$t111 = $l1 + 292; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$t112 = $l1 + 548; $t113 = unpack('V', $__astroPHP_M, $t111)[1]; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t114 = $l2 + 64; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
$l16 = unpack('P', $__astroPHP_M, $t114)[1];
$t115 = $l2 + 72; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
$l17 = unpack('P', $__astroPHP_M, $t115)[1];
$t116 = $l1 + 296; $t117 = $l17; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
__st64($__astroPHP_M, $t116, $t117);
$t118 = $l1 + 288; $t119 = $l16; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
__st64($__astroPHP_M, $t118, $t119);
$l4 = 255;
do {
do {
do {
do {
do {
$l8 = ($l17 & 0xFFFFFFFF);
$t120 = (($l8 & 255) + 4294967184) & 0xFFFFFFFF;
if ($t120 === 0) { break 1; } elseif ($t120 === 1) { break 5; } elseif ($t120 === 2) { break 5; } elseif ($t120 === 3) { break 5; } elseif ($t120 === 4) { break 5; } elseif ($t120 === 5) { break 5; } elseif ($t120 === 6) { break 5; } elseif ($t120 === 7) { break 5; } elseif ($t120 === 8) { break 5; } elseif ($t120 === 9) { break 5; } elseif ($t120 === 10) { break 5; } elseif ($t120 === 11) { break 2; } elseif ($t120 === 12) { break 5; } elseif ($t120 === 13) { break 5; } elseif ($t120 === 14) { break 3; } else { break 5; }
} while (false);
do {
$t121 = (((($l8 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t121) { break 1; }
$t122 = $l1 + 298; if ($t122 < 0 || $t122 + 1 > $__astroPHP_N) __oob($t122);
$t123 = (((ord($__astroPHP_M[$t122])) & 1) === 0);
if ($t123) { break 1; }
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t124 = $l1 + 292; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$t125 = $l1 + 548; $t126 = unpack('V', $__astroPHP_M, $t124)[1]; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t127 = $l2 + 64; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
$l16 = unpack('P', $__astroPHP_M, $t127)[1];
$t128 = $l2 + 72; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
$l17 = unpack('P', $__astroPHP_M, $t128)[1];
$t129 = $l1 + 296; $t130 = $l17; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
__st64($__astroPHP_M, $t129, $t130);
$t131 = $l1 + 288; $t132 = $l16; if ($t131 < 0 || $t131 + 8 > $__astroPHP_N) __oob($t131);
__st64($__astroPHP_M, $t131, $t132);
do {
$t133 = (((($l17 & 0xFFFFFFFF)) & 255) === 126);
if ($t133) { break 1; }
C149::f149($l1, 126);
} while (false);
$t134 = $l1 + 292; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$t135 = $l1 + 548; $t136 = unpack('V', $__astroPHP_M, $t134)[1]; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t137 = $l2 + 64; if ($t137 < 0 || $t137 + 8 > $__astroPHP_N) __oob($t137);
$l16 = unpack('P', $__astroPHP_M, $t137)[1];
$t138 = $l2 + 72; if ($t138 < 0 || $t138 + 8 > $__astroPHP_N) __oob($t138);
$l17 = unpack('P', $__astroPHP_M, $t138)[1];
$l4 = 2;
break 3;
} while (false);
do {
$t139 = (((($l8 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t139) { break 1; }
$t140 = $l1 + 298; if ($t140 < 0 || $t140 + 1 > $__astroPHP_N) __oob($t140);
$t141 = (((ord($__astroPHP_M[$t140])) & 1) === 0);
if ($t141) { break 1; }
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t142 = $l1 + 292; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$t143 = $l1 + 548; $t144 = unpack('V', $__astroPHP_M, $t142)[1]; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255); $__astroPHP_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroPHP_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroPHP_M[$t143 + 3] = chr(($t144 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t145 = $l2 + 64; if ($t145 < 0 || $t145 + 8 > $__astroPHP_N) __oob($t145);
$l16 = unpack('P', $__astroPHP_M, $t145)[1];
$t146 = $l2 + 72; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
$l17 = unpack('P', $__astroPHP_M, $t146)[1];
$t147 = $l1 + 296; $t148 = $l17; if ($t147 < 0 || $t147 + 8 > $__astroPHP_N) __oob($t147);
__st64($__astroPHP_M, $t147, $t148);
$t149 = $l1 + 288; $t150 = $l16; if ($t149 < 0 || $t149 + 8 > $__astroPHP_N) __oob($t149);
__st64($__astroPHP_M, $t149, $t150);
do {
$t151 = (((($l17 & 0xFFFFFFFF)) & 255) === 126);
if ($t151) { break 1; }
C149::f149($l1, 126);
} while (false);
$t152 = $l1 + 292; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$t153 = $l1 + 548; $t154 = unpack('V', $__astroPHP_M, $t152)[1]; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t155 = $l2 + 64; if ($t155 < 0 || $t155 + 8 > $__astroPHP_N) __oob($t155);
$l16 = unpack('P', $__astroPHP_M, $t155)[1];
$t156 = $l2 + 72; if ($t156 < 0 || $t156 + 8 > $__astroPHP_N) __oob($t156);
$l17 = unpack('P', $__astroPHP_M, $t156)[1];
$l4 = 1;
break 2;
} while (false);
do {
$t157 = (((($l8 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t157) { break 1; }
$t158 = $l1 + 298; if ($t158 < 0 || $t158 + 1 > $__astroPHP_N) __oob($t158);
$t159 = (((ord($__astroPHP_M[$t158])) & 1) === 0);
if ($t159) { break 1; }
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t160 = $l1 + 292; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$t161 = $l1 + 548; $t162 = unpack('V', $__astroPHP_M, $t160)[1]; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255); $__astroPHP_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroPHP_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroPHP_M[$t161 + 3] = chr(($t162 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t163 = $l2 + 64; if ($t163 < 0 || $t163 + 8 > $__astroPHP_N) __oob($t163);
$l16 = unpack('P', $__astroPHP_M, $t163)[1];
$t164 = $l2 + 72; if ($t164 < 0 || $t164 + 8 > $__astroPHP_N) __oob($t164);
$l17 = unpack('P', $__astroPHP_M, $t164)[1];
$l4 = 0;
} while (false);
$t165 = $l1 + 288; $t166 = $l16; if ($t165 < 0 || $t165 + 8 > $__astroPHP_N) __oob($t165);
__st64($__astroPHP_M, $t165, $t166);
$t167 = $l1 + 296; $t168 = $l17; if ($t167 < 0 || $t167 + 8 > $__astroPHP_N) __oob($t167);
__st64($__astroPHP_M, $t167, $t168);
$l4 = $l4;
} while (false);
$l11 = $l4;
$l8 = 255;
do {
$t169 = $l1 + 296; if ($t169 < 0 || $t169 + 8 > $__astroPHP_N) __oob($t169);
$t170 = (((((unpack('P', $__astroPHP_M, $t169)[1]) & 0xFFFFFFFF)) & 255) !== 99);
if ($t170) { break 1; }
$t171 = $l1 + 288; if ($t171 < 0 || $t171 + 8 > $__astroPHP_N) __oob($t171);
$t172 = $l1 + 548; $t173 = __shru64((unpack('P', $__astroPHP_M, $t171)[1]), 32); if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$__astroPHP_M[$t172] = chr($t173 & 255); $__astroPHP_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroPHP_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroPHP_M[$t172 + 3] = chr(($t173 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t174 = $l2 + 64; if ($t174 < 0 || $t174 + 8 > $__astroPHP_N) __oob($t174);
$l16 = unpack('P', $__astroPHP_M, $t174)[1];
$t175 = $l2 + 72; if ($t175 < 0 || $t175 + 8 > $__astroPHP_N) __oob($t175);
$t176 = $l1 + 296; $t177 = unpack('P', $__astroPHP_M, $t175)[1]; if ($t176 < 0 || $t176 + 8 > $__astroPHP_N) __oob($t176);
__st64($__astroPHP_M, $t176, $t177);
$t178 = $l1 + 288; $t179 = $l16; if ($t178 < 0 || $t178 + 8 > $__astroPHP_N) __oob($t178);
__st64($__astroPHP_M, $t178, $t179);
C184::f184($l2, $l1);
$t180 = $l2 + 4; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$l4 = unpack('V', $__astroPHP_M, $t180)[1];
$t181 = $l2; if ($t181 < 0 || $t181 + 1 > $__astroPHP_N) __oob($t181);
$l8 = ord($__astroPHP_M[$t181]);
} while (false);
$l8 = $l8;
$l12 = $l4;
do {
$t182 = $l1 + 296; if ($t182 < 0 || $t182 + 8 > $__astroPHP_N) __oob($t182);
$t183 = (((((unpack('P', $__astroPHP_M, $t182)[1]) & 0xFFFFFFFF)) & 255) !== 134);
if ($t183) { break 1; }
$t184 = $l1 + 288; if ($t184 < 0 || $t184 + 8 > $__astroPHP_N) __oob($t184);
$t185 = $l1 + 548; $t186 = __shru64((unpack('P', $__astroPHP_M, $t184)[1]), 32); if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$__astroPHP_M[$t185] = chr($t186 & 255); $__astroPHP_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroPHP_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroPHP_M[$t185 + 3] = chr(($t186 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t187 = $l2 + 64; if ($t187 < 0 || $t187 + 8 > $__astroPHP_N) __oob($t187);
$l16 = unpack('P', $__astroPHP_M, $t187)[1];
$t188 = $l2 + 72; if ($t188 < 0 || $t188 + 8 > $__astroPHP_N) __oob($t188);
$t189 = $l1 + 296; $t190 = unpack('P', $__astroPHP_M, $t188)[1]; if ($t189 < 0 || $t189 + 8 > $__astroPHP_N) __oob($t189);
__st64($__astroPHP_M, $t189, $t190);
$t191 = $l1 + 288; $t192 = $l16; if ($t191 < 0 || $t191 + 8 > $__astroPHP_N) __oob($t191);
__st64($__astroPHP_M, $t191, $t192);
} while (false);
do {
$t193 = $l1 + 296; if ($t193 < 0 || $t193 + 1 > $__astroPHP_N) __oob($t193);
$t194 = ((ord($__astroPHP_M[$t193])) === 132);
if ($t194) { break 1; }
C149::f149($l1, 132);
} while (false);
$t195 = $l1 + 292; if ($t195 < 0 || $t195 + 4 > $__astroPHP_N) __oob($t195);
$t196 = $l1 + 548; $t197 = unpack('V', $__astroPHP_M, $t195)[1]; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$__astroPHP_M[$t196] = chr($t197 & 255); $__astroPHP_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroPHP_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroPHP_M[$t196 + 3] = chr(($t197 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t198 = $l2 + 64; if ($t198 < 0 || $t198 + 8 > $__astroPHP_N) __oob($t198);
$l16 = unpack('P', $__astroPHP_M, $t198)[1];
$t199 = $l2 + 72; if ($t199 < 0 || $t199 + 8 > $__astroPHP_N) __oob($t199);
$t200 = $l1 + 296; $t201 = unpack('P', $__astroPHP_M, $t199)[1]; if ($t200 < 0 || $t200 + 8 > $__astroPHP_N) __oob($t200);
__st64($__astroPHP_M, $t200, $t201);
$t202 = $l1 + 288; $t203 = $l16; if ($t202 < 0 || $t202 + 8 > $__astroPHP_N) __oob($t202);
__st64($__astroPHP_M, $t202, $t203);
$t204 = $l1 + 548; if ($t204 < 0 || $t204 + 4 > $__astroPHP_N) __oob($t204);
$l13 = unpack('V', $__astroPHP_M, $t204)[1];
do {
do {
$t205 = $l1 + 544; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$l14 = unpack('V', $__astroPHP_M, $t205)[1];
$t206 = $l14 + 8; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$l4 = unpack('V', $__astroPHP_M, $t206)[1];
$t207 = $l4 + 16; if ($t207 < 0 || $t207 + 4 > $__astroPHP_N) __oob($t207);
$l15 = unpack('V', $__astroPHP_M, $t207)[1];
$t208 = ($l15 >= 72);
if ($t208) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l15 = (($l15 + 4294967224) & 0xFFFFFFFF) & 4294967292;
$t209 = $l4; if ($t209 < 0 || $t209 + 4 > $__astroPHP_N) __oob($t209);
$t210 = ($l15 < (unpack('V', $__astroPHP_M, $t209)[1]));
if ($t210) { break 1; }
$t211 = $l4 + 16; $t212 = $l15; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$__astroPHP_M[$t211] = chr($t212 & 255); $__astroPHP_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroPHP_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroPHP_M[$t211 + 3] = chr(($t212 >> 24) & 255);
$l1 = $l15;
} while (false);
$l4 = $l1;
$l1 = $l4;
do {
$t213 = $l4;
if ($t213) { break 1; }
$t214 = C1786::f1786($l14, 4, 72);
$l1 = $t214;
} while (false);
do {
$l1 = $l1;
$t215 = $l1;
if ($t215) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t216 = $l1 + 4; $t217 = $l13; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$__astroPHP_M[$t216] = chr($t217 & 255); $__astroPHP_M[$t216 + 1] = chr(($t217 >> 8) & 255); $__astroPHP_M[$t216 + 2] = chr(($t217 >> 16) & 255); $__astroPHP_M[$t216 + 3] = chr(($t217 >> 24) & 255);
$t218 = $l1; $t219 = $l3; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$__astroPHP_M[$t218] = chr($t219 & 255); $__astroPHP_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroPHP_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroPHP_M[$t218 + 3] = chr(($t219 >> 24) & 255);
$t220 = $l1 + 69; $t221 = $l5; if ($t220 < 0 || $t220 + 1 > $__astroPHP_N) __oob($t220);
$__astroPHP_M[$t220] = chr($t221 & 255);
$t222 = $l1 + 68; $t223 = $l11; if ($t222 < 0 || $t222 + 1 > $__astroPHP_N) __oob($t222);
$__astroPHP_M[$t222] = chr($t223 & 255);
$t224 = $l1 + 60; $t225 = 4294967295; if ($t224 < 0 || $t224 + 8 > $__astroPHP_N) __oob($t224);
__st64($__astroPHP_M, $t224, $t225);
$t226 = $l1 + 56; $t227 = $l12; if ($t226 < 0 || $t226 + 4 > $__astroPHP_N) __oob($t226);
$__astroPHP_M[$t226] = chr($t227 & 255); $__astroPHP_M[$t226 + 1] = chr(($t227 >> 8) & 255); $__astroPHP_M[$t226 + 2] = chr(($t227 >> 16) & 255); $__astroPHP_M[$t226 + 3] = chr(($t227 >> 24) & 255);
$t228 = $l1 + 52; $t229 = $l8; if ($t228 < 0 || $t228 + 1 > $__astroPHP_N) __oob($t228);
$__astroPHP_M[$t228] = chr($t229 & 255);
$t230 = $l1 + 48; $t231 = $l10; if ($t230 < 0 || $t230 + 4 > $__astroPHP_N) __oob($t230);
$__astroPHP_M[$t230] = chr($t231 & 255); $__astroPHP_M[$t230 + 1] = chr(($t231 >> 8) & 255); $__astroPHP_M[$t230 + 2] = chr(($t231 >> 16) & 255); $__astroPHP_M[$t230 + 3] = chr(($t231 >> 24) & 255);
$t232 = $l1 + 44; $t233 = $l9; if ($t232 < 0 || $t232 + 1 > $__astroPHP_N) __oob($t232);
$__astroPHP_M[$t232] = chr($t233 & 255);
$t234 = $l1 + 40; $t235 = $l6; if ($t234 < 0 || $t234 + 4 > $__astroPHP_N) __oob($t234);
$__astroPHP_M[$t234] = chr($t235 & 255); $__astroPHP_M[$t234 + 1] = chr(($t235 >> 8) & 255); $__astroPHP_M[$t234 + 2] = chr(($t235 >> 16) & 255); $__astroPHP_M[$t234 + 3] = chr(($t235 >> 24) & 255);
$t236 = $l1 + 36; $t237 = $l7; if ($t236 < 0 || $t236 + 1 > $__astroPHP_N) __oob($t236);
$__astroPHP_M[$t236] = chr($t237 & 255);
$t238 = $l2 + 32; if ($t238 < 0 || $t238 + 8 > $__astroPHP_N) __oob($t238);
$t239 = $l1 + 8; $t240 = unpack('P', $__astroPHP_M, $t238)[1]; if ($t239 < 0 || $t239 + 8 > $__astroPHP_N) __oob($t239);
__st64($__astroPHP_M, $t239, $t240);
$t241 = $l2 + 40; if ($t241 < 0 || $t241 + 8 > $__astroPHP_N) __oob($t241);
$t242 = $l1 + 16; $t243 = unpack('P', $__astroPHP_M, $t241)[1]; if ($t242 < 0 || $t242 + 8 > $__astroPHP_N) __oob($t242);
__st64($__astroPHP_M, $t242, $t243);
$t244 = $l2 + 48; if ($t244 < 0 || $t244 + 8 > $__astroPHP_N) __oob($t244);
$t245 = $l1 + 24; $t246 = unpack('P', $__astroPHP_M, $t244)[1]; if ($t245 < 0 || $t245 + 8 > $__astroPHP_N) __oob($t245);
__st64($__astroPHP_M, $t245, $t246);
$t247 = $l2 + 56; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$t248 = $l1 + 32; $t249 = unpack('V', $__astroPHP_M, $t247)[1]; if ($t248 < 0 || $t248 + 4 > $__astroPHP_N) __oob($t248);
$__astroPHP_M[$t248] = chr($t249 & 255); $__astroPHP_M[$t248 + 1] = chr(($t249 >> 8) & 255); $__astroPHP_M[$t248 + 2] = chr(($t249 >> 16) & 255); $__astroPHP_M[$t248 + 3] = chr(($t249 >> 24) & 255);
$l4 = 23;
$l1 = $l1;
} while (false);
$t250 = $l0; $t251 = $l4; if ($t250 < 0 || $t250 + 1 > $__astroPHP_N) __oob($t250);
$__astroPHP_M[$t250] = chr($t251 & 255);
$t252 = $l0 + 4; $t253 = $l1; if ($t252 < 0 || $t252 + 4 > $__astroPHP_N) __oob($t252);
$__astroPHP_M[$t252] = chr($t253 & 255); $__astroPHP_M[$t252 + 1] = chr(($t253 >> 8) & 255); $__astroPHP_M[$t252 + 2] = chr(($t253 >> 16) & 255); $__astroPHP_M[$t252 + 3] = chr(($t253 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
