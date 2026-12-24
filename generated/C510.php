<?php
namespace AstroPHP\Internal\Generated;
final class C510 {
public static function f510($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l7 = ($__astroPHP_G0 - 176) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
do {
do {
$t0 = $l1 + 312; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 0);
if ($t1) { break 1; }
$l8 = $l4;
$l9 = $l3;
break 2;
} while (false);
$l10 = ($l1 + 312) & 0xFFFFFFFF;
$l11 = ($l1 + 152) & 0xFFFFFFFF;
$l12 = ($l7 + 80) & 0xFFFFFFFF;
$l13 = ((($l7 + 16) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l14 = ($l1 + 320) & 0xFFFFFFFF;
$l15 = $l14;
$l3 = $l3;
$l4 = $l4;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$l3 = $l3;
do {
do {
do {
do {
do {
do {
do {
$t2 = ($l6 === 0);
if ($t2) { break 1; }
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) !== 129);
if ($t4) { break 1; }
$t5 = $l1 + 72; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l7 + 104; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$t8 = $l1 + 64; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l7 + 96; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l1 + 56; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l7 + 124; $t13 = unpack('V', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 206; if ($t14 < 0 || $t14 + 2 > $__astroPHP_N) __oob($t14);
$t15 = $l7 + 132; $t16 = (ord($__astroPHP_M[$t14]) | (ord($__astroPHP_M[$t14 + 1]) << 8)); if ($t15 < 0 || $t15 + 2 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255);
$t17 = $l1 + 36; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l7 + 128; $t19 = unpack('V', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 160; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l9 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l7 + 116; $t22 = $l9; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l7 + 112; $t24 = ($l9) ? 2147483649 : 2147483648; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
C151::f151(($l7 + 16) & 0xFFFFFFFF, $l1);
C207::f207($l1, ($l7 + 96) & 0xFFFFFFFF);
do {
$t25 = $l7 + 24; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l8 = ord($__astroPHP_M[$t25]);
$t26 = ($l8 === 108);
if ($t26) { break 1; }
$t27 = (($l8 & 254) === 162);
if ($t27) { break 1; }
$t28 = ($l8 === 166);
if ($t28) { break 1; }
$t29 = (((($l8 + 107) & 0xFFFFFFFF) & 255) < 12);
if ($t29) { break 1; }
$l9 = 0;
$t30 = (((($l8 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t30) { break 4; }
} while (false);
do {
$t31 = $l1 + 296; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$t32 = (((((((unpack('P', $__astroPHP_M, $t31)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t32) { break 1; }
$t33 = $l1 + 298; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$t34 = (((ord($__astroPHP_M[$t33])) & 1) === 0);
if ($t34) { break 1; }
$t35 = $l1 + 288; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$l22 = unpack('P', $__astroPHP_M, $t35)[1];
C150::f150($l1, ($l22 & 0xFFFFFFFF), ((__shru64($l22, 32)) & 0xFFFFFFFF));
} while (false);
$t36 = $l1 + 292; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l1 + 548; $t38 = unpack('V', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
C151::f151(($l7 + 96) & 0xFFFFFFFF, $l1);
$t39 = $l7 + 96; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$l22 = unpack('P', $__astroPHP_M, $t39)[1];
$t40 = $l7 + 104; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$l23 = unpack('P', $__astroPHP_M, $t40)[1];
$t41 = $l1 + 296; $t42 = $l23; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l1 + 288; $t44 = $l22; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l5; $t46 = 1; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255);
$l9 = ($l23 & 0xFFFFFFFF);
$l9 = ((int)((($l9 & 255) === 166))) | (((int)((((($l9 + 107) & 0xFFFFFFFF) & 255) < 12))) | ((int)((((($l9 + 4294967292) & 0xFFFFFFFF) & 255) < 88))));
$l8 = 1;
break 2;
} while (false);
do {
do {
$t47 = $l1 + 296; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = (((((unpack('P', $__astroPHP_M, $t47)[1]) & 0xFFFFFFFF)) & 255) === 101);
if ($t48) { break 1; }
$l9 = 0;
break 2;
} while (false);
$t49 = $l1 + 288; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = $l1 + 548; $t51 = __shru64((unpack('P', $__astroPHP_M, $t49)[1]), 32); if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
C151::f151(($l7 + 96) & 0xFFFFFFFF, $l1);
$t52 = $l7 + 96; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$l22 = unpack('P', $__astroPHP_M, $t52)[1];
$t53 = $l7 + 104; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 296; $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l1 + 288; $t57 = $l22; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$l9 = 1;
} while (false);
$l8 = 0;
} while (false);
$l8 = $l8;
$t58 = $l9;
if ($t58) { break 2; }
$l9 = $l8;
} while (false);
do {
do {
do {
$l8 = $l9;
$t59 = $l8;
if ($t59) { break 1; }
$t60 = $l1 + 553; if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$t61 = (ord($__astroPHP_M[$t60])) & 16;
if ($t61) { break 2; }
} while (false);
$t62 = $l1 + 296; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$t63 = ((ord($__astroPHP_M[$t62])) === 108);
if ($t63) { break 2; }
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t64 = $l1 + 296; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
$l22 = unpack('P', $__astroPHP_M, $t64)[1];
$l9 = ($l22 & 0xFFFFFFFF);
$t65 = (($l9 & 254) === 162);
if ($t65) { break 1; }
$t66 = $l8;
if ($t66) { break 15; }
$t67 = $l1 + 552; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$t68 = (((ord($__astroPHP_M[$t67])) & 1) === 0);
if ($t68) { break 15; }
$t69 = (($l22 & 256) !== 0);
if ($t69) { break 2; }
$t70 = (($l9 & 255) !== 96);
if ($t70) { break 2; }
$t71 = $l1 + 288; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
$t72 = $l1 + 548; $t73 = __shru64((unpack('P', $__astroPHP_M, $t71)[1]), 32); if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
C151::f151(($l7 + 96) & 0xFFFFFFFF, $l1);
$t74 = $l7 + 96; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$l22 = unpack('P', $__astroPHP_M, $t74)[1];
$t75 = $l7 + 104; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$t76 = $l1 + 296; $t77 = unpack('P', $__astroPHP_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
$t78 = $l1 + 288; $t79 = $l22; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = $l1 + 548; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l16 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l1 + 544; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l17 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = $l17 + 8; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l8 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l8 + 16; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l18 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = ($l18 >= 20);
if ($t84) { break 3; }
$l9 = 0;
break 4;
} while (false);
$t85 = (($l3 & 255) === 38);
if ($t85) { break 6; }
$l9 = 0;
$l8 = $l4;
$l3 = $l3;
break 7;
} while (false);
do {
$t86 = $l1 + 296; if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$l9 = ord($__astroPHP_M[$t86]);
$t87 = ($l9 === 107);
if ($t87) { break 1; }
$t88 = ($l9 !== 135);
if ($t88) { break 14; }
} while (false);
$t89 = $l1 + 160; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = unpack('V', $__astroPHP_M, $t89)[1];
if ($t90) { break 3; }
$l9 = 2147483648;
break 4;
} while (false);
$l9 = 0;
$l18 = (($l18 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t91 = $l8; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$t92 = ($l18 < (unpack('V', $__astroPHP_M, $t91)[1]));
if ($t92) { break 1; }
$t93 = $l8 + 16; $t94 = $l18; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$l9 = $l18;
} while (false);
$l8 = $l9;
$l9 = $l8;
do {
$t95 = $l8;
if ($t95) { break 1; }
$t96 = C1786::f1786($l17, 4, 20);
$l9 = $t96;
} while (false);
$l9 = $l9;
$t97 = ($l9 === 0);
if ($t97) { break 8; }
$t98 = $l9 + 16; $t99 = 4294967295; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l9 + 12; $t101 = $l4; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l9 + 8; $t103 = $l3; if ($t102 < 0 || $t102 + 1 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255);
$t104 = $l9 + 4; $t105 = $l16; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l9; $t107 = $l2; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$l4 = $l9;
$l3 = 37;
break 9;
} while (false);
C231::f231(($l7 + 96) & 0xFFFFFFFF, $l11);
$t108 = $l7 + 100; if ($t108 < 0 || $t108 + 8 > $__astroPHP_N) __oob($t108);
$l22 = unpack('P', $__astroPHP_M, $t108)[1];
$t109 = $l7 + 96; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l9 = unpack('V', $__astroPHP_M, $t109)[1];
} while (false);
$t110 = $l1 + 312; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
$l23 = unpack('P', $__astroPHP_M, $t110)[1];
$t111 = $l1 + 312; $t112 = 0; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l7 + 36; $t114 = $l22; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
__st64($__astroPHP_M, $t113, $t114);
$t115 = $l7 + 32; $t116 = $l9; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l1 + 296; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
$t118 = $l7 + 72; $t119 = unpack('P', $__astroPHP_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
__st64($__astroPHP_M, $t118, $t119);
$t120 = $l1 + 288; if ($t120 < 0 || $t120 + 8 > $__astroPHP_N) __oob($t120);
$t121 = $l7 + 64; $t122 = unpack('P', $__astroPHP_M, $t120)[1]; if ($t121 < 0 || $t121 + 8 > $__astroPHP_N) __oob($t121);
__st64($__astroPHP_M, $t121, $t122);
$t123 = $l1 + 72; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
$t124 = $l7 + 24; $t125 = unpack('P', $__astroPHP_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
__st64($__astroPHP_M, $t124, $t125);
$t126 = $l1 + 64; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
$t127 = $l7 + 16; $t128 = unpack('P', $__astroPHP_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
__st64($__astroPHP_M, $t127, $t128);
$t129 = $l1 + 328; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$t130 = $l7 + 92; $t131 = unpack('V', $__astroPHP_M, $t129)[1]; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l1 + 548; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$t133 = $l7 + 88; $t134 = unpack('V', $__astroPHP_M, $t132)[1]; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l1 + 206; if ($t135 < 0 || $t135 + 2 > $__astroPHP_N) __oob($t135);
$t136 = $l7 + 52; $t137 = (ord($__astroPHP_M[$t135]) | (ord($__astroPHP_M[$t135 + 1]) << 8)); if ($t136 < 0 || $t136 + 2 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255);
$t138 = $l1 + 36; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$t139 = $l7 + 48; $t140 = unpack('V', $__astroPHP_M, $t138)[1]; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l1 + 56; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$t142 = $l7 + 44; $t143 = unpack('V', $__astroPHP_M, $t141)[1]; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$__astroPHP_M[$t142] = chr($t143 & 255); $__astroPHP_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroPHP_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroPHP_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l7 + 80; $t145 = $l23; if ($t144 < 0 || $t144 + 8 > $__astroPHP_N) __oob($t144);
__st64($__astroPHP_M, $t144, $t145);
$t146 = $l1 + 553; if ($t146 < 0 || $t146 + 1 > $__astroPHP_N) __oob($t146);
$l9 = ord($__astroPHP_M[$t146]);
$t147 = C232::f232($l1);
$l18 = $t147;
do {
do {
$t148 = $l1 + 312; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$t149 = ((unpack('V', $__astroPHP_M, $t148)[1]) === 0);
if ($t149) { break 1; }
$t150 = $l1 + 553; $t151 = $l9; if ($t150 < 0 || $t150 + 1 > $__astroPHP_N) __oob($t150);
$__astroPHP_M[$t150] = chr($t151 & 255);
__copy($__astroPHP_M, ($l7 + 96) & 0xFFFFFFFF, ($l7 + 16) & 0xFFFFFFFF, 80);
$t152 = $l7 + 164; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$l18 = unpack('V', $__astroPHP_M, $t152)[1];
$t153 = $l7 + 160; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$l17 = unpack('V', $__astroPHP_M, $t153)[1];
$t154 = $l7 + 172; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$l8 = unpack('V', $__astroPHP_M, $t154)[1];
$t155 = $l7 + 168; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$l9 = unpack('V', $__astroPHP_M, $t155)[1];
$t156 = $l7 + 144; if ($t156 < 0 || $t156 + 8 > $__astroPHP_N) __oob($t156);
$l22 = unpack('P', $__astroPHP_M, $t156)[1];
$t157 = $l7 + 152; if ($t157 < 0 || $t157 + 8 > $__astroPHP_N) __oob($t157);
$l23 = unpack('P', $__astroPHP_M, $t157)[1];
C207::f207($l1, ($l7 + 96) & 0xFFFFFFFF);
$t158 = $l1 + 296; $t159 = $l23; if ($t158 < 0 || $t158 + 8 > $__astroPHP_N) __oob($t158);
__st64($__astroPHP_M, $t158, $t159);
$t160 = $l1 + 288; $t161 = $l22; if ($t160 < 0 || $t160 + 8 > $__astroPHP_N) __oob($t160);
__st64($__astroPHP_M, $t160, $t161);
$t162 = $l1 + 548; $t163 = $l9; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$__astroPHP_M[$t162] = chr($t163 & 255); $__astroPHP_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroPHP_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroPHP_M[$t162 + 3] = chr(($t163 >> 24) & 255);
do {
$t164 = $l1 + 328; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$l16 = unpack('V', $__astroPHP_M, $t164)[1];
$t165 = ($l16 < $l8);
if ($t165) { break 1; }
$t166 = $l1 + 328; $t167 = $l8; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255); $__astroPHP_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroPHP_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroPHP_M[$t166 + 3] = chr(($t167 >> 24) & 255);
$t168 = ($l16 === $l8);
if ($t168) { break 1; }
$t169 = $l1 + 324; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$l9 = ((unpack('V', $__astroPHP_M, $t169)[1]) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = ($l16 - $l8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l9;
C208::f208($l9);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l16 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l8 = $l16;
$t170 = $l16;
if ($t170) { continue 1; }
break;
}
} while (false);
do {
$t171 = $l10; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$t172 = ((unpack('V', $__astroPHP_M, $t171)[1]) === 0);
if ($t172) { break 1; }
C208::f208($l10);
} while (false);
$t173 = $l1 + 316; $t174 = $l18; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$__astroPHP_M[$t173] = chr($t174 & 255); $__astroPHP_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroPHP_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroPHP_M[$t173 + 3] = chr(($t174 >> 24) & 255);
$t175 = $l1 + 312; $t176 = $l17; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$__astroPHP_M[$t175] = chr($t176 & 255); $__astroPHP_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroPHP_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroPHP_M[$t175 + 3] = chr(($t176 >> 24) & 255);
$l9 = 0;
break 2;
} while (false);
do {
$t177 = $l7 + 32; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$t178 = (__s32((unpack('V', $__astroPHP_M, $t177)[1])) < __s32(2147483650));
if ($t178) { break 1; }
do {
$t179 = $l7 + 40; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$l8 = unpack('V', $__astroPHP_M, $t179)[1];
$t180 = ($l8 === 0);
if ($t180) { break 1; }
$t181 = $l7 + 36; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$l9 = unpack('V', $__astroPHP_M, $t181)[1];
$l8 = $l8;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l9;
C208::f208($l9);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l16 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l8 = $l16;
$t182 = $l16;
if ($t182) { continue 1; }
break;
}
} while (false);
C112::f112($l13, 4, 4);
} while (false);
do {
$t183 = $l7 + 80; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$t184 = ((unpack('V', $__astroPHP_M, $t183)[1]) === 0);
if ($t184) { break 1; }
C208::f208($l12);
} while (false);
$l9 = $l18;
} while (false);
$l8 = $l9;
$t185 = ($l8 === 0);
if ($t185) { break 9; }
$t186 = $l1 + 548; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$l18 = unpack('V', $__astroPHP_M, $t186)[1];
do {
do {
$t187 = $l1 + 544; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$l19 = unpack('V', $__astroPHP_M, $t187)[1];
$t188 = $l19 + 8; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$l16 = unpack('V', $__astroPHP_M, $t188)[1];
$t189 = $l16 + 16; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$l17 = unpack('V', $__astroPHP_M, $t189)[1];
$t190 = ($l17 >= 24);
if ($t190) { break 1; }
$l9 = 0;
break 2;
} while (false);
$l9 = 0;
$l17 = (($l17 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t191 = $l16; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
$t192 = ($l17 < (unpack('V', $__astroPHP_M, $t191)[1]));
if ($t192) { break 1; }
$t193 = $l16 + 16; $t194 = $l17; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$__astroPHP_M[$t193] = chr($t194 & 255); $__astroPHP_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroPHP_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroPHP_M[$t193 + 3] = chr(($t194 >> 24) & 255);
$l9 = $l17;
} while (false);
$l16 = $l9;
$l9 = $l16;
do {
$t195 = $l16;
if ($t195) { break 1; }
$t196 = C1786::f1786($l19, 4, 24);
$l9 = $t196;
} while (false);
$l9 = $l9;
$t197 = ($l9 === 0);
if ($t197) { break 6; }
$t198 = $l9 + 20; $t199 = 4294967295; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$__astroPHP_M[$t198] = chr($t199 & 255); $__astroPHP_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroPHP_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroPHP_M[$t198 + 3] = chr(($t199 >> 24) & 255);
$t200 = $l9 + 16; $t201 = $l8; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$__astroPHP_M[$t200] = chr($t201 & 255); $__astroPHP_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroPHP_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroPHP_M[$t200 + 3] = chr(($t201 >> 24) & 255);
$t202 = $l9 + 12; $t203 = $l4; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$__astroPHP_M[$t202] = chr($t203 & 255); $__astroPHP_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroPHP_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroPHP_M[$t202 + 3] = chr(($t203 >> 24) & 255);
$t204 = $l9 + 8; $t205 = $l3; if ($t204 < 0 || $t204 + 1 > $__astroPHP_N) __oob($t204);
$__astroPHP_M[$t204] = chr($t205 & 255);
$t206 = $l9 + 4; $t207 = $l18; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$__astroPHP_M[$t206] = chr($t207 & 255); $__astroPHP_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroPHP_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroPHP_M[$t206 + 3] = chr(($t207 >> 24) & 255);
$t208 = $l9; $t209 = $l2; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$__astroPHP_M[$t208] = chr($t209 & 255); $__astroPHP_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroPHP_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroPHP_M[$t208 + 3] = chr(($t209 >> 24) & 255);
$l4 = $l9;
$l3 = 38;
break 7;
} while (false);
$t210 = $l4 + 16; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$l9 = unpack('V', $__astroPHP_M, $t210)[1];
$t211 = $l4 + 12; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$l8 = unpack('V', $__astroPHP_M, $t211)[1];
$t212 = $l4 + 8; if ($t212 < 0 || $t212 + 1 > $__astroPHP_N) __oob($t212);
$l3 = ord($__astroPHP_M[$t212]);
} while (false);
$l16 = $l3;
$l8 = $l8;
$l9 = $l9;
$t213 = $l5; if ($t213 < 0 || $t213 + 1 > $__astroPHP_N) __oob($t213);
$l3 = ord($__astroPHP_M[$t213]);
C517::f517(($l7 + 96) & 0xFFFFFFFF, $l1, 1);
$t214 = $l1 + 548; if ($t214 < 0 || $t214 + 4 > $__astroPHP_N) __oob($t214);
$l18 = unpack('V', $__astroPHP_M, $t214)[1];
do {
$t215 = ($l3 !== 1);
if ($t215) { break 1; }
$t216 = $l7 + 96; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$t217 = $l7 + 100; if ($t217 < 0 || $t217 + 4 > $__astroPHP_N) __oob($t217);
$t218 = C518::f518(unpack('V', $__astroPHP_M, $t216)[1], unpack('V', $__astroPHP_M, $t217)[1]);
$l4 = $t218;
do {
$t219 = $l1 + 328; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$l3 = unpack('V', $__astroPHP_M, $t219)[1];
$t220 = $l1 + 320; if ($t220 < 0 || $t220 + 4 > $__astroPHP_N) __oob($t220);
$t221 = ($l3 !== (unpack('V', $__astroPHP_M, $t220)[1]));
if ($t221) { break 1; }
C201::f201($l15);
} while (false);
$t222 = $l1 + 324; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$t223 = (((unpack('V', $__astroPHP_M, $t222)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t224 = $l4; if ($t223 < 0 || $t223 + 4 > $__astroPHP_N) __oob($t223);
$__astroPHP_M[$t223] = chr($t224 & 255); $__astroPHP_M[$t223 + 1] = chr(($t224 >> 8) & 255); $__astroPHP_M[$t223 + 2] = chr(($t224 >> 16) & 255); $__astroPHP_M[$t223 + 3] = chr(($t224 >> 24) & 255);
$t225 = $l1 + 328; $t226 = ($l3 + 1) & 0xFFFFFFFF; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$__astroPHP_M[$t225] = chr($t226 & 255); $__astroPHP_M[$t225 + 1] = chr(($t226 >> 8) & 255); $__astroPHP_M[$t225 + 2] = chr(($t226 >> 16) & 255); $__astroPHP_M[$t225 + 3] = chr(($t226 >> 24) & 255);
} while (false);
do {
do {
$t227 = $l1 + 544; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$l19 = unpack('V', $__astroPHP_M, $t227)[1];
$t228 = $l19 + 8; if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$l4 = unpack('V', $__astroPHP_M, $t228)[1];
$t229 = $l4 + 16; if ($t229 < 0 || $t229 + 4 > $__astroPHP_N) __oob($t229);
$l17 = unpack('V', $__astroPHP_M, $t229)[1];
$t230 = ($l17 >= 68);
if ($t230) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l17 = (($l17 + 4294967228) & 0xFFFFFFFF) & 4294967292;
$t231 = $l4; if ($t231 < 0 || $t231 + 4 > $__astroPHP_N) __oob($t231);
$t232 = ($l17 < (unpack('V', $__astroPHP_M, $t231)[1]));
if ($t232) { break 1; }
$t233 = $l4 + 16; $t234 = $l17; if ($t233 < 0 || $t233 + 4 > $__astroPHP_N) __oob($t233);
$__astroPHP_M[$t233] = chr($t234 & 255); $__astroPHP_M[$t233 + 1] = chr(($t234 >> 8) & 255); $__astroPHP_M[$t233 + 2] = chr(($t234 >> 16) & 255); $__astroPHP_M[$t233 + 3] = chr(($t234 >> 24) & 255);
$l3 = $l17;
} while (false);
$l4 = $l3;
$l3 = $l4;
do {
$t235 = $l4;
if ($t235) { break 1; }
$t236 = C1786::f1786($l19, 4, 68);
$l3 = $t236;
} while (false);
$l3 = $l3;
$t237 = ($l3 === 0);
if ($t237) { break 4; }
$t238 = $l3 + 4; $t239 = $l18; if ($t238 < 0 || $t238 + 4 > $__astroPHP_N) __oob($t238);
$__astroPHP_M[$t238] = chr($t239 & 255); $__astroPHP_M[$t238 + 1] = chr(($t239 >> 8) & 255); $__astroPHP_M[$t238 + 2] = chr(($t239 >> 16) & 255); $__astroPHP_M[$t238 + 3] = chr(($t239 >> 24) & 255);
$t240 = $l3; $t241 = $l2; if ($t240 < 0 || $t240 + 4 > $__astroPHP_N) __oob($t240);
$__astroPHP_M[$t240] = chr($t241 & 255); $__astroPHP_M[$t240 + 1] = chr(($t241 >> 8) & 255); $__astroPHP_M[$t240 + 2] = chr(($t241 >> 16) & 255); $__astroPHP_M[$t240 + 3] = chr(($t241 >> 24) & 255);
$t242 = $l3 + 12; $t243 = $l8; if ($t242 < 0 || $t242 + 4 > $__astroPHP_N) __oob($t242);
$__astroPHP_M[$t242] = chr($t243 & 255); $__astroPHP_M[$t242 + 1] = chr(($t243 >> 8) & 255); $__astroPHP_M[$t242 + 2] = chr(($t243 >> 16) & 255); $__astroPHP_M[$t242 + 3] = chr(($t243 >> 24) & 255);
$t244 = $l3 + 8; $t245 = $l16; if ($t244 < 0 || $t244 + 1 > $__astroPHP_N) __oob($t244);
$__astroPHP_M[$t244] = chr($t245 & 255);
$t246 = $l3 + 16; $t247 = $l9; if ($t246 < 0 || $t246 + 4 > $__astroPHP_N) __oob($t246);
$__astroPHP_M[$t246] = chr($t247 & 255); $__astroPHP_M[$t246 + 1] = chr(($t247 >> 8) & 255); $__astroPHP_M[$t246 + 2] = chr(($t247 >> 16) & 255); $__astroPHP_M[$t246 + 3] = chr(($t247 >> 24) & 255);
$t248 = $l3 + 64; $t249 = 4294967295; if ($t248 < 0 || $t248 + 4 > $__astroPHP_N) __oob($t248);
$__astroPHP_M[$t248] = chr($t249 & 255); $__astroPHP_M[$t248 + 1] = chr(($t249 >> 8) & 255); $__astroPHP_M[$t248 + 2] = chr(($t249 >> 16) & 255); $__astroPHP_M[$t248 + 3] = chr(($t249 >> 24) & 255);
$t250 = $l7 + 96; if ($t250 < 0 || $t250 + 8 > $__astroPHP_N) __oob($t250);
$t251 = $l3 + 20; $t252 = unpack('P', $__astroPHP_M, $t250)[1]; if ($t251 < 0 || $t251 + 8 > $__astroPHP_N) __oob($t251);
__st64($__astroPHP_M, $t251, $t252);
$t253 = $l7 + 104; if ($t253 < 0 || $t253 + 8 > $__astroPHP_N) __oob($t253);
$t254 = $l3 + 28; $t255 = unpack('P', $__astroPHP_M, $t253)[1]; if ($t254 < 0 || $t254 + 8 > $__astroPHP_N) __oob($t254);
__st64($__astroPHP_M, $t254, $t255);
$t256 = $l7 + 112; if ($t256 < 0 || $t256 + 8 > $__astroPHP_N) __oob($t256);
$t257 = $l3 + 36; $t258 = unpack('P', $__astroPHP_M, $t256)[1]; if ($t257 < 0 || $t257 + 8 > $__astroPHP_N) __oob($t257);
__st64($__astroPHP_M, $t257, $t258);
$t259 = $l7 + 120; if ($t259 < 0 || $t259 + 8 > $__astroPHP_N) __oob($t259);
$t260 = $l3 + 44; $t261 = unpack('P', $__astroPHP_M, $t259)[1]; if ($t260 < 0 || $t260 + 8 > $__astroPHP_N) __oob($t260);
__st64($__astroPHP_M, $t260, $t261);
$t262 = $l7 + 128; if ($t262 < 0 || $t262 + 8 > $__astroPHP_N) __oob($t262);
$t263 = $l3 + 52; $t264 = unpack('P', $__astroPHP_M, $t262)[1]; if ($t263 < 0 || $t263 + 8 > $__astroPHP_N) __oob($t263);
__st64($__astroPHP_M, $t263, $t264);
$t265 = $l7 + 136; if ($t265 < 0 || $t265 + 4 > $__astroPHP_N) __oob($t265);
$t266 = $l3 + 60; $t267 = unpack('V', $__astroPHP_M, $t265)[1]; if ($t266 < 0 || $t266 + 4 > $__astroPHP_N) __oob($t266);
$__astroPHP_M[$t266] = chr($t267 & 255); $__astroPHP_M[$t266 + 1] = chr(($t267 >> 8) & 255); $__astroPHP_M[$t266 + 2] = chr(($t267 >> 16) & 255); $__astroPHP_M[$t266 + 3] = chr(($t267 >> 24) & 255);
$l4 = $l3;
$l3 = 26;
break 5;
} while (false);
$t268 = (($l3 & 255) !== 38);
if ($t268) { break 2; }
$t269 = $l1 + 548; if ($t269 < 0 || $t269 + 4 > $__astroPHP_N) __oob($t269);
$t270 = C574::f574($l2, unpack('V', $__astroPHP_M, $t269)[1]);
$l16 = $t270;
do {
$t271 = $l1 + 328; if ($t271 < 0 || $t271 + 4 > $__astroPHP_N) __oob($t271);
$l9 = unpack('V', $__astroPHP_M, $t271)[1];
$t272 = $l1 + 320; if ($t272 < 0 || $t272 + 4 > $__astroPHP_N) __oob($t272);
$t273 = ($l9 !== (unpack('V', $__astroPHP_M, $t272)[1]));
if ($t273) { break 1; }
C201::f201($l15);
} while (false);
$t274 = $l1 + 324; if ($t274 < 0 || $t274 + 4 > $__astroPHP_N) __oob($t274);
$t275 = (((unpack('V', $__astroPHP_M, $t274)[1]) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t276 = $l16; if ($t275 < 0 || $t275 + 4 > $__astroPHP_N) __oob($t275);
$__astroPHP_M[$t275] = chr($t276 & 255); $__astroPHP_M[$t275 + 1] = chr(($t276 >> 8) & 255); $__astroPHP_M[$t275 + 2] = chr(($t276 >> 16) & 255); $__astroPHP_M[$t275 + 3] = chr(($t276 >> 24) & 255);
$t277 = $l1 + 328; $t278 = ($l9 + 1) & 0xFFFFFFFF; if ($t277 < 0 || $t277 + 4 > $__astroPHP_N) __oob($t277);
$__astroPHP_M[$t277] = chr($t278 & 255); $__astroPHP_M[$t277 + 1] = chr(($t278 >> 8) & 255); $__astroPHP_M[$t277 + 2] = chr(($t278 >> 16) & 255); $__astroPHP_M[$t277 + 3] = chr(($t278 >> 24) & 255);
break 2;
} while (false);
do {
$t279 = (($l3 & 255) !== 38);
if ($t279) { break 1; }
$t280 = $l1 + 548; if ($t280 < 0 || $t280 + 4 > $__astroPHP_N) __oob($t280);
$t281 = C574::f574($l2, unpack('V', $__astroPHP_M, $t280)[1]);
$l16 = $t281;
do {
$t282 = $l1 + 328; if ($t282 < 0 || $t282 + 4 > $__astroPHP_N) __oob($t282);
$l9 = unpack('V', $__astroPHP_M, $t282)[1];
$t283 = $l1 + 320; if ($t283 < 0 || $t283 + 4 > $__astroPHP_N) __oob($t283);
$t284 = ($l9 !== (unpack('V', $__astroPHP_M, $t283)[1]));
if ($t284) { break 1; }
C201::f201($l14);
} while (false);
$t285 = $l1 + 324; if ($t285 < 0 || $t285 + 4 > $__astroPHP_N) __oob($t285);
$t286 = (((unpack('V', $__astroPHP_M, $t285)[1]) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t287 = $l16; if ($t286 < 0 || $t286 + 4 > $__astroPHP_N) __oob($t286);
$__astroPHP_M[$t286] = chr($t287 & 255); $__astroPHP_M[$t286 + 1] = chr(($t287 >> 8) & 255); $__astroPHP_M[$t286 + 2] = chr(($t287 >> 16) & 255); $__astroPHP_M[$t286 + 3] = chr(($t287 >> 24) & 255);
$t288 = $l1 + 328; $t289 = ($l9 + 1) & 0xFFFFFFFF; if ($t288 < 0 || $t288 + 4 > $__astroPHP_N) __oob($t288);
$__astroPHP_M[$t288] = chr($t289 & 255); $__astroPHP_M[$t288 + 1] = chr(($t289 >> 8) & 255); $__astroPHP_M[$t288 + 2] = chr(($t289 >> 16) & 255); $__astroPHP_M[$t288 + 3] = chr(($t289 >> 24) & 255);
} while (false);
C575::f575($l7, $l1, $l2, $l3, $l4, $l8);
$t290 = $l7 + 4; if ($t290 < 0 || $t290 + 4 > $__astroPHP_N) __oob($t290);
$l4 = unpack('V', $__astroPHP_M, $t290)[1];
$t291 = $l7; if ($t291 < 0 || $t291 + 1 > $__astroPHP_N) __oob($t291);
$l3 = ord($__astroPHP_M[$t291]);
break 3;
} while (false);
do {
$t292 = $l1 + 296; if ($t292 < 0 || $t292 + 8 > $__astroPHP_N) __oob($t292);
$t293 = (((((((unpack('P', $__astroPHP_M, $t292)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t293) { break 1; }
$t294 = $l1 + 298; if ($t294 < 0 || $t294 + 1 > $__astroPHP_N) __oob($t294);
$t295 = (((ord($__astroPHP_M[$t294])) & 1) === 0);
if ($t295) { break 1; }
$t296 = $l1 + 288; if ($t296 < 0 || $t296 + 8 > $__astroPHP_N) __oob($t296);
$l22 = unpack('P', $__astroPHP_M, $t296)[1];
C150::f150($l1, ($l22 & 0xFFFFFFFF), ((__shru64($l22, 32)) & 0xFFFFFFFF));
} while (false);
$t297 = $l1 + 292; if ($t297 < 0 || $t297 + 4 > $__astroPHP_N) __oob($t297);
$t298 = $l1 + 548; $t299 = unpack('V', $__astroPHP_M, $t297)[1]; if ($t298 < 0 || $t298 + 4 > $__astroPHP_N) __oob($t298);
$__astroPHP_M[$t298] = chr($t299 & 255); $__astroPHP_M[$t298 + 1] = chr(($t299 >> 8) & 255); $__astroPHP_M[$t298 + 2] = chr(($t299 >> 16) & 255); $__astroPHP_M[$t298 + 3] = chr(($t299 >> 24) & 255);
C151::f151(($l7 + 96) & 0xFFFFFFFF, $l1);
$t300 = $l7 + 96; if ($t300 < 0 || $t300 + 8 > $__astroPHP_N) __oob($t300);
$l22 = unpack('P', $__astroPHP_M, $t300)[1];
$t301 = $l7 + 104; if ($t301 < 0 || $t301 + 8 > $__astroPHP_N) __oob($t301);
$t302 = $l1 + 296; $t303 = unpack('P', $__astroPHP_M, $t301)[1]; if ($t302 < 0 || $t302 + 8 > $__astroPHP_N) __oob($t302);
__st64($__astroPHP_M, $t302, $t303);
$t304 = $l1 + 288; $t305 = $l22; if ($t304 < 0 || $t304 + 8 > $__astroPHP_N) __oob($t304);
__st64($__astroPHP_M, $t304, $t305);
$t306 = $l1 + 553; if ($t306 < 0 || $t306 + 1 > $__astroPHP_N) __oob($t306);
$l9 = ord($__astroPHP_M[$t306]);
$t307 = $l1 + 553; $t308 = $l9 | 1; if ($t307 < 0 || $t307 + 1 > $__astroPHP_N) __oob($t307);
$__astroPHP_M[$t307] = chr($t308 & 255);
C451::f451(($l7 + 8) & 0xFFFFFFFF, $l1);
$t309 = $l7 + 12; if ($t309 < 0 || $t309 + 4 > $__astroPHP_N) __oob($t309);
$l18 = unpack('V', $__astroPHP_M, $t309)[1];
$t310 = $l7 + 8; if ($t310 < 0 || $t310 + 1 > $__astroPHP_N) __oob($t310);
$l17 = ord($__astroPHP_M[$t310]);
$t311 = $l1 + 553; $t312 = $l9; if ($t311 < 0 || $t311 + 1 > $__astroPHP_N) __oob($t311);
$__astroPHP_M[$t311] = chr($t312 & 255);
do {
$t313 = $l1 + 296; if ($t313 < 0 || $t313 + 1 > $__astroPHP_N) __oob($t313);
$t314 = ((ord($__astroPHP_M[$t313])) === 131);
if ($t314) { break 1; }
C149::f149($l1, 131);
} while (false);
$t315 = $l1 + 292; if ($t315 < 0 || $t315 + 4 > $__astroPHP_N) __oob($t315);
$t316 = $l1 + 548; $t317 = unpack('V', $__astroPHP_M, $t315)[1]; if ($t316 < 0 || $t316 + 4 > $__astroPHP_N) __oob($t316);
$__astroPHP_M[$t316] = chr($t317 & 255); $__astroPHP_M[$t316 + 1] = chr(($t317 >> 8) & 255); $__astroPHP_M[$t316 + 2] = chr(($t317 >> 16) & 255); $__astroPHP_M[$t316 + 3] = chr(($t317 >> 24) & 255);
C151::f151(($l7 + 96) & 0xFFFFFFFF, $l1);
$t318 = $l7 + 96; if ($t318 < 0 || $t318 + 8 > $__astroPHP_N) __oob($t318);
$l22 = unpack('P', $__astroPHP_M, $t318)[1];
$t319 = $l7 + 104; if ($t319 < 0 || $t319 + 8 > $__astroPHP_N) __oob($t319);
$t320 = $l1 + 296; $t321 = unpack('P', $__astroPHP_M, $t319)[1]; if ($t320 < 0 || $t320 + 8 > $__astroPHP_N) __oob($t320);
__st64($__astroPHP_M, $t320, $t321);
$t322 = $l1 + 288; $t323 = $l22; if ($t322 < 0 || $t322 + 8 > $__astroPHP_N) __oob($t322);
__st64($__astroPHP_M, $t322, $t323);
$t324 = $l1 + 548; if ($t324 < 0 || $t324 + 4 > $__astroPHP_N) __oob($t324);
$l19 = unpack('V', $__astroPHP_M, $t324)[1];
do {
do {
$t325 = $l1 + 544; if ($t325 < 0 || $t325 + 4 > $__astroPHP_N) __oob($t325);
$l20 = unpack('V', $__astroPHP_M, $t325)[1];
$t326 = $l20 + 8; if ($t326 < 0 || $t326 + 4 > $__astroPHP_N) __oob($t326);
$l16 = unpack('V', $__astroPHP_M, $t326)[1];
$t327 = $l16 + 16; if ($t327 < 0 || $t327 + 4 > $__astroPHP_N) __oob($t327);
$l21 = unpack('V', $__astroPHP_M, $t327)[1];
$t328 = ($l21 >= 32);
if ($t328) { break 1; }
$l9 = 0;
break 2;
} while (false);
$l9 = 0;
$l21 = (($l21 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t329 = $l16; if ($t329 < 0 || $t329 + 4 > $__astroPHP_N) __oob($t329);
$t330 = ($l21 < (unpack('V', $__astroPHP_M, $t329)[1]));
if ($t330) { break 1; }
$t331 = $l16 + 16; $t332 = $l21; if ($t331 < 0 || $t331 + 4 > $__astroPHP_N) __oob($t331);
$__astroPHP_M[$t331] = chr($t332 & 255); $__astroPHP_M[$t331 + 1] = chr(($t332 >> 8) & 255); $__astroPHP_M[$t331 + 2] = chr(($t332 >> 16) & 255); $__astroPHP_M[$t331 + 3] = chr(($t332 >> 24) & 255);
$l9 = $l21;
} while (false);
$l16 = $l9;
$l9 = $l16;
do {
$t333 = $l16;
if ($t333) { break 1; }
$t334 = C1786::f1786($l20, 4, 32);
$l9 = $t334;
} while (false);
$l9 = $l9;
$t335 = ($l9 === 0);
if ($t335) { break 1; }
$t336 = $l9 + 28; $t337 = $l8; if ($t336 < 0 || $t336 + 1 > $__astroPHP_N) __oob($t336);
$__astroPHP_M[$t336] = chr($t337 & 255);
$t338 = $l9 + 24; $t339 = 4294967295; if ($t338 < 0 || $t338 + 4 > $__astroPHP_N) __oob($t338);
$__astroPHP_M[$t338] = chr($t339 & 255); $__astroPHP_M[$t338 + 1] = chr(($t339 >> 8) & 255); $__astroPHP_M[$t338 + 2] = chr(($t339 >> 16) & 255); $__astroPHP_M[$t338 + 3] = chr(($t339 >> 24) & 255);
$t340 = $l9 + 20; $t341 = $l18; if ($t340 < 0 || $t340 + 4 > $__astroPHP_N) __oob($t340);
$__astroPHP_M[$t340] = chr($t341 & 255); $__astroPHP_M[$t340 + 1] = chr(($t341 >> 8) & 255); $__astroPHP_M[$t340 + 2] = chr(($t341 >> 16) & 255); $__astroPHP_M[$t340 + 3] = chr(($t341 >> 24) & 255);
$t342 = $l9 + 16; $t343 = $l17; if ($t342 < 0 || $t342 + 1 > $__astroPHP_N) __oob($t342);
$__astroPHP_M[$t342] = chr($t343 & 255);
$t344 = $l9 + 12; $t345 = $l4; if ($t344 < 0 || $t344 + 4 > $__astroPHP_N) __oob($t344);
$__astroPHP_M[$t344] = chr($t345 & 255); $__astroPHP_M[$t344 + 1] = chr(($t345 >> 8) & 255); $__astroPHP_M[$t344 + 2] = chr(($t345 >> 16) & 255); $__astroPHP_M[$t344 + 3] = chr(($t345 >> 24) & 255);
$t346 = $l9 + 8; $t347 = $l3; if ($t346 < 0 || $t346 + 1 > $__astroPHP_N) __oob($t346);
$__astroPHP_M[$t346] = chr($t347 & 255);
$t348 = $l9 + 4; $t349 = $l19; if ($t348 < 0 || $t348 + 4 > $__astroPHP_N) __oob($t348);
$__astroPHP_M[$t348] = chr($t349 & 255); $__astroPHP_M[$t348 + 1] = chr(($t349 >> 8) & 255); $__astroPHP_M[$t348 + 2] = chr(($t349 >> 16) & 255); $__astroPHP_M[$t348 + 3] = chr(($t349 >> 24) & 255);
$t350 = $l9; $t351 = $l2; if ($t350 < 0 || $t350 + 4 > $__astroPHP_N) __oob($t350);
$__astroPHP_M[$t350] = chr($t351 & 255); $__astroPHP_M[$t350 + 1] = chr(($t351 >> 8) & 255); $__astroPHP_M[$t350 + 2] = chr(($t351 >> 16) & 255); $__astroPHP_M[$t350 + 3] = chr(($t351 >> 24) & 255);
$l4 = $l9;
$l3 = 48;
break 2;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = $l3;
$l3 = $l9;
$l8 = $l4;
$l4 = $l8;
$l8 = $l8;
$l9 = $l9;
$t352 = $l10; if ($t352 < 0 || $t352 + 4 > $__astroPHP_N) __oob($t352);
$t353 = ((unpack('V', $__astroPHP_M, $t352)[1]) === 0);
if ($t353) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = $l4;
$l9 = $l3;
} while (false);
$t354 = $l0 + 4; $t355 = $l8; if ($t354 < 0 || $t354 + 4 > $__astroPHP_N) __oob($t354);
$__astroPHP_M[$t354] = chr($t355 & 255); $__astroPHP_M[$t354 + 1] = chr(($t355 >> 8) & 255); $__astroPHP_M[$t354 + 2] = chr(($t355 >> 16) & 255); $__astroPHP_M[$t354 + 3] = chr(($t355 >> 24) & 255);
$t356 = $l0; $t357 = $l9; if ($t356 < 0 || $t356 + 1 > $__astroPHP_N) __oob($t356);
$__astroPHP_M[$t356] = chr($t357 & 255);
$__astroPHP_G0 = ($l7 + 176) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
