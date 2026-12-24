<?php
namespace AstroPHP\Internal\Generated;
final class C801 {
public static function f801($l0, $l1, $l2, $l3) {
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
$l18 = 0;
$l19 = 0;
$l4 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
C649::f649(($l4 + 48) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 56; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l5 = ord($__astroPHP_M[$t0]);
$t1 = $l4 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l4 + 48; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l7 = ord($__astroPHP_M[$t2]);
do {
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l8 = ((unpack('P', $__astroPHP_M, $t3)[1]) & 0xFFFFFFFF);
$t4 = (($l8 & 255) !== 126);
if ($t4) { break 1; }
$t5 = $l1 + 288; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = __shru64((unpack('P', $__astroPHP_M, $t5)[1]), 32); if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t8 = $l4 + 48; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l18 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l4 + 56; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 296; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l18; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
} while (false);
do {
do {
do {
do {
$t14 = $l1 + 296; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = ((ord($__astroPHP_M[$t14])) + 4294967189) & 0xFFFFFFFF;
if ($t15 === 0) { break 2; } elseif ($t15 === 1) { break 1; } elseif ($t15 === 2) { break 1; } elseif ($t15 === 3) { break 2; } else { break 1; }
} while (false);
$t16 = C602::f602($l1);
$l9 = $t16;
$t17 = $l1 + 288; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$l18 = unpack('P', $__astroPHP_M, $t17)[1];
do {
do {
do {
$t18 = $l1 + 296; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l10 = (((unpack('P', $__astroPHP_M, $t18)[1]) & 0xFFFFFFFF)) & 255;
$t19 = ($l10 !== 100);
if ($t19) { break 1; }
$t20 = $l1 + 548; $t21 = __shru64($l18, 32); if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t22 = $l4 + 48; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$l18 = unpack('P', $__astroPHP_M, $t22)[1];
$t23 = $l4 + 56; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$l19 = unpack('P', $__astroPHP_M, $t23)[1];
break 2;
} while (false);
$t24 = ($l10 !== 134);
if ($t24) { break 2; }
$t25 = $l1 + 548; $t26 = __shru64($l18, 32); if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t27 = $l4 + 48; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$l18 = unpack('P', $__astroPHP_M, $t27)[1];
$t28 = $l4 + 56; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$l19 = unpack('P', $__astroPHP_M, $t28)[1];
} while (false);
$t29 = $l1 + 288; $t30 = $l18; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l1 + 296; $t32 = $l19; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
} while (false);
$t33 = $l1 + 548; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l10 = unpack('V', $__astroPHP_M, $t33)[1];
do {
do {
$t34 = $l1 + 544; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l11 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l11 + 8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l12 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l12 + 16; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l13 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = ($l13 >= 28);
if ($t37) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l13 = (($l13 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t38 = $l12; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = ($l13 < (unpack('V', $__astroPHP_M, $t38)[1]));
if ($t39) { break 1; }
$t40 = $l12 + 16; $t41 = $l13; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$l1 = $l13;
} while (false);
$t42 = $l3 + 16; if ($t42 < 0 || $t42 + 2 > $__astroPHP_N) __oob($t42);
$l12 = (ord($__astroPHP_M[$t42]) | (ord($__astroPHP_M[$t42 + 1]) << 8));
$l3 = $l1;
$l1 = $l3;
do {
$t43 = $l3;
if ($t43) { break 1; }
$t44 = C1786::f1786($l11, 4, 28);
$l1 = $t44;
} while (false);
$l1 = $l1;
$t45 = ($l1 === 0);
if ($t45) { break 2; }
$t46 = $l1 + 24; $t47 = $l5; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
$t48 = $l1 + 20; $t49 = 4294967295; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 16; $t51 = $l9; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l1 + 12; $t53 = $l6; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 8; $t55 = $l7; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255);
$t56 = $l1 + 4; $t57 = $l10; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1; $t59 = $l2; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l1 + 26; $t61 = ($l12 >> (5 & 31)) & 1; if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255);
$t62 = $l1 + 25; $t63 = (int)((($l8 & 255) === 126)); if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255);
$l1 = $l1;
$l3 = 1;
break 3;
} while (false);
do {
$t64 = $l3 + 16; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$t65 = (((ord($__astroPHP_M[$t64])) & 32) === 0);
if ($t65) { break 1; }
C415::f415($l1, $l3, 61407, 0);
} while (false);
C611::f611(($l4 + 8) & 0xFFFFFFFF, $l1);
$t66 = $l4 + 8; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l10 = unpack('V', $__astroPHP_M, $t66)[1];
C614::f614(($l4 + 16) & 0xFFFFFFFF, $l1, 3, 3);
$t67 = $l4 + 44; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l12 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = $l4 + 16; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l9 = unpack('V', $__astroPHP_M, $t68)[1];
do {
do {
$t69 = $l1 + 296; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$t70 = (((((unpack('P', $__astroPHP_M, $t69)[1]) & 0xFFFFFFFF)) & 255) === 99);
if ($t70) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t71 = $l1 + 288; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
$l19 = unpack('P', $__astroPHP_M, $t71)[1];
$t72 = $l1 + 292; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = $l1 + 548; $t74 = unpack('V', $__astroPHP_M, $t72)[1]; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t75 = $l4 + 48; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$l18 = unpack('P', $__astroPHP_M, $t75)[1];
$t76 = $l4 + 56; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$t77 = $l1 + 296; $t78 = unpack('P', $__astroPHP_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
$t79 = $l1 + 288; $t80 = $l18; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$t81 = $l1 + 553; if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$l3 = ord($__astroPHP_M[$t81]);
$t82 = $l1 + 553; $t83 = $l3 & 223; if ($t82 < 0 || $t82 + 1 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255);
C616::f616($l4, $l1);
$t84 = $l4 + 4; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l11 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = $l4; if ($t85 < 0 || $t85 + 1 > $__astroPHP_N) __oob($t85);
$l14 = ord($__astroPHP_M[$t85]);
$t86 = $l1 + 553; $t87 = $l3; if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255);
$t88 = $l1 + 548; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l15 = unpack('V', $__astroPHP_M, $t88)[1];
do {
do {
$t89 = $l1 + 544; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l16 = unpack('V', $__astroPHP_M, $t89)[1];
$t90 = $l16 + 8; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l13 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = $l13 + 16; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l17 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = ($l17 >= 20);
if ($t92) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l17 = (($l17 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t93 = $l13; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = ($l17 < (unpack('V', $__astroPHP_M, $t93)[1]));
if ($t94) { break 1; }
$t95 = $l13 + 16; $t96 = $l17; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$l3 = $l17;
} while (false);
$l13 = $l3;
$l3 = $l13;
do {
$t97 = $l13;
if ($t97) { break 1; }
$t98 = C1786::f1786($l16, 4, 20);
$l3 = $t98;
} while (false);
$l3 = $l3;
$t99 = ($l3 === 0);
if ($t99) { break 2; }
$t100 = $l3 + 16; $t101 = 4294967295; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l3 + 12; $t103 = $l11; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l3 + 8; $t105 = $l14; if ($t104 < 0 || $t104 + 1 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255);
$t106 = $l3 + 4; $t107 = $l15; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l3; $t109 = ($l19 & 0xFFFFFFFF); if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$l3 = $l3;
} while (false);
$l13 = $l3;
$t110 = $l1 + 288; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
$l18 = unpack('P', $__astroPHP_M, $t110)[1];
do {
do {
do {
$t111 = $l1 + 296; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
$l3 = ((unpack('P', $__astroPHP_M, $t111)[1]) & 0xFFFFFFFF);
$t112 = (($l3 & 255) !== 100);
if ($t112) { break 1; }
$t113 = $l1 + 548; $t114 = __shru64($l18, 32); if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t115 = $l4 + 48; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
$l18 = unpack('P', $__astroPHP_M, $t115)[1];
$t116 = $l4 + 56; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
$l19 = unpack('P', $__astroPHP_M, $t116)[1];
break 2;
} while (false);
$t117 = (($l3 & 255) !== 134);
if ($t117) { break 2; }
$t118 = $l1 + 548; $t119 = __shru64($l18, 32); if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t120 = $l4 + 48; if ($t120 < 0 || $t120 + 8 > $__astroPHP_N) __oob($t120);
$l18 = unpack('P', $__astroPHP_M, $t120)[1];
$t121 = $l4 + 56; if ($t121 < 0 || $t121 + 8 > $__astroPHP_N) __oob($t121);
$l19 = unpack('P', $__astroPHP_M, $t121)[1];
} while (false);
$t122 = $l1 + 288; $t123 = $l18; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
__st64($__astroPHP_M, $t122, $t123);
$t124 = $l1 + 296; $t125 = $l19; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
__st64($__astroPHP_M, $t124, $t125);
} while (false);
$t126 = $l1 + 548; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$l11 = unpack('V', $__astroPHP_M, $t126)[1];
$t127 = $l1 + 544; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l1 = unpack('V', $__astroPHP_M, $t127)[1];
$l3 = 0;
do {
$t128 = ($l9 !== 1);
if ($t128) { break 1; }
do {
do {
$t129 = $l1 + 8; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l9 = unpack('V', $__astroPHP_M, $t129)[1];
$t130 = $l9 + 16; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l14 = unpack('V', $__astroPHP_M, $t130)[1];
$t131 = ($l14 >= 24);
if ($t131) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l14 = (($l14 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t132 = $l9; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$t133 = ($l14 < (unpack('V', $__astroPHP_M, $t132)[1]));
if ($t133) { break 1; }
$t134 = $l9 + 16; $t135 = $l14; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroPHP_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroPHP_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$l3 = $l14;
} while (false);
$l9 = $l3;
$l3 = $l9;
do {
$t136 = $l9;
if ($t136) { break 1; }
$t137 = C1786::f1786($l1, 4, 24);
$l3 = $t137;
} while (false);
$l3 = $l3;
$t138 = ($l3 === 0);
if ($t138) { break 2; }
$l9 = ($l4 + 20) & 0xFFFFFFFF;
$t139 = $l9 + 16; if ($t139 < 0 || $t139 + 8 > $__astroPHP_N) __oob($t139);
$t140 = $l3 + 16; $t141 = unpack('P', $__astroPHP_M, $t139)[1]; if ($t140 < 0 || $t140 + 8 > $__astroPHP_N) __oob($t140);
__st64($__astroPHP_M, $t140, $t141);
$t142 = $l9 + 8; if ($t142 < 0 || $t142 + 8 > $__astroPHP_N) __oob($t142);
$t143 = $l3 + 8; $t144 = unpack('P', $__astroPHP_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
__st64($__astroPHP_M, $t143, $t144);
$t145 = $l9; if ($t145 < 0 || $t145 + 8 > $__astroPHP_N) __oob($t145);
$t146 = $l3; $t147 = unpack('P', $__astroPHP_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
__st64($__astroPHP_M, $t146, $t147);
$l3 = $l3;
} while (false);
$l14 = $l3;
do {
do {
$t148 = $l1 + 8; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$l9 = unpack('V', $__astroPHP_M, $t148)[1];
$t149 = $l9 + 16; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$l15 = unpack('V', $__astroPHP_M, $t149)[1];
$t150 = ($l15 >= 44);
if ($t150) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l15 = (($l15 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t151 = $l9; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$t152 = ($l15 < (unpack('V', $__astroPHP_M, $t151)[1]));
if ($t152) { break 1; }
$t153 = $l9 + 16; $t154 = $l15; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$l3 = $l15;
} while (false);
$l9 = $l3;
$l3 = $l9;
do {
$t155 = $l9;
if ($t155) { break 1; }
$t156 = C1786::f1786($l1, 4, 44);
$l3 = $t156;
} while (false);
$l1 = $l3;
$t157 = ($l1 === 0);
if ($t157) { break 1; }
$t158 = $l1 + 42; $t159 = 0; if ($t158 < 0 || $t158 + 1 > $__astroPHP_N) __oob($t158);
$__astroPHP_M[$t158] = chr($t159 & 255);
$t160 = $l1 + 40; $t161 = $l5; if ($t160 < 0 || $t160 + 1 > $__astroPHP_N) __oob($t160);
$__astroPHP_M[$t160] = chr($t161 & 255);
$t162 = $l1 + 32; $t163 = 4294967295; if ($t162 < 0 || $t162 + 8 > $__astroPHP_N) __oob($t162);
__st64($__astroPHP_M, $t162, $t163);
$t164 = $l1 + 28; $t165 = $l13; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$__astroPHP_M[$t164] = chr($t165 & 255); $__astroPHP_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroPHP_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroPHP_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l1 + 24; $t167 = $l12; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255); $__astroPHP_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroPHP_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroPHP_M[$t166 + 3] = chr(($t167 >> 24) & 255);
$t168 = $l1 + 20; $t169 = $l14; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$__astroPHP_M[$t168] = chr($t169 & 255); $__astroPHP_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroPHP_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroPHP_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$t170 = $l1 + 16; $t171 = $l10; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$__astroPHP_M[$t170] = chr($t171 & 255); $__astroPHP_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroPHP_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroPHP_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l1 + 12; $t173 = $l6; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$__astroPHP_M[$t172] = chr($t173 & 255); $__astroPHP_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroPHP_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroPHP_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$t174 = $l1 + 8; $t175 = $l7; if ($t174 < 0 || $t174 + 1 > $__astroPHP_N) __oob($t174);
$__astroPHP_M[$t174] = chr($t175 & 255);
$t176 = $l1 + 4; $t177 = $l11; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255); $__astroPHP_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroPHP_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroPHP_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l1; $t179 = $l2; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255); $__astroPHP_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroPHP_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroPHP_M[$t178 + 3] = chr(($t179 >> 24) & 255);
$t180 = $l1 + 41; $t181 = (int)((($l8 & 255) === 126)); if ($t180 < 0 || $t180 + 1 > $__astroPHP_N) __oob($t180);
$__astroPHP_M[$t180] = chr($t181 & 255);
$l1 = $l1;
$l3 = 4;
break 2;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t182 = $l0 + 4; $t183 = $l1; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$__astroPHP_M[$t182] = chr($t183 & 255); $__astroPHP_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroPHP_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroPHP_M[$t182 + 3] = chr(($t183 >> 24) & 255);
$t184 = $l0; $t185 = $l3; if ($t184 < 0 || $t184 + 1 > $__astroPHP_N) __oob($t184);
$__astroPHP_M[$t184] = chr($t185 & 255);
$__astroPHP_G0 = ($l4 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
