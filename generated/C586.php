<?php
namespace AstroPHP\Internal\Generated;
final class C586 {
public static function f586($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l15 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = ($l15 & 0xFFFFFFFF);
$l4 = 0;
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l5 = ((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF);
$t2 = (($l5 & 255) !== 39);
if ($t2) { break 1; }
do {
$t3 = $l1 + 298; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) !== 1);
if ($t4) { break 1; }
C150::f150($l1, $l3, ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l1 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t8 = $l2 + 32; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l15 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 40; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 296; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l15; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$l4 = 4;
} while (false);
$t14 = $l1 + 553; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l6 = ord($__astroPHP_M[$t14]);
$t15 = $l1 + 553; $t16 = $l6 | $l4; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
C611::f611(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
$t17 = $l2 + 24; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l4 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = ($l4 === 0);
if ($t18) { break 1; }
$t19 = $l1 + 543; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = (((((ord($__astroPHP_M[$t19])) + 4294967291) & 0xFFFFFFFF) & 255) >= 2);
if ($t20) { break 1; }
$t21 = $l4 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ((unpack('V', $__astroPHP_M, $t21)[1]) !== 1);
if ($t22) { break 1; }
$t23 = $l2 + 28; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$l7 = ord($__astroPHP_M[$t23]);
$l8 = ($l4 + 8) & 0xFFFFFFFF;
C1615::f1615(($l2 + 16) & 0xFFFFFFFF, $l8);
do {
$t24 = $l2 + 20; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ((unpack('V', $__astroPHP_M, $t24)[1]) === 0);
if ($t25) { break 1; }
$t26 = $l2 + 16; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = (unpack('V', $__astroPHP_M, $t26)[1]) + 36; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = (((int)(((ord($__astroPHP_M[$t27])) !== 255))) | $l7) & 1;
if ($t28) { break 2; }
$t29 = C612::f612($l8, 1080340);
$l7 = $t29;
$t30 = $l7 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l7 + 12; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = C613::f613(unpack('V', $__astroPHP_M, $t30)[1], unpack('V', $__astroPHP_M, $t31)[1]);
$l8 = $t32;
do {
$t33 = $l1 + 328; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l7 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l1 + 320; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ($l7 !== (unpack('V', $__astroPHP_M, $t34)[1]));
if ($t35) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t36 = $l1 + 324; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = (((unpack('V', $__astroPHP_M, $t36)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t38 = $l8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1 + 328; $t40 = ($l7 + 1) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
break 2;
} while (false);
C1881::f1881(0, 0, 1080324);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C614::f614(($l2 + 32) & 0xFFFFFFFF, $l1, 4, 2);
$t41 = $l2 + 60; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l8 = unpack('V', $__astroPHP_M, $t41)[1];
do {
$t42 = $l2 + 32; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = (((unpack('V', $__astroPHP_M, $t42)[1]) & 1) === 0);
if ($t43) { break 1; }
$t44 = $l2 + 36; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l2 + 40; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = C615::f615(unpack('V', $__astroPHP_M, $t44)[1], unpack('V', $__astroPHP_M, $t45)[1]);
$l9 = $t46;
do {
$t47 = $l1 + 328; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l7 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l1 + 320; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = ($l7 !== (unpack('V', $__astroPHP_M, $t48)[1]));
if ($t49) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t50 = $l1 + 324; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = (((unpack('V', $__astroPHP_M, $t50)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t52 = $l9; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l1 + 328; $t54 = ($l7 + 1) & 0xFFFFFFFF; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
} while (false);
do {
do {
do {
$t55 = $l1 + 552; if ($t55 < 0 || $t55 + 1 > $__astroPHP_N) __oob($t55);
$t56 = ((ord($__astroPHP_M[$t55])) === 1);
if ($t56) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$t57 = $l1 + 296; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$t58 = (((((unpack('P', $__astroPHP_M, $t57)[1]) & 0xFFFFFFFF)) & 255) !== 99);
if ($t58) { break 1; }
$t59 = $l1 + 288; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$l16 = unpack('P', $__astroPHP_M, $t59)[1];
$t60 = $l1 + 292; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l1 + 548; $t62 = unpack('V', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t63 = $l2 + 32; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$l15 = unpack('P', $__astroPHP_M, $t63)[1];
$t64 = $l2 + 40; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
$t65 = $l1 + 296; $t66 = unpack('P', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
__st64($__astroPHP_M, $t65, $t66);
$t67 = $l1 + 288; $t68 = $l15; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$t69 = $l1 + 553; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$l7 = ord($__astroPHP_M[$t69]);
$t70 = $l1 + 553; $t71 = $l7 & 223; if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255);
C616::f616(($l2 + 8) & 0xFFFFFFFF, $l1);
$t72 = $l2 + 12; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l10 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l2 + 8; if ($t73 < 0 || $t73 + 1 > $__astroPHP_N) __oob($t73);
$l11 = ord($__astroPHP_M[$t73]);
$t74 = $l1 + 553; $t75 = $l7; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255);
$t76 = $l1 + 548; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l12 = unpack('V', $__astroPHP_M, $t76)[1];
do {
do {
$t77 = $l1 + 544; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l13 = unpack('V', $__astroPHP_M, $t77)[1];
$t78 = $l13 + 8; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l9 = unpack('V', $__astroPHP_M, $t78)[1];
$t79 = $l9 + 16; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l14 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = ($l14 >= 20);
if ($t80) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$l14 = (($l14 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t81 = $l9; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = ($l14 < (unpack('V', $__astroPHP_M, $t81)[1]));
if ($t82) { break 1; }
$t83 = $l9 + 16; $t84 = $l14; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$l7 = $l14;
} while (false);
$l9 = $l7;
$l7 = $l9;
do {
$t85 = $l9;
if ($t85) { break 1; }
$t86 = C1786::f1786($l13, 4, 20);
$l7 = $t86;
} while (false);
$l7 = $l7;
$t87 = ($l7 === 0);
if ($t87) { break 2; }
$t88 = $l7 + 16; $t89 = 4294967295; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l7 + 12; $t91 = $l10; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l7 + 8; $t93 = $l11; if ($t92 < 0 || $t92 + 1 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255);
$t94 = $l7 + 4; $t95 = $l12; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l7; $t97 = ($l16 & 0xFFFFFFFF); if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$l7 = $l7;
} while (false);
$l7 = $l7;
$t98 = $l1 + 553; if ($t98 < 0 || $t98 + 1 > $__astroPHP_N) __oob($t98);
$t99 = $l1 + 553; $t100 = ((ord($__astroPHP_M[$t98])) & 251) | ($l6 & 4); if ($t99 < 0 || $t99 + 1 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255);
do {
$t101 = $l1 + 296; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
$t102 = (((unpack('P', $__astroPHP_M, $t101)[1]) & 256) === 0);
if ($t102) { break 1; }
$t103 = $l1 + 288; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$l15 = unpack('P', $__astroPHP_M, $t103)[1];
$t104 = C610::f610(($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
$l9 = $t104;
do {
$t105 = $l1 + 328; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l6 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = $l1 + 320; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$t107 = ($l6 !== (unpack('V', $__astroPHP_M, $t106)[1]));
if ($t107) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t108 = $l1 + 324; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$t109 = (((unpack('V', $__astroPHP_M, $t108)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t110 = $l9; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l1 + 328; $t112 = ($l6 + 1) & 0xFFFFFFFF; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
} while (false);
do {
$t113 = $l1 + 296; if ($t113 < 0 || $t113 + 1 > $__astroPHP_N) __oob($t113);
$t114 = ((ord($__astroPHP_M[$t113])) === 148);
if ($t114) { break 1; }
C149::f149($l1, 148);
} while (false);
$t115 = $l1 + 292; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$t116 = $l1 + 548; $t117 = unpack('V', $__astroPHP_M, $t115)[1]; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t118 = $l2 + 32; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
$l15 = unpack('P', $__astroPHP_M, $t118)[1];
$t119 = $l2 + 40; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
$t120 = $l1 + 296; $t121 = unpack('P', $__astroPHP_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroPHP_N) __oob($t120);
__st64($__astroPHP_M, $t120, $t121);
$t122 = $l1 + 288; $t123 = $l15; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
__st64($__astroPHP_M, $t122, $t123);
$t124 = $l0 + 4; $t125 = $l4; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l0 + 16; $t127 = (int)((($l5 & 255) === 39)); if ($t126 < 0 || $t126 + 1 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255);
$t128 = $l0 + 8; $t129 = $l7; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l0; $t131 = $l8; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l0 + 12; $t133 = $l3; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255); $__astroPHP_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroPHP_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroPHP_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
