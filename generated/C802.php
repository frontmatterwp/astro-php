<?php
namespace AstroPHP\Internal\Generated;
final class C802 {
public static function f802($l0, $l1, $l2, $l3) {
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
$l20 = 0;
$l4 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
C649::f649(($l4 + 48) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 56; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l5 = ord($__astroPHP_M[$t0]);
$t1 = $l4 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l4 + 48; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l7 = ord($__astroPHP_M[$t2]);
C614::f614(($l4 + 16) & 0xFFFFFFFF, $l1, 3, 3);
$t3 = $l4 + 44; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l8 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l4 + 24; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l9 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l4 + 20; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l10 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l4 + 16; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l11 = unpack('V', $__astroPHP_M, $t6)[1];
do {
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = (((((unpack('P', $__astroPHP_M, $t7)[1]) & 0xFFFFFFFF)) & 255) === 99);
if ($t8) { break 1; }
$l12 = 0;
break 2;
} while (false);
$t9 = $l1 + 288; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l19 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 292; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l1 + 548; $t12 = unpack('V', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t13 = $l4 + 48; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l20 = unpack('P', $__astroPHP_M, $t13)[1];
$t14 = $l4 + 56; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = $l1 + 296; $t16 = unpack('P', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l1 + 288; $t18 = $l20; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l1 + 553; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$l12 = ord($__astroPHP_M[$t19]);
$t20 = $l1 + 553; $t21 = $l12 & 223; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255);
C616::f616(($l4 + 8) & 0xFFFFFFFF, $l1);
$t22 = $l4 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l13 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l4 + 8; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$l14 = ord($__astroPHP_M[$t23]);
$t24 = $l1 + 553; $t25 = $l12; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255);
$t26 = $l1 + 548; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l15 = unpack('V', $__astroPHP_M, $t26)[1];
do {
do {
$t27 = $l1 + 544; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l16 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l16 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l17 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l17 + 16; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l18 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = ($l18 >= 20);
if ($t30) { break 1; }
$l12 = 0;
break 2;
} while (false);
$l12 = 0;
$l18 = (($l18 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t31 = $l17; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = ($l18 < (unpack('V', $__astroPHP_M, $t31)[1]));
if ($t32) { break 1; }
$t33 = $l17 + 16; $t34 = $l18; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l12 = $l18;
} while (false);
$l17 = $l12;
$l12 = $l17;
do {
$t35 = $l17;
if ($t35) { break 1; }
$t36 = C1786::f1786($l16, 4, 20);
$l12 = $t36;
} while (false);
$l12 = $l12;
$t37 = ($l12 === 0);
if ($t37) { break 2; }
$t38 = $l12 + 16; $t39 = 4294967295; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l12 + 12; $t41 = $l13; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l12 + 8; $t43 = $l14; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255);
$t44 = $l12 + 4; $t45 = $l15; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l12; $t47 = ($l19 & 0xFFFFFFFF); if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$l12 = $l12;
} while (false);
$l17 = $l12;
$t48 = $l1 + 288; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$l20 = unpack('P', $__astroPHP_M, $t48)[1];
do {
do {
do {
$t49 = $l1 + 296; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$l12 = ((unpack('P', $__astroPHP_M, $t49)[1]) & 0xFFFFFFFF);
$t50 = (($l12 & 255) !== 100);
if ($t50) { break 1; }
$t51 = $l1 + 548; $t52 = __shru64($l20, 32); if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t53 = $l4 + 48; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$l20 = unpack('P', $__astroPHP_M, $t53)[1];
$t54 = $l4 + 56; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$l19 = unpack('P', $__astroPHP_M, $t54)[1];
break 2;
} while (false);
$t55 = (($l12 & 255) !== 134);
if ($t55) { break 2; }
$t56 = $l1 + 548; $t57 = __shru64($l20, 32); if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t58 = $l4 + 48; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$l20 = unpack('P', $__astroPHP_M, $t58)[1];
$t59 = $l4 + 56; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$l19 = unpack('P', $__astroPHP_M, $t59)[1];
} while (false);
$t60 = $l1 + 288; $t61 = $l20; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = $l1 + 296; $t63 = $l19; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
} while (false);
do {
$t64 = ($l11 !== 1);
if ($t64) { break 1; }
$t65 = C803::f803($l10, $l9);
$l13 = $t65;
do {
$t66 = $l1 + 328; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l12 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = $l1 + 320; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = ($l12 !== (unpack('V', $__astroPHP_M, $t67)[1]));
if ($t68) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t69 = $l1 + 324; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = (((unpack('V', $__astroPHP_M, $t69)[1]) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t71 = $l13; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l1 + 328; $t73 = ($l12 + 1) & 0xFFFFFFFF; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
} while (false);
do {
do {
do {
$t74 = $l3 & 255;
if ($t74 === 0) { break 3; } elseif ($t74 === 1) { break 1; } elseif ($t74 === 2) { break 2; } else { break 3; }
} while (false);
$t75 = C1565::f1565(($l8 + 8) & 0xFFFFFFFF);
$t76 = $t75;
if ($t76) { break 2; }
$t77 = $l8; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = $l8 + 4; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = C621::f621(unpack('V', $__astroPHP_M, $t77)[1], unpack('V', $__astroPHP_M, $t78)[1]);
$l13 = $t79;
do {
$t80 = $l1 + 328; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l12 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l1 + 320; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = ($l12 !== (unpack('V', $__astroPHP_M, $t81)[1]));
if ($t82) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t83 = $l1 + 324; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = (((unpack('V', $__astroPHP_M, $t83)[1]) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t85 = $l13; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l1 + 328; $t87 = ($l12 + 1) & 0xFFFFFFFF; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
break 2;
} while (false);
do {
$t88 = ($l17 === 0);
if ($t88) { break 1; }
$t89 = $l17; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = $l17 + 4; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = C804::f804(unpack('V', $__astroPHP_M, $t89)[1], unpack('V', $__astroPHP_M, $t90)[1]);
$l13 = $t91;
do {
$t92 = $l1 + 328; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l12 = unpack('V', $__astroPHP_M, $t92)[1];
$t93 = $l1 + 320; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = ($l12 !== (unpack('V', $__astroPHP_M, $t93)[1]));
if ($t94) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t95 = $l1 + 324; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$t96 = (((unpack('V', $__astroPHP_M, $t95)[1]) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t97 = $l13; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l1 + 328; $t99 = ($l12 + 1) & 0xFFFFFFFF; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
} while (false);
do {
$t100 = $l8 + 24; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l12 = unpack('V', $__astroPHP_M, $t100)[1];
$t101 = ($l12 === 0);
if ($t101) { break 1; }
$t102 = $l12; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = $l12 + 4; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$t104 = C623::f623(unpack('V', $__astroPHP_M, $t102)[1], unpack('V', $__astroPHP_M, $t103)[1]);
$l13 = $t104;
do {
$t105 = $l1 + 328; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l12 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = $l1 + 320; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$t107 = ($l12 !== (unpack('V', $__astroPHP_M, $t106)[1]));
if ($t107) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t108 = $l1 + 324; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$t109 = (((unpack('V', $__astroPHP_M, $t108)[1]) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t110 = $l13; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l1 + 328; $t112 = ($l12 + 1) & 0xFFFFFFFF; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
} while (false);
do {
$t113 = $l8 + 12; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$l12 = unpack('V', $__astroPHP_M, $t113)[1];
$t114 = ($l12 !== 1);
if ($t114) { break 1; }
C1615::f1615($l4, ($l8 + 8) & 0xFFFFFFFF);
$t115 = $l4 + 4; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$t116 = ((unpack('V', $__astroPHP_M, $t115)[1]) === 0);
if ($t116) { break 2; }
$t117 = $l4; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l12 = unpack('V', $__astroPHP_M, $t117)[1];
$t118 = ($l12 === 0);
if ($t118) { break 2; }
$t119 = $l12 + 44; if ($t119 < 0 || $t119 + 1 > $__astroPHP_N) __oob($t119);
$t120 = ((ord($__astroPHP_M[$t119])) !== 1);
if ($t120) { break 2; }
$t121 = $l12; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$t122 = $l12 + 4; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$t123 = C805::f805(unpack('V', $__astroPHP_M, $t121)[1], unpack('V', $__astroPHP_M, $t122)[1]);
$l13 = $t123;
do {
$t124 = $l1 + 328; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l12 = unpack('V', $__astroPHP_M, $t124)[1];
$t125 = $l1 + 320; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$t126 = ($l12 !== (unpack('V', $__astroPHP_M, $t125)[1]));
if ($t126) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t127 = $l1 + 324; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$t128 = (((unpack('V', $__astroPHP_M, $t127)[1]) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t129 = $l13; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l1 + 328; $t131 = ($l12 + 1) & 0xFFFFFFFF; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
break 2;
} while (false);
$t132 = $l8; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$t133 = $l8 + 4; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$t134 = C624::f624(unpack('V', $__astroPHP_M, $t132)[1], unpack('V', $__astroPHP_M, $t133)[1], $l12);
$l13 = $t134;
do {
$t135 = $l1 + 328; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$l12 = unpack('V', $__astroPHP_M, $t135)[1];
$t136 = $l1 + 320; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$t137 = ($l12 !== (unpack('V', $__astroPHP_M, $t136)[1]));
if ($t137) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t138 = $l1 + 324; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$t139 = (((unpack('V', $__astroPHP_M, $t138)[1]) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t140 = $l13; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l1 + 328; $t142 = ($l12 + 1) & 0xFFFFFFFF; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255); $__astroPHP_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroPHP_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroPHP_M[$t141 + 3] = chr(($t142 >> 24) & 255);
} while (false);
$t143 = $l1 + 548; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$l13 = unpack('V', $__astroPHP_M, $t143)[1];
$t144 = $l1 + 544; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$l12 = unpack('V', $__astroPHP_M, $t144)[1];
$l1 = 0;
do {
$t145 = ($l11 !== 1);
if ($t145) { break 1; }
do {
do {
$t146 = $l12 + 8; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$l11 = unpack('V', $__astroPHP_M, $t146)[1];
$t147 = $l11 + 16; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$l14 = unpack('V', $__astroPHP_M, $t147)[1];
$t148 = ($l14 >= 24);
if ($t148) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l14 = (($l14 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t149 = $l11; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$t150 = ($l14 < (unpack('V', $__astroPHP_M, $t149)[1]));
if ($t150) { break 1; }
$t151 = $l11 + 16; $t152 = $l14; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$l1 = $l14;
} while (false);
$l11 = $l1;
$l1 = $l11;
do {
$t153 = $l11;
if ($t153) { break 1; }
$t154 = C1786::f1786($l12, 4, 24);
$l1 = $t154;
} while (false);
$l1 = $l1;
$t155 = ($l1 === 0);
if ($t155) { break 2; }
$t156 = $l1 + 4; $t157 = $l9; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$__astroPHP_M[$t156] = chr($t157 & 255); $__astroPHP_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroPHP_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroPHP_M[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = $l1; $t159 = $l10; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$__astroPHP_M[$t158] = chr($t159 & 255); $__astroPHP_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroPHP_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroPHP_M[$t158 + 3] = chr(($t159 >> 24) & 255);
$l11 = ($l4 + 28) & 0xFFFFFFFF;
$t160 = $l11; if ($t160 < 0 || $t160 + 8 > $__astroPHP_N) __oob($t160);
$t161 = $l1 + 8; $t162 = unpack('P', $__astroPHP_M, $t160)[1]; if ($t161 < 0 || $t161 + 8 > $__astroPHP_N) __oob($t161);
__st64($__astroPHP_M, $t161, $t162);
$t163 = $l11 + 8; if ($t163 < 0 || $t163 + 8 > $__astroPHP_N) __oob($t163);
$t164 = $l1 + 16; $t165 = unpack('P', $__astroPHP_M, $t163)[1]; if ($t164 < 0 || $t164 + 8 > $__astroPHP_N) __oob($t164);
__st64($__astroPHP_M, $t164, $t165);
$l1 = $l1;
} while (false);
$l9 = $l1;
do {
do {
$t166 = $l12 + 8; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$l11 = unpack('V', $__astroPHP_M, $t166)[1];
$t167 = $l11 + 16; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$l10 = unpack('V', $__astroPHP_M, $t167)[1];
$t168 = ($l10 >= 44);
if ($t168) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l10 = (($l10 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t169 = $l11; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$t170 = ($l10 < (unpack('V', $__astroPHP_M, $t169)[1]));
if ($t170) { break 1; }
$t171 = $l11 + 16; $t172 = $l10; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$__astroPHP_M[$t171] = chr($t172 & 255); $__astroPHP_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroPHP_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroPHP_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$l1 = $l10;
} while (false);
$l11 = $l1;
$l1 = $l11;
do {
$t173 = $l11;
if ($t173) { break 1; }
$t174 = C1786::f1786($l12, 4, 44);
$l1 = $t174;
} while (false);
$l1 = $l1;
$t175 = ($l1 === 0);
if ($t175) { break 1; }
$t176 = $l1 + 42; $t177 = $l3; if ($t176 < 0 || $t176 + 1 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255);
$t178 = $l1 + 41; $t179 = 0; if ($t178 < 0 || $t178 + 1 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255);
$t180 = $l1 + 40; $t181 = $l5; if ($t180 < 0 || $t180 + 1 > $__astroPHP_N) __oob($t180);
$__astroPHP_M[$t180] = chr($t181 & 255);
$t182 = $l1 + 32; $t183 = 4294967295; if ($t182 < 0 || $t182 + 8 > $__astroPHP_N) __oob($t182);
__st64($__astroPHP_M, $t182, $t183);
$t184 = $l1 + 28; $t185 = $l17; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$__astroPHP_M[$t184] = chr($t185 & 255); $__astroPHP_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroPHP_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroPHP_M[$t184 + 3] = chr(($t185 >> 24) & 255);
$t186 = $l1 + 24; $t187 = $l8; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$__astroPHP_M[$t186] = chr($t187 & 255); $__astroPHP_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroPHP_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroPHP_M[$t186 + 3] = chr(($t187 >> 24) & 255);
$t188 = $l1 + 20; $t189 = $l9; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$__astroPHP_M[$t188] = chr($t189 & 255); $__astroPHP_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroPHP_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroPHP_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$t190 = $l1 + 16; $t191 = 0; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$__astroPHP_M[$t190] = chr($t191 & 255); $__astroPHP_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroPHP_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroPHP_M[$t190 + 3] = chr(($t191 >> 24) & 255);
$t192 = $l1 + 12; $t193 = $l6; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$__astroPHP_M[$t192] = chr($t193 & 255); $__astroPHP_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroPHP_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroPHP_M[$t192 + 3] = chr(($t193 >> 24) & 255);
$t194 = $l1 + 8; $t195 = $l7; if ($t194 < 0 || $t194 + 1 > $__astroPHP_N) __oob($t194);
$__astroPHP_M[$t194] = chr($t195 & 255);
$t196 = $l1 + 4; $t197 = $l13; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$__astroPHP_M[$t196] = chr($t197 & 255); $__astroPHP_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroPHP_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroPHP_M[$t196 + 3] = chr(($t197 >> 24) & 255);
$t198 = $l1; $t199 = $l2; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$__astroPHP_M[$t198] = chr($t199 & 255); $__astroPHP_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroPHP_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroPHP_M[$t198 + 3] = chr(($t199 >> 24) & 255);
$t200 = $l0 + 4; $t201 = $l1; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$__astroPHP_M[$t200] = chr($t201 & 255); $__astroPHP_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroPHP_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroPHP_M[$t200 + 3] = chr(($t201 >> 24) & 255);
$t202 = $l0; $t203 = 4; if ($t202 < 0 || $t202 + 1 > $__astroPHP_N) __oob($t202);
$__astroPHP_M[$t202] = chr($t203 & 255);
$__astroPHP_G0 = ($l4 + 64) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
