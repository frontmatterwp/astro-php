<?php
namespace AstroPHP\Internal\Generated;
final class C690 {
public static function f690($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 112) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l1 + 544; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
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
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l6;
if ($t2) { break 1; }
$l7 = 4;
$l8 = 0;
break 2;
} while (false);
do {
do {
$t3 = $l5 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l8 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l8 + 16; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l9 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l9 >= 8);
if ($t5) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$l9 = (($l9 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t6 = $l8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l9 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l8 + 16; $t9 = $l9; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l7 = $l9;
} while (false);
$l8 = $l7;
$l7 = $l8;
do {
$t10 = $l8;
if ($t10) { break 1; }
$t11 = C1786::f1786($l5, 4, 8);
$l7 = $t11;
} while (false);
$l7 = $l7;
$t12 = ($l7 === 0);
if ($t12) { break 2; }
$l7 = $l7;
$l8 = 1;
} while (false);
$t13 = $l4 + 60; $t14 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4 + 56; $t16 = $l8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l4 + 52; $t18 = 0; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l4 + 48; $t20 = $l7; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
do {
do {
do {
do {
do {
do {
do {
$t21 = ($l6 === 0);
if ($t21) { break 1; }
$l5 = ($l2 + 8) & 0xFFFFFFFF;
$t22 = $l5; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l4 + 64; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l5 + 8; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l4 + 72; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l5 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l4 + 80; $t30 = unpack('V', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
do {
do {
$t31 = $l1 + 544; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l8 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l8 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l5 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l5 + 16; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l6 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = ($l6 >= 40);
if ($t34) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$l6 = (($l6 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t35 = $l5; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ($l6 < (unpack('V', $__astroPHP_M, $t35)[1]));
if ($t36) { break 1; }
$t37 = $l5 + 16; $t38 = $l6; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$l7 = $l6;
} while (false);
$t39 = $l2 + 4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l5 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l2; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l6 = unpack('V', $__astroPHP_M, $t40)[1];
$l7 = $l7;
$l2 = $l7;
do {
$t41 = $l7;
if ($t41) { break 1; }
$t42 = C1786::f1786($l8, 4, 40);
$l2 = $t42;
} while (false);
$l2 = $l2;
$t43 = ($l2 === 0);
if ($t43) { break 8; }
$t44 = $l2 + 4; $t45 = $l5; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l2; $t47 = $l6; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 8; $t49 = $l6; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 12; $t51 = $l5; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l2 + 36; $t53 = 4294967295; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l4 + 64; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$t55 = $l2 + 16; $t56 = unpack('P', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
$t57 = $l4 + 72; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$t58 = $l2 + 24; $t59 = unpack('P', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$t60 = $l4 + 80; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l2 + 32; $t62 = unpack('V', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
do {
$t63 = $l4 + 52; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = $l4 + 56; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l7 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = ((unpack('V', $__astroPHP_M, $t63)[1]) !== $l7);
if ($t65) { break 1; }
$t66 = C153::f153(($l4 + 48) & 0xFFFFFFFF, $l7, 1);
$l7 = $t66 & 255;
$t67 = ($l7 !== 2);
if ($t67) { break 10; }
} while (false);
$t68 = $l4 + 48; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = $l4 + 52; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l7 = unpack('V', $__astroPHP_M, $t69)[1];
$l8 = ((unpack('V', $__astroPHP_M, $t68)[1]) + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t70 = $l8 + 4; $t71 = $l2; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l8; $t73 = 1; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255);
$t74 = $l4 + 52; $t75 = ($l7 + 1) & 0xFFFFFFFF; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l1 + 296; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$t77 = (((((unpack('P', $__astroPHP_M, $t76)[1]) & 0xFFFFFFFF)) & 255) !== 100);
if ($t77) { break 14; }
$t78 = $l1 + 288; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$t79 = $l1 + 548; $t80 = __shru64((unpack('P', $__astroPHP_M, $t78)[1]), 32); if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
C151::f151(($l4 + 96) & 0xFFFFFFFF, $l1);
$t81 = $l4 + 96; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$l10 = unpack('P', $__astroPHP_M, $t81)[1];
$t82 = $l4 + 104; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
$l11 = unpack('P', $__astroPHP_M, $t82)[1];
$t83 = $l1 + 296; $t84 = $l11; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
$t85 = $l1 + 288; $t86 = $l10; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$l2 = (($l11 & 0xFFFFFFFF)) & 255;
$t87 = ($l2 === 109);
if ($t87) { break 2; }
$t88 = ($l2 === 143);
if ($t88) { break 3; }
C138::f138($l1);
$t89 = $l0 + 8; $t90 = 0; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l0; $t92 = 4; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
__st64($__astroPHP_M, $t91, $t92);
$t93 = $l1 + 544; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = $l0 + 12; $t95 = unpack('V', $__astroPHP_M, $t93)[1]; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
break 16;
} while (false);
$t96 = $l1 + 296; if ($t96 < 0 || $t96 + 1 > $__astroPHP_N) __oob($t96);
$l2 = ord($__astroPHP_M[$t96]);
$t97 = ($l2 === 109);
if ($t97) { break 6; }
$t98 = ($l2 === 143);
if ($t98) { break 5; }
break 14;
} while (false);
$t99 = ($l3 === 0);
if ($t99) { break 10; }
$t100 = $l1 + 552; if ($t100 < 0 || $t100 + 1 > $__astroPHP_N) __oob($t100);
$t101 = (ord($__astroPHP_M[$t100])) & 1;
if ($t101) { break 2; }
break 10;
} while (false);
$t102 = ($l3 === 0);
if ($t102) { break 8; }
$t103 = $l1 + 552; if ($t103 < 0 || $t103 + 1 > $__astroPHP_N) __oob($t103);
$t104 = (ord($__astroPHP_M[$t103])) & 1;
if ($t104) { break 2; }
break 8;
} while (false);
$t105 = C704::f704($l6, $l5);
$l5 = $t105;
do {
$t106 = $l1 + 328; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l2 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = $l1 + 320; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = ($l2 !== (unpack('V', $__astroPHP_M, $t107)[1]));
if ($t108) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t109 = $l1 + 324; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$t110 = (((unpack('V', $__astroPHP_M, $t109)[1]) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t111 = $l5; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l1 + 328; $t113 = ($l2 + 1) & 0xFFFFFFFF; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
break 8;
} while (false);
$t114 = C704::f704($l6, $l5);
$l5 = $t114;
do {
$t115 = $l1 + 328; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$l2 = unpack('V', $__astroPHP_M, $t115)[1];
$t116 = $l1 + 320; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = ($l2 !== (unpack('V', $__astroPHP_M, $t116)[1]));
if ($t117) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t118 = $l1 + 324; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$t119 = (((unpack('V', $__astroPHP_M, $t118)[1]) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t120 = $l5; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l1 + 328; $t122 = ($l2 + 1) & 0xFFFFFFFF; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
break 6;
} while (false);
C700::f700(($l4 + 8) & 0xFFFFFFFF, $l1);
$t123 = $l4 + 12; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l2 = unpack('V', $__astroPHP_M, $t123)[1];
do {
$t124 = $l4 + 52; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$t125 = $l4 + 56; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l5 = unpack('V', $__astroPHP_M, $t125)[1];
$t126 = ((unpack('V', $__astroPHP_M, $t124)[1]) !== $l5);
if ($t126) { break 1; }
$t127 = C153::f153(($l4 + 48) & 0xFFFFFFFF, $l5, 1);
$l5 = $t127 & 255;
$t128 = ($l5 !== 2);
if ($t128) { break 5; }
} while (false);
$t129 = $l4 + 48; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$t130 = $l4 + 52; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l5 = unpack('V', $__astroPHP_M, $t130)[1];
$l3 = ((unpack('V', $__astroPHP_M, $t129)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t131 = $l3 + 4; $t132 = $l2; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l3; $t134 = 2; if ($t133 < 0 || $t133 + 1 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255);
$t135 = $l4 + 52; $t136 = ($l5 + 1) & 0xFFFFFFFF; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
break 9;
} while (false);
C674::f674(($l4 + 64) & 0xFFFFFFFF, $l1, $l3);
C1615::f1615(($l4 + 16) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF);
$t137 = $l4 + 16; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$l3 = unpack('V', $__astroPHP_M, $t137)[1];
do {
$t138 = $l4 + 20; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$l2 = unpack('V', $__astroPHP_M, $t138)[1];
$t139 = $l4 + 56; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$t140 = $l4 + 52; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$l5 = unpack('V', $__astroPHP_M, $t140)[1];
$t141 = ($l2 <= (((unpack('V', $__astroPHP_M, $t139)[1]) - $l5) & 0xFFFFFFFF));
if ($t141) { break 1; }
C386::f386(($l4 + 48) & 0xFFFFFFFF, $l5, $l2);
} while (false);
$t142 = $l4 + 52; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$l5 = unpack('V', $__astroPHP_M, $t142)[1];
do {
$l6 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$t143 = ($l6 === 0);
if ($t143) { break 1; }
$t144 = $l4 + 48; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t144)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l3, $l6);
} while (false);
$t145 = $l4 + 52; $t146 = ($l5 + $l2) & 0xFFFFFFFF; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255); $__astroPHP_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroPHP_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroPHP_M[$t145 + 3] = chr(($t146 >> 24) & 255);
break 8;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l5 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C700::f700(($l4 + 40) & 0xFFFFFFFF, $l1);
$t147 = $l4 + 44; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$l2 = unpack('V', $__astroPHP_M, $t147)[1];
$t148 = $l4 + 52; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$t149 = $l4 + 56; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$l5 = unpack('V', $__astroPHP_M, $t149)[1];
$t150 = ((unpack('V', $__astroPHP_M, $t148)[1]) !== $l5);
if ($t150) { break 2; }
$t151 = C153::f153(($l4 + 48) & 0xFFFFFFFF, $l5, 1);
$l5 = $t151 & 255;
$t152 = ($l5 === 2);
if ($t152) { break 2; }
C1790::f1790($l5 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C674::f674(($l4 + 96) & 0xFFFFFFFF, $l1, $l3);
C1615::f1615(($l4 + 32) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF);
$t153 = $l4 + 32; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$l6 = unpack('V', $__astroPHP_M, $t153)[1];
do {
$t154 = $l4 + 36; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$l2 = unpack('V', $__astroPHP_M, $t154)[1];
$t155 = $l4 + 56; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$t156 = $l4 + 52; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$l5 = unpack('V', $__astroPHP_M, $t156)[1];
$t157 = ($l2 <= (((unpack('V', $__astroPHP_M, $t155)[1]) - $l5) & 0xFFFFFFFF));
if ($t157) { break 1; }
C386::f386(($l4 + 48) & 0xFFFFFFFF, $l5, $l2);
} while (false);
$t158 = $l4 + 52; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$l5 = unpack('V', $__astroPHP_M, $t158)[1];
do {
$l7 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$t159 = ($l7 === 0);
if ($t159) { break 1; }
$t160 = $l4 + 48; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t160)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l6, $l7);
} while (false);
$t161 = $l4 + 52; $t162 = ($l5 + $l2) & 0xFFFFFFFF; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255); $__astroPHP_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroPHP_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroPHP_M[$t161 + 3] = chr(($t162 >> 24) & 255);
break 2;
} while (false);
$t163 = $l4 + 48; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$t164 = $l4 + 52; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$l5 = unpack('V', $__astroPHP_M, $t164)[1];
$l6 = ((unpack('V', $__astroPHP_M, $t163)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t165 = $l6 + 4; $t166 = $l2; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l6; $t168 = 2; if ($t167 < 0 || $t167 + 1 > $__astroPHP_N) __oob($t167);
$__astroPHP_M[$t167] = chr($t168 & 255);
$t169 = $l4 + 52; $t170 = ($l5 + 1) & 0xFFFFFFFF; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255); $__astroPHP_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroPHP_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroPHP_M[$t169 + 3] = chr(($t170 >> 24) & 255);
} while (false);
$t171 = $l1 + 552; if ($t171 < 0 || $t171 + 1 > $__astroPHP_N) __oob($t171);
$t172 = ((ord($__astroPHP_M[$t171])) !== 1);
if ($t172) { break 1; }
$t173 = $l3;
if ($t173) { break 1; }
$t174 = $l4 + 52; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$t175 = ((unpack('V', $__astroPHP_M, $t174)[1]) !== 1);
if ($t175) { break 1; }
C1615::f1615(($l4 + 24) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
do {
$t176 = $l4 + 28; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$t177 = ((unpack('V', $__astroPHP_M, $t176)[1]) === 0);
if ($t177) { break 1; }
$t178 = $l4 + 24; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
C1575::f1575(($l4 + 96) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t178)[1]);
do {
do {
$t179 = $l4 + 104; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$t180 = ((unpack('V', $__astroPHP_M, $t179)[1]) !== 4);
if ($t180) { break 1; }
$t181 = $l4 + 100; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$t182 = (unpack('V', $__astroPHP_M, $t181)[1]); if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$t183 = ((unpack('V', $__astroPHP_M, $t182)[1]) === 1701869940);
if ($t183) { break 2; }
} while (false);
$t184 = $l4 + 96; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$t185 = ((unpack('V', $__astroPHP_M, $t184)[1]) === 4294967295);
if ($t185) { break 3; }
C132::f132(($l4 + 96) & 0xFFFFFFFF);
C106::f106(($l4 + 96) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t186 = $l4 + 96; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$t187 = ((unpack('V', $__astroPHP_M, $t186)[1]) === 4294967295);
if ($t187) { break 1; }
C132::f132(($l4 + 96) & 0xFFFFFFFF);
C106::f106(($l4 + 96) & 0xFFFFFFFF);
} while (false);
$t188 = $l4 + 56; if ($t188 < 0 || $t188 + 8 > $__astroPHP_N) __oob($t188);
$t189 = $l0 + 8; $t190 = unpack('P', $__astroPHP_M, $t188)[1]; if ($t189 < 0 || $t189 + 8 > $__astroPHP_N) __oob($t189);
__st64($__astroPHP_M, $t189, $t190);
$t191 = $l4 + 48; if ($t191 < 0 || $t191 + 8 > $__astroPHP_N) __oob($t191);
$t192 = $l0; $t193 = unpack('P', $__astroPHP_M, $t191)[1]; if ($t192 < 0 || $t192 + 8 > $__astroPHP_N) __oob($t192);
__st64($__astroPHP_M, $t192, $t193);
break 3;
} while (false);
C1881::f1881(0, 0, 1080476);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t194 = $l1 + 296; if ($t194 < 0 || $t194 + 1 > $__astroPHP_N) __oob($t194);
$t195 = ((ord($__astroPHP_M[$t194])) === 40);
if ($t195) { break 1; }
C149::f149($l1, 40);
} while (false);
do {
$t196 = $l1 + 298; if ($t196 < 0 || $t196 + 1 > $__astroPHP_N) __oob($t196);
$t197 = ((ord($__astroPHP_M[$t196])) !== 1);
if ($t197) { break 1; }
$t198 = $l1 + 288; if ($t198 < 0 || $t198 + 8 > $__astroPHP_N) __oob($t198);
$l10 = unpack('P', $__astroPHP_M, $t198)[1];
C150::f150($l1, ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
} while (false);
$t199 = $l1 + 292; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$t200 = $l1 + 548; $t201 = unpack('V', $__astroPHP_M, $t199)[1]; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$__astroPHP_M[$t200] = chr($t201 & 255); $__astroPHP_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroPHP_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroPHP_M[$t200 + 3] = chr(($t201 >> 24) & 255);
C151::f151(($l4 + 64) & 0xFFFFFFFF, $l1);
$t202 = $l4 + 64; if ($t202 < 0 || $t202 + 8 > $__astroPHP_N) __oob($t202);
$l10 = unpack('P', $__astroPHP_M, $t202)[1];
$t203 = $l4 + 72; if ($t203 < 0 || $t203 + 8 > $__astroPHP_N) __oob($t203);
$t204 = $l1 + 296; $t205 = unpack('P', $__astroPHP_M, $t203)[1]; if ($t204 < 0 || $t204 + 8 > $__astroPHP_N) __oob($t204);
__st64($__astroPHP_M, $t204, $t205);
$t206 = $l1 + 288; $t207 = $l10; if ($t206 < 0 || $t206 + 8 > $__astroPHP_N) __oob($t206);
__st64($__astroPHP_M, $t206, $t207);
$t208 = $l4 + 48; if ($t208 < 0 || $t208 + 8 > $__astroPHP_N) __oob($t208);
$t209 = $l0; $t210 = unpack('P', $__astroPHP_M, $t208)[1]; if ($t209 < 0 || $t209 + 8 > $__astroPHP_N) __oob($t209);
__st64($__astroPHP_M, $t209, $t210);
$t211 = $l4 + 56; if ($t211 < 0 || $t211 + 8 > $__astroPHP_N) __oob($t211);
$t212 = $l0 + 8; $t213 = unpack('P', $__astroPHP_M, $t211)[1]; if ($t212 < 0 || $t212 + 8 > $__astroPHP_N) __oob($t212);
__st64($__astroPHP_M, $t212, $t213);
} while (false);
$__astroPHP_G0 = ($l4 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
