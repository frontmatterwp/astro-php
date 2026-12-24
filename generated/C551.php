<?php
namespace AstroPHP\Internal\Generated;
final class C551 {
public static function f551($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 110);
if ($t1) { break 1; }
C149::f149($l1, 110);
} while (false);
$t2 = $l1 + 292; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l1 + 548; $t4 = unpack('V', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t5 = $l4 + 48; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l14 = unpack('P', $__astroPHP_M, $t5)[1];
$t6 = $l4 + 56; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l15 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l1 + 296; $t8 = $l15; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l1 + 288; $t10 = $l14; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
do {
do {
do {
do {
$t11 = (((($l15 & 0xFFFFFFFF)) & 255) !== 133);
if ($t11) { break 1; }
$t12 = $l1 + 548; $t13 = __shru64($l14, 32); if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t14 = $l4 + 48; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l14 = unpack('P', $__astroPHP_M, $t14)[1];
$t15 = $l4 + 56; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l1 + 296; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l1 + 288; $t19 = $l14; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l1 + 548; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = C672::f672($l2, unpack('V', $__astroPHP_M, $t20)[1]);
C144::f144($l1, $t21);
$t22 = $l1 + 544; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
C1621::f1621(($l4 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t22)[1]);
$t23 = $l4 + 8; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$l1 = ord($__astroPHP_M[$t23]);
$t24 = $l4 + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l5 = unpack('V', $__astroPHP_M, $t24)[1];
break 2;
} while (false);
$t25 = $l1 + 553; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l6 = ord($__astroPHP_M[$t25]);
$t26 = $l1 + 553; $t27 = $l6 | 1; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
C177::f177(($l4 + 40) & 0xFFFFFFFF, $l1, 1);
$t28 = $l4 + 44; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l7 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l4 + 40; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$l8 = ord($__astroPHP_M[$t29]);
do {
do {
$t30 = $l1 + 296; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = (((((unpack('P', $__astroPHP_M, $t30)[1]) & 0xFFFFFFFF)) & 255) === 100);
if ($t31) { break 1; }
$l5 = 0;
$l9 = 255;
break 2;
} while (false);
$t32 = $l1 + 288; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = $l1 + 548; $t34 = __shru64((unpack('P', $__astroPHP_M, $t32)[1]), 32); if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t35 = $l4 + 48; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$l14 = unpack('P', $__astroPHP_M, $t35)[1];
$t36 = $l4 + 56; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$l15 = unpack('P', $__astroPHP_M, $t36)[1];
$t37 = $l1 + 296; $t38 = $l15; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l1 + 288; $t40 = $l14; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$l5 = 0;
$l9 = 255;
$t41 = (((($l15 & 0xFFFFFFFF)) & 255) === 133);
if ($t41) { break 1; }
C177::f177(($l4 + 32) & 0xFFFFFFFF, $l1, 1);
$t42 = $l4 + 36; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l5 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l4 + 32; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$l9 = ord($__astroPHP_M[$t43]);
} while (false);
$l10 = $l9;
$l11 = $l5;
do {
$t44 = $l1 + 296; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$t45 = (((((unpack('P', $__astroPHP_M, $t44)[1]) & 0xFFFFFFFF)) & 255) !== 100);
if ($t45) { break 1; }
$t46 = $l1 + 288; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$t47 = $l1 + 548; $t48 = __shru64((unpack('P', $__astroPHP_M, $t46)[1]), 32); if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t49 = $l4 + 48; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$l14 = unpack('P', $__astroPHP_M, $t49)[1];
$t50 = $l4 + 56; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$t51 = $l1 + 296; $t52 = unpack('P', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$t53 = $l1 + 288; $t54 = $l14; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
} while (false);
do {
do {
do {
$t55 = $l1 + 296; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$t56 = (((((unpack('P', $__astroPHP_M, $t55)[1]) & 0xFFFFFFFF)) & 255) !== 133);
if ($t56) { break 1; }
$t57 = $l1 + 288; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$t58 = $l1 + 548; $t59 = __shru64((unpack('P', $__astroPHP_M, $t57)[1]), 32); if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t60 = $l4 + 48; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$l14 = unpack('P', $__astroPHP_M, $t60)[1];
$t61 = $l4 + 56; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
$t62 = $l1 + 296; $t63 = unpack('P', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
$t64 = $l1 + 288; $t65 = $l14; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l1 + 553; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$t67 = $l1 + 553; $t68 = ((ord($__astroPHP_M[$t66])) & 254) | ($l6 & 1); if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255);
$t69 = $l1 + 548; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l9 = unpack('V', $__astroPHP_M, $t69)[1];
$t70 = $l1 + 544; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l12 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = $l12 + 8; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l6 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = $l6 + 16; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l13 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = ($l13 >= 32);
if ($t73) { break 2; }
$l5 = 0;
break 3;
} while (false);
$t74 = $l1 + 548; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = C673::f673($l2, unpack('V', $__astroPHP_M, $t74)[1]);
C144::f144($l1, $t75);
$t76 = $l1 + 544; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
C1621::f1621(($l4 + 24) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t76)[1]);
$t77 = $l4 + 24; if ($t77 < 0 || $t77 + 1 > $__astroPHP_N) __oob($t77);
$l1 = ord($__astroPHP_M[$t77]);
$t78 = $l4 + 28; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l5 = unpack('V', $__astroPHP_M, $t78)[1];
break 3;
} while (false);
$l5 = 0;
$l13 = (($l13 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t79 = $l6; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$t80 = ($l13 < (unpack('V', $__astroPHP_M, $t79)[1]));
if ($t80) { break 1; }
$t81 = $l6 + 16; $t82 = $l13; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$l5 = $l13;
} while (false);
$l6 = $l5;
$l5 = $l6;
do {
$t83 = $l6;
if ($t83) { break 1; }
$t84 = C1786::f1786($l12, 4, 32);
$l5 = $t84;
} while (false);
$l5 = $l5;
$t85 = ($l5 === 0);
if ($t85) { break 2; }
$t86 = $l5 + 28; $t87 = $l3; if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255);
$t88 = $l5 + 24; $t89 = 4294967295; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l5 + 20; $t91 = $l11; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l5 + 16; $t93 = $l10; if ($t92 < 0 || $t92 + 1 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255);
$t94 = $l5 + 12; $t95 = $l7; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l5 + 8; $t97 = $l8; if ($t96 < 0 || $t96 + 1 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255);
$t98 = $l5 + 4; $t99 = $l9; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l5; $t101 = $l2; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
C1504::f1504(($l4 + 16) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
$t102 = $l4 + 20; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$l3 = unpack('V', $__astroPHP_M, $t102)[1];
$t103 = $l4 + 16; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$l6 = unpack('V', $__astroPHP_M, $t103)[1];
do {
$t104 = $l1 + 508; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$t105 = $l1 + 512; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l7 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = ((unpack('V', $__astroPHP_M, $t104)[1]) !== $l7);
if ($t106) { break 1; }
$t107 = C175::f175(($l1 + 504) & 0xFFFFFFFF, $l7, 1);
$l7 = $t107 & 255;
$t108 = ($l7 !== 2);
if ($t108) { break 4; }
} while (false);
$t109 = $l1 + 508; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l7 = unpack('V', $__astroPHP_M, $t109)[1];
$t110 = $l1 + 508; $t111 = ($l7 + 1) & 0xFFFFFFFF; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l1 + 504; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$l1 = ((unpack('V', $__astroPHP_M, $t112)[1]) + (($l7 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t113 = $l1 + 12; $t114 = $l3; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l1 + 8; $t116 = $l6; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l1 + 4; $t118 = $l9; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l1; $t120 = $l2; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$l1 = 20;
$l5 = $l5;
} while (false);
$t121 = $l0; $t122 = $l1; if ($t121 < 0 || $t121 + 1 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255);
$t123 = $l0 + 4; $t124 = $l5; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 64) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
