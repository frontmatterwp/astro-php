<?php
namespace AstroPHP\Internal\Generated;
final class C507 {
public static function f507($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l15 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
C468::f468(($l2 + 48) & 0xFFFFFFFF, $l1, $l15, unpack('P', $__astroPHP_M, $t1)[1]);
$t2 = $l2 + 52; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l2 + 48; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
do {
$t4 = $l1 + 298; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) !== 1);
if ($t5) { break 1; }
$t6 = $l1 + 288; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l16 = unpack('P', $__astroPHP_M, $t6)[1];
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$l5 = ($l15 & 0xFFFFFFFF);
$t7 = $l1 + 292; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 548; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t10 = $l2 + 64; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l16 = unpack('P', $__astroPHP_M, $t10)[1];
$t11 = $l2 + 72; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l1 + 296; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l1 + 288; $t15 = $l16; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = C249::f249($l4, $l3);
$l6 = $t16;
do {
do {
do {
do {
do {
do {
$t17 = $l1 + 296; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = (((((unpack('P', $__astroPHP_M, $t17)[1]) & 0xFFFFFFFF)) & 255) !== 101);
if ($t18) { break 1; }
$t19 = $l1 + 288; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 548; $t21 = __shru64((unpack('P', $__astroPHP_M, $t19)[1]), 32); if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t22 = $l2 + 64; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$l16 = unpack('P', $__astroPHP_M, $t22)[1];
$t23 = $l2 + 72; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$l17 = unpack('P', $__astroPHP_M, $t23)[1];
$t24 = $l1 + 296; $t25 = $l17; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l1 + 288; $t27 = $l16; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = (((($l17 & 0xFFFFFFFF)) & 255) === 45);
if ($t28) { break 2; }
C484::f484($l1);
$t29 = $l1 + 548; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = C508::f508($l5, unpack('V', $__astroPHP_M, $t29)[1]);
C144::f144($l1, $t30);
$t31 = $l1 + 544; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
C1621::f1621(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t31)[1]);
$t32 = $l2 + 20; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l1 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l2 + 16; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$l3 = ord($__astroPHP_M[$t33]);
break 5;
} while (false);
$t34 = $l1 + 296; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l7 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l1 + 288; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l4 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l2 + 63; $t37 = 0; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255);
C509::f509(($l2 + 40) & 0xFFFFFFFF, $l1);
$t38 = $l2 + 40; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$t39 = $l2 + 44; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
C510::f510(($l2 + 32) & 0xFFFFFFFF, $l1, $l4, ord($__astroPHP_M[$t38]), unpack('V', $__astroPHP_M, $t39)[1], ($l2 + 63) & 0xFFFFFFFF, 0);
$t40 = $l2 + 36; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l3 = unpack('V', $__astroPHP_M, $t40)[1];
do {
do {
$t41 = $l2 + 32; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$l8 = ord($__astroPHP_M[$t41]);
$t42 = ($l8 === 38);
if ($t42) { break 1; }
$l6 = 0;
$l9 = $l3;
$l3 = $l8;
break 2;
} while (false);
$t43 = $l3 + 16; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l6 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = $l3 + 12; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l9 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l3 + 8; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$l3 = ord($__astroPHP_M[$t45]);
} while (false);
$l3 = $l3;
$l9 = $l9;
$l8 = $l6;
$t46 = $l1 + 288; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$l15 = unpack('P', $__astroPHP_M, $t46)[1];
do {
$t47 = $l1 + 296; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$l6 = (((unpack('P', $__astroPHP_M, $t47)[1]) & 0xFFFFFFFF)) & 255;
$t48 = ($l6 === 129);
if ($t48) { break 1; }
$t49 = ($l6 !== 110);
if ($t49) { break 3; }
$l6 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
$t50 = $l1 + 548; $t51 = $l6; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t52 = $l2 + 64; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$l16 = unpack('P', $__astroPHP_M, $t52)[1];
$t53 = $l2 + 72; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 296; $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l1 + 288; $t57 = $l16; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$t58 = $l1 + 553; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$l10 = ord($__astroPHP_M[$t58]);
$t59 = $l1 + 553; $t60 = $l10 | 1; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255);
C169::f169(($l2 + 64) & 0xFFFFFFFF, $l1, 133, 100, ($l15 & 0xFFFFFFFF), $l6);
$t61 = $l1 + 553; $t62 = $l10; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255);
$t63 = $l2 + 64; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l6 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = $l2 + 68; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l10 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l2 + 72; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l11 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = $l2 + 76; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l12 = unpack('V', $__astroPHP_M, $t66)[1];
do {
$t67 = $l1 + 296; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$t68 = ((ord($__astroPHP_M[$t67])) === 133);
if ($t68) { break 1; }
C149::f149($l1, 133);
} while (false);
$t69 = $l1 + 292; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = $l1 + 548; $t71 = unpack('V', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t72 = $l2 + 64; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
$l15 = unpack('P', $__astroPHP_M, $t72)[1];
$t73 = $l2 + 72; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$t74 = $l1 + 296; $t75 = unpack('P', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = $l1 + 288; $t77 = $l15; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
$l6 = $l6;
$l10 = $l10;
$l11 = $l11;
$l12 = $l12;
break 4;
} while (false);
$t78 = C511::f511(($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
C144::f144($l1, $t78);
$t79 = $l1 + 544; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
C1621::f1621(($l2 + 24) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t79)[1]);
$t80 = $l2 + 28; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l1 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l2 + 24; if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$l3 = ord($__astroPHP_M[$t81]);
break 4;
} while (false);
C468::f468(($l2 + 8) & 0xFFFFFFFF, $l1, $l16, $l17);
$t82 = $l2 + 12; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l9 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l2 + 8; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l7 = unpack('V', $__astroPHP_M, $t83)[1];
do {
$t84 = $l1 + 298; if ($t84 < 0 || $t84 + 1 > $__astroPHP_N) __oob($t84);
$t85 = ((ord($__astroPHP_M[$t84])) !== 1);
if ($t85) { break 1; }
$t86 = $l1 + 288; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
$l17 = unpack('P', $__astroPHP_M, $t86)[1];
C150::f150($l1, ($l17 & 0xFFFFFFFF), ((__shru64($l17, 32)) & 0xFFFFFFFF));
} while (false);
$t87 = $l1 + 292; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = $l1 + 548; $t89 = unpack('V', $__astroPHP_M, $t87)[1]; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t90 = $l2 + 64; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
$l17 = unpack('P', $__astroPHP_M, $t90)[1];
$t91 = $l2 + 72; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
$t92 = $l1 + 296; $t93 = unpack('P', $__astroPHP_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
__st64($__astroPHP_M, $t92, $t93);
$t94 = $l1 + 288; $t95 = $l17; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
__st64($__astroPHP_M, $t94, $t95);
$t96 = C249::f249($l7, $l9);
$l10 = $t96;
$t97 = $l1 + 548; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l11 = unpack('V', $__astroPHP_M, $t97)[1];
do {
do {
$t98 = $l1 + 544; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l13 = unpack('V', $__astroPHP_M, $t98)[1];
$t99 = $l13 + 8; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l8 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = $l8 + 16; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l12 = unpack('V', $__astroPHP_M, $t100)[1];
$t101 = ($l12 >= 60);
if ($t101) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l12 = (($l12 + 4294967236) & 0xFFFFFFFF) & 4294967292;
$t102 = $l8; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = ($l12 < (unpack('V', $__astroPHP_M, $t102)[1]));
if ($t103) { break 1; }
$t104 = $l8 + 16; $t105 = $l12; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$l1 = $l12;
} while (false);
$l8 = $l1;
$l1 = $l8;
do {
$t106 = $l8;
if ($t106) { break 1; }
$t107 = C1786::f1786($l13, 4, 60);
$l1 = $t107;
} while (false);
$l1 = $l1;
$t108 = ($l1 === 0);
if ($t108) { break 4; }
$t109 = $l1 + 52; $t110 = -1; if ($t109 < 0 || $t109 + 8 > $__astroPHP_N) __oob($t109);
__st64($__astroPHP_M, $t109, $t110);
$t111 = $l1 + 48; $t112 = $l10; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l1 + 44; $t114 = $l9; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l1 + 40; $t116 = $l7; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l1 + 36; $t118 = ((__shru64($l16, 32)) & 0xFFFFFFFF); if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l1 + 32; $t120 = ($l16 & 0xFFFFFFFF); if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l1 + 28; $t122 = 4294967295; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l1 + 24; $t124 = $l6; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l1 + 20; $t126 = $l3; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l1 + 16; $t128 = $l4; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255); $__astroPHP_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroPHP_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroPHP_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l1 + 12; $t130 = ((__shru64($l15, 32)) & 0xFFFFFFFF); if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l1 + 8; $t132 = $l5; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l1 + 4; $t134 = $l11; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l1; $t136 = $l5; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$l1 = $l1;
$l3 = 8;
break 3;
} while (false);
$l6 = 4;
$l10 = 0;
$l11 = 0;
$t137 = $l1 + 544; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$l12 = unpack('V', $__astroPHP_M, $t137)[1];
} while (false);
$l12 = $l12;
$l11 = $l11;
$l10 = $l10;
$l13 = $l6;
do {
$t138 = (($l7 & 255) !== 24);
if ($t138) { break 1; }
$t139 = (($l3 & 255) !== 20);
if ($t139) { break 1; }
$t140 = $l1 + 548; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$t141 = C512::f512($l4, unpack('V', $__astroPHP_M, $t140)[1]);
$l6 = $t141;
do {
$t142 = $l1 + 328; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$l4 = unpack('V', $__astroPHP_M, $t142)[1];
$t143 = $l1 + 320; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$t144 = ($l4 !== (unpack('V', $__astroPHP_M, $t143)[1]));
if ($t144) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t145 = $l1 + 324; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$t146 = (((unpack('V', $__astroPHP_M, $t145)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t147 = $l6; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$__astroPHP_M[$t146] = chr($t147 & 255); $__astroPHP_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroPHP_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroPHP_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l1 + 328; $t149 = ($l4 + 1) & 0xFFFFFFFF; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$__astroPHP_M[$t148] = chr($t149 & 255); $__astroPHP_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroPHP_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroPHP_M[$t148 + 3] = chr(($t149 >> 24) & 255);
} while (false);
$t150 = $l1 + 548; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$l4 = unpack('V', $__astroPHP_M, $t150)[1];
do {
$t151 = $l2 + 63; if ($t151 < 0 || $t151 + 1 > $__astroPHP_N) __oob($t151);
$t152 = ((ord($__astroPHP_M[$t151])) === 0);
if ($t152) { break 1; }
$t153 = C513::f513($l5, $l4);
$l7 = $t153;
do {
$t154 = $l1 + 328; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$l6 = unpack('V', $__astroPHP_M, $t154)[1];
$t155 = $l1 + 320; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$t156 = ($l6 !== (unpack('V', $__astroPHP_M, $t155)[1]));
if ($t156) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t157 = $l1 + 324; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$t158 = (((unpack('V', $__astroPHP_M, $t157)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t159 = $l7; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$__astroPHP_M[$t158] = chr($t159 & 255); $__astroPHP_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroPHP_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroPHP_M[$t158 + 3] = chr(($t159 >> 24) & 255);
$t160 = $l1 + 328; $t161 = ($l6 + 1) & 0xFFFFFFFF; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$__astroPHP_M[$t160] = chr($t161 & 255); $__astroPHP_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroPHP_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroPHP_M[$t160 + 3] = chr(($t161 >> 24) & 255);
} while (false);
do {
do {
$t162 = $l1 + 544; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$l14 = unpack('V', $__astroPHP_M, $t162)[1];
$t163 = $l14 + 8; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$l6 = unpack('V', $__astroPHP_M, $t163)[1];
$t164 = $l6 + 16; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$l7 = unpack('V', $__astroPHP_M, $t164)[1];
$t165 = ($l7 >= 44);
if ($t165) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l7 = (($l7 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t166 = $l6; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$t167 = ($l7 < (unpack('V', $__astroPHP_M, $t166)[1]));
if ($t167) { break 1; }
$t168 = $l6 + 16; $t169 = $l7; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$__astroPHP_M[$t168] = chr($t169 & 255); $__astroPHP_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroPHP_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroPHP_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$l1 = $l7;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t170 = $l6;
if ($t170) { break 1; }
$t171 = C1786::f1786($l14, 4, 44);
$l1 = $t171;
} while (false);
$l1 = $l1;
$t172 = ($l1 === 0);
if ($t172) { break 2; }
$t173 = $l1 + 40; $t174 = 0; if ($t173 < 0 || $t173 + 1 > $__astroPHP_N) __oob($t173);
$__astroPHP_M[$t173] = chr($t174 & 255);
$t175 = $l1 + 36; $t176 = 4294967295; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$__astroPHP_M[$t175] = chr($t176 & 255); $__astroPHP_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroPHP_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroPHP_M[$t175 + 3] = chr(($t176 >> 24) & 255);
$t177 = $l1 + 32; $t178 = $l12; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$__astroPHP_M[$t177] = chr($t178 & 255); $__astroPHP_M[$t177 + 1] = chr(($t178 >> 8) & 255); $__astroPHP_M[$t177 + 2] = chr(($t178 >> 16) & 255); $__astroPHP_M[$t177 + 3] = chr(($t178 >> 24) & 255);
$t179 = $l1 + 28; $t180 = $l11; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$__astroPHP_M[$t179] = chr($t180 & 255); $__astroPHP_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroPHP_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroPHP_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l1 + 24; $t182 = $l10; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$__astroPHP_M[$t181] = chr($t182 & 255); $__astroPHP_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroPHP_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroPHP_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l1 + 20; $t184 = $l13; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$__astroPHP_M[$t183] = chr($t184 & 255); $__astroPHP_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroPHP_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroPHP_M[$t183 + 3] = chr(($t184 >> 24) & 255);
$t185 = $l1 + 16; $t186 = $l8; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$__astroPHP_M[$t185] = chr($t186 & 255); $__astroPHP_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroPHP_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroPHP_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = $l1 + 12; $t188 = $l9; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$__astroPHP_M[$t187] = chr($t188 & 255); $__astroPHP_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroPHP_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroPHP_M[$t187 + 3] = chr(($t188 >> 24) & 255);
$t189 = $l1 + 8; $t190 = $l3; if ($t189 < 0 || $t189 + 1 > $__astroPHP_N) __oob($t189);
$__astroPHP_M[$t189] = chr($t190 & 255);
$t191 = $l1 + 4; $t192 = $l4; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
$__astroPHP_M[$t191] = chr($t192 & 255); $__astroPHP_M[$t191 + 1] = chr(($t192 >> 8) & 255); $__astroPHP_M[$t191 + 2] = chr(($t192 >> 16) & 255); $__astroPHP_M[$t191 + 3] = chr(($t192 >> 24) & 255);
$t193 = $l1; $t194 = $l5; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$__astroPHP_M[$t193] = chr($t194 & 255); $__astroPHP_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroPHP_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroPHP_M[$t193 + 3] = chr(($t194 >> 24) & 255);
$l1 = $l1;
$l3 = 22;
} while (false);
$t195 = $l0; $t196 = $l3; if ($t195 < 0 || $t195 + 1 > $__astroPHP_N) __oob($t195);
$__astroPHP_M[$t195] = chr($t196 & 255);
$t197 = $l0 + 4; $t198 = $l1; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
$__astroPHP_M[$t197] = chr($t198 & 255); $__astroPHP_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroPHP_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroPHP_M[$t197 + 3] = chr(($t198 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
