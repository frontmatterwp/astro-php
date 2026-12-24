<?php
namespace AstroPHP\Internal\Generated;
final class C191 {
public static function f191($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l6 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$t0 = $l6 + 72; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 64; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l6 + 76; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l7 = (((unpack('P', $__astroPHP_M, $t7)[1]) & 0xFFFFFFFF)) & 255;
$t8 = (($l2 & 255) === $l7);
if ($t8) { break 1; }
$t9 = ($l7 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) === 0);
if ($t11) { break 2; }
} while (false);
$t12 = $l6 + 72; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l6 + 64; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$l7 = 16;
$l1 = 0;
break 2;
} while (false);
$t18 = $l1 + 288; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l16 = unpack('P', $__astroPHP_M, $t18)[1];
C192::f192(($l6 + 56) & 0xFFFFFFFF, $l1);
$t19 = $l6 + 60; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l8 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l6 + 56; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$l9 = ord($__astroPHP_M[$t20]);
$l7 = 0;
$l10 = 255;
do {
$t21 = $l1 + 296; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = (((((unpack('P', $__astroPHP_M, $t21)[1]) & 0xFFFFFFFF)) & 255) !== 103);
if ($t22) { break 1; }
$t23 = $l1 + 288; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 548; $t25 = __shru64((unpack('P', $__astroPHP_M, $t23)[1]), 32); if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C151::f151(($l6 + 80) & 0xFFFFFFFF, $l1);
$t26 = $l6 + 80; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l17 = unpack('P', $__astroPHP_M, $t26)[1];
$t27 = $l6 + 88; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l1 + 296; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l1 + 288; $t31 = $l17; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
C177::f177(($l6 + 48) & 0xFFFFFFFF, $l1, 1);
$t32 = $l6 + 52; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l7 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l6 + 48; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$l10 = ord($__astroPHP_M[$t33]);
} while (false);
$l10 = $l10;
$l11 = $l7;
$t34 = $l1 + 548; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l12 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = C193::f193(($l6 + 64) & 0xFFFFFFFF, 0, 1);
$l7 = $t35 & 255;
$t36 = ($l7 !== 2);
if ($t36) { break 2; }
$t37 = $l6 + 64; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l6 + 68; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l13 = unpack('V', $__astroPHP_M, $t38)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t37)[1]) + (__mul32($l13, 28))) & 0xFFFFFFFF;
$t39 = $l7 + 24; $t40 = 4294967295; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l7 + 20; $t42 = $l11; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l7 + 16; $t44 = $l10; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255);
$t45 = $l7 + 12; $t46 = $l8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l7 + 8; $t48 = $l9; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255);
$t49 = $l7 + 4; $t50 = $l12; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l7; $t52 = ($l16 & 0xFFFFFFFF); if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l6 + 68; $t54 = ($l13 + 1) & 0xFFFFFFFF; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
do {
do {
$t55 = $l1 + 296; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$l10 = ((unpack('P', $__astroPHP_M, $t55)[1]) & 0xFFFFFFFF);
$l7 = $l10 & 255;
$t56 = (($l2 & 255) === $l7);
if ($t56) { break 1; }
$t57 = ($l7 < 2);
if ($t57) { break 1; }
$t58 = $l1 + 312; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = unpack('V', $__astroPHP_M, $t58)[1];
if ($t59) { break 1; }
$l14 = (int)((((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86));
$l7 = $l10;
$t60 = $l1 + 288; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$l16 = unpack('P', $__astroPHP_M, $t60)[1];
$l10 = ($l16 & 0xFFFFFFFF);
$l8 = ((__shru64($l16, 32)) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
$l10 = $l10;
do {
$l7 = $l7;
$t61 = (($l3 & 255) === ($l7 & 255));
if ($t61) { break 1; }
C154::f154(($l6 + 40) & 0xFFFFFFFF, $l2);
C154::f154(($l6 + 32) & 0xFFFFFFFF, $l3);
C154::f154(($l6 + 24) & 0xFFFFFFFF, $l7);
$t62 = $l6 + 40; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = $l6 + 44; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = $l6 + 32; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = $l6 + 36; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = $l6 + 24; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = $l6 + 28; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = C163::f163(unpack('V', $__astroPHP_M, $t62)[1], unpack('V', $__astroPHP_M, $t63)[1], unpack('V', $__astroPHP_M, $t64)[1], unpack('V', $__astroPHP_M, $t65)[1], unpack('V', $__astroPHP_M, $t66)[1], unpack('V', $__astroPHP_M, $t67)[1], $l10, $l8, $l4, $l5);
C144::f144($l1, $t68);
$t69 = $l6 + 72; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$t70 = $l0 + 8; $t71 = unpack('P', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$t72 = $l6 + 64; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
$t73 = $l0; $t74 = unpack('P', $__astroPHP_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
__st64($__astroPHP_M, $t73, $t74);
$l7 = 16;
$l1 = 0;
break 5;
} while (false);
do {
$t75 = $l14;
if ($t75) { break 1; }
$t76 = $l1 + 298; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$t77 = (((ord($__astroPHP_M[$t76])) & 1) === 0);
if ($t77) { break 1; }
C150::f150($l1, $l10, $l8);
} while (false);
$t78 = $l1 + 292; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = $l1 + 548; $t80 = unpack('V', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
C151::f151(($l6 + 80) & 0xFFFFFFFF, $l1);
$t81 = $l6 + 80; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$l16 = unpack('P', $__astroPHP_M, $t81)[1];
$t82 = $l6 + 88; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
$l17 = unpack('P', $__astroPHP_M, $t82)[1];
$t83 = $l1 + 296; $t84 = $l17; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
$t85 = $l1 + 288; $t86 = $l16; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$l10 = $l2 & 255;
$t87 = ($l10 === ((($l17 & 0xFFFFFFFF)) & 255));
if ($t87) { break 3; }
C192::f192(($l6 + 16) & 0xFFFFFFFF, $l1);
$t88 = $l6 + 20; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l9 = unpack('V', $__astroPHP_M, $t88)[1];
$t89 = $l6 + 16; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$l11 = ord($__astroPHP_M[$t89]);
do {
do {
$t90 = $l1 + 296; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
$t91 = (((((unpack('P', $__astroPHP_M, $t90)[1]) & 0xFFFFFFFF)) & 255) === 103);
if ($t91) { break 1; }
$l7 = 0;
$l8 = 255;
break 2;
} while (false);
$t92 = $l1 + 288; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
$t93 = $l1 + 548; $t94 = __shru64((unpack('P', $__astroPHP_M, $t92)[1]), 32); if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
C151::f151(($l6 + 80) & 0xFFFFFFFF, $l1);
$t95 = $l6 + 80; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
$l17 = unpack('P', $__astroPHP_M, $t95)[1];
$t96 = $l6 + 88; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
$t97 = $l1 + 296; $t98 = unpack('P', $__astroPHP_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
__st64($__astroPHP_M, $t97, $t98);
$t99 = $l1 + 288; $t100 = $l17; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
__st64($__astroPHP_M, $t99, $t100);
C177::f177(($l6 + 8) & 0xFFFFFFFF, $l1, 1);
$t101 = $l6 + 12; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l7 = unpack('V', $__astroPHP_M, $t101)[1];
$t102 = $l6 + 8; if ($t102 < 0 || $t102 + 1 > $__astroPHP_N) __oob($t102);
$l8 = ord($__astroPHP_M[$t102]);
} while (false);
$l8 = $l8;
$l12 = $l7;
$t103 = $l1 + 548; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$l13 = unpack('V', $__astroPHP_M, $t103)[1];
do {
$t104 = $l6 + 68; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$t105 = $l6 + 72; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l7 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = ((unpack('V', $__astroPHP_M, $t104)[1]) !== $l7);
if ($t106) { break 1; }
$t107 = C193::f193(($l6 + 64) & 0xFFFFFFFF, $l7, 1);
$l7 = $t107 & 255;
$t108 = ($l7 !== 2);
if ($t108) { break 7; }
} while (false);
$t109 = $l6 + 64; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$t110 = $l6 + 68; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$l15 = unpack('V', $__astroPHP_M, $t110)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t109)[1]) + (__mul32($l15, 28))) & 0xFFFFFFFF;
$t111 = $l7 + 24; $t112 = 4294967295; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l7 + 20; $t114 = $l12; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l7 + 16; $t116 = $l8; if ($t115 < 0 || $t115 + 1 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255);
$t117 = $l7 + 12; $t118 = $l9; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l7 + 8; $t120 = $l11; if ($t119 < 0 || $t119 + 1 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255);
$t121 = $l7 + 4; $t122 = $l13; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l7; $t124 = ($l16 & 0xFFFFFFFF); if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l6 + 68; $t126 = ($l15 + 1) & 0xFFFFFFFF; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l1 + 296; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l8 = unpack('V', $__astroPHP_M, $t127)[1];
$l7 = $l8 & 255;
$t128 = ($l10 === $l7);
if ($t128) { break 2; }
$t129 = ($l7 < 2);
if ($t129) { break 2; }
$l7 = $l8;
$t130 = $l1 + 288; if ($t130 < 0 || $t130 + 8 > $__astroPHP_N) __oob($t130);
$l16 = unpack('P', $__astroPHP_M, $t130)[1];
$l10 = ($l16 & 0xFFFFFFFF);
$l8 = ((__shru64($l16, 32)) & 0xFFFFFFFF);
$t131 = $l1 + 312; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$t132 = ((unpack('V', $__astroPHP_M, $t131)[1]) === 0);
if ($t132) { continue 1; }
break;
}
} while (false);
$t133 = $l6 + 72; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
$t134 = $l0 + 8; $t135 = unpack('P', $__astroPHP_M, $t133)[1]; if ($t134 < 0 || $t134 + 8 > $__astroPHP_N) __oob($t134);
__st64($__astroPHP_M, $t134, $t135);
$t136 = $l6 + 64; if ($t136 < 0 || $t136 + 8 > $__astroPHP_N) __oob($t136);
$t137 = $l0; $t138 = unpack('P', $__astroPHP_M, $t136)[1]; if ($t137 < 0 || $t137 + 8 > $__astroPHP_N) __oob($t137);
__st64($__astroPHP_M, $t137, $t138);
$l7 = 16;
$l1 = 0;
break 2;
} while (false);
$t139 = $l6 + 64; if ($t139 < 0 || $t139 + 8 > $__astroPHP_N) __oob($t139);
$t140 = $l0; $t141 = unpack('P', $__astroPHP_M, $t139)[1]; if ($t140 < 0 || $t140 + 8 > $__astroPHP_N) __oob($t140);
__st64($__astroPHP_M, $t140, $t141);
$t142 = $l6 + 72; if ($t142 < 0 || $t142 + 8 > $__astroPHP_N) __oob($t142);
$t143 = $l0 + 8; $t144 = unpack('P', $__astroPHP_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
__st64($__astroPHP_M, $t143, $t144);
$t145 = $l0 + 16; $t146 = 1; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255); $__astroPHP_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroPHP_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroPHP_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$l7 = 20;
$t147 = $l1 + 548; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$l1 = ((unpack('V', $__astroPHP_M, $t147)[1]) + 4294967295) & 0xFFFFFFFF;
} while (false);
$t148 = (($l0 + $l7) & 0xFFFFFFFF); $t149 = $l1; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$__astroPHP_M[$t148] = chr($t149 & 255); $__astroPHP_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroPHP_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroPHP_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 96) & 0xFFFFFFFF;
return;
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
