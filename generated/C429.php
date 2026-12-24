<?php
namespace AstroPHP\Internal\Generated;
final class C429 {
public static function f429($l0, $l1) {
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
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l16 = unpack('P', $__astroPHP_M, $t0)[1];
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l3 = ((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF);
$t2 = (($l3 & 255) !== 102);
if ($t2) { break 1; }
$t3 = $l1 + 548; $t4 = __shru64($l16, 32); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t5 = $l2 + 32; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l17 = unpack('P', $__astroPHP_M, $t5)[1];
$t6 = $l2 + 40; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l1 + 296; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l1 + 288; $t10 = $l17; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
} while (false);
$l4 = ($l16 & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
do {
$t11 = $l1 + 296; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = (((((ord($__astroPHP_M[$t11])) + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t12) { break 1; }
$t13 = C221::f221($l1);
$t14 = $t13;
if ($t14) { break 2; }
} while (false);
C184::f184(($l2 + 24) & 0xFFFFFFFF, $l1);
$t15 = $l2 + 28; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l5 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l2 + 24; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l6 = ord($__astroPHP_M[$t16]);
$t17 = (($l3 & 255) === 102);
if ($t17) { break 2; }
C769::f769(($l2 + 16) & 0xFFFFFFFF, $l1, $l6, $l5);
$t18 = $l2 + 16; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l5 = ord($__astroPHP_M[$t18]);
$t19 = $l2 + 20; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
break 6;
} while (false);
$t20 = $l1 + 288; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l7 = unpack('V', $__astroPHP_M, $t20)[1];
C515::f515(($l2 + 32) & 0xFFFFFFFF, $l1);
do {
$t21 = $l1 + 296; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l6 = ((unpack('P', $__astroPHP_M, $t21)[1]) & 0xFFFFFFFF);
$t22 = (($l6 & 255) !== 126);
if ($t22) { break 1; }
$t23 = $l1 + 288; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 548; $t25 = __shru64((unpack('P', $__astroPHP_M, $t23)[1]), 32); if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t26 = $l2 + 64; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l16 = unpack('P', $__astroPHP_M, $t26)[1];
$t27 = $l2 + 72; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l1 + 296; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l1 + 288; $t31 = $l16; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
} while (false);
do {
$t32 = $l1 + 296; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$t33 = ((ord($__astroPHP_M[$t32])) === 99);
if ($t33) { break 1; }
C149::f149($l1, 99);
} while (false);
$t34 = $l1 + 292; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l1 + 548; $t36 = unpack('V', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t37 = $l2 + 64; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$l16 = unpack('P', $__astroPHP_M, $t37)[1];
$t38 = $l2 + 72; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$l17 = unpack('P', $__astroPHP_M, $t38)[1];
$t39 = $l1 + 296; $t40 = $l17; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l1 + 288; $t42 = $l16; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
do {
$l8 = ($l17 & 0xFFFFFFFF);
$t43 = (($l8 & 255) !== 102);
if ($t43) { break 1; }
$t44 = $l1 + 548; $t45 = __shru64($l16, 32); if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
C151::f151(($l2 + 64) & 0xFFFFFFFF, $l1);
$t46 = $l2 + 64; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$l17 = unpack('P', $__astroPHP_M, $t46)[1];
$t47 = $l2 + 72; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l1 + 296; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$t50 = $l1 + 288; $t51 = $l17; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
} while (false);
C184::f184(($l2 + 8) & 0xFFFFFFFF, $l1);
$t52 = $l2 + 8; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$l9 = ord($__astroPHP_M[$t52]);
$t53 = $l2 + 12; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
C769::f769($l2, $l1, $l9, unpack('V', $__astroPHP_M, $t53)[1]);
$t54 = $l1 + 548; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l10 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = $l2 + 4; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l11 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l2; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$l12 = ord($__astroPHP_M[$t56]);
do {
do {
$t57 = $l1 + 544; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l13 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l13 + 8; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l14 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = $l14 + 16; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l15 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = ($l15 >= 48);
if ($t60) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l15 = (($l15 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t61 = $l14; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = ($l15 < (unpack('V', $__astroPHP_M, $t61)[1]));
if ($t62) { break 1; }
$t63 = $l14 + 16; $t64 = $l15; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$l5 = $l15;
} while (false);
$l14 = $l5;
$l5 = $l14;
do {
$t65 = $l14;
if ($t65) { break 1; }
$t66 = C1786::f1786($l13, 4, 48);
$l5 = $t66;
} while (false);
$l5 = $l5;
$t67 = ($l5 === 0);
if ($t67) { break 4; }
$l14 = ($l16 & 0xFFFFFFFF);
$t68 = $l5 + 4; $t69 = $l10; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l5; $t71 = $l7; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l5 + 40; $t73 = 4294967295; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l5 + 36; $t75 = $l11; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l5 + 32; $t77 = $l12; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255);
$t78 = $l2 + 32; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$t79 = $l5 + 8; $t80 = unpack('P', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$t81 = $l2 + 40; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$t82 = $l5 + 16; $t83 = unpack('P', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
__st64($__astroPHP_M, $t82, $t83);
$t84 = $l2 + 48; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
$t85 = $l5 + 24; $t86 = unpack('P', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$t87 = $l5 + 44; $t88 = (int)((($l6 & 255) === 126)); if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255);
$t89 = (($l8 & 255) === 102);
if ($t89) { break 2; }
break 3;
} while (false);
$t90 = $l1 + 548; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l14 = unpack('V', $__astroPHP_M, $t90)[1];
do {
do {
$t91 = $l1 + 544; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l8 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = $l8 + 8; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l3 = unpack('V', $__astroPHP_M, $t92)[1];
$t93 = $l3 + 16; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l7 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = ($l7 >= 20);
if ($t94) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l7 = (($l7 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t95 = $l3; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$t96 = ($l7 < (unpack('V', $__astroPHP_M, $t95)[1]));
if ($t96) { break 1; }
$t97 = $l3 + 16; $t98 = $l7; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$l1 = $l7;
} while (false);
$l3 = $l1;
$l1 = $l3;
do {
$t99 = $l3;
if ($t99) { break 1; }
$t100 = C1786::f1786($l8, 4, 20);
$l1 = $t100;
} while (false);
$l1 = $l1;
$t101 = ($l1 === 0);
if ($t101) { break 3; }
$t102 = $l1 + 16; $t103 = 4294967295; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l1 + 12; $t105 = $l5; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l1 + 8; $t107 = $l6; if ($t106 < 0 || $t106 + 1 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255);
$t108 = $l1 + 4; $t109 = $l14; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l1; $t111 = $l4; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$l5 = 65;
$l1 = $l1;
break 4;
} while (false);
$t112 = $l1 + 548; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$t113 = C770::f770($l14, unpack('V', $__astroPHP_M, $t112)[1]);
$l8 = $t113;
do {
$t114 = $l1 + 328; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l7 = unpack('V', $__astroPHP_M, $t114)[1];
$t115 = $l1 + 320; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$t116 = ($l7 !== (unpack('V', $__astroPHP_M, $t115)[1]));
if ($t116) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t117 = $l1 + 324; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$t118 = (((unpack('V', $__astroPHP_M, $t117)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t119 = $l8; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l1 + 328; $t121 = ($l7 + 1) & 0xFFFFFFFF; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
} while (false);
do {
$t122 = (($l9 & 255) !== 35);
if ($t122) { break 1; }
$t123 = $l1 + 548; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$t124 = C771::f771($l14, unpack('V', $__astroPHP_M, $t123)[1]);
$l7 = $t124;
do {
$t125 = $l1 + 328; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l14 = unpack('V', $__astroPHP_M, $t125)[1];
$t126 = $l1 + 320; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$t127 = ($l14 !== (unpack('V', $__astroPHP_M, $t126)[1]));
if ($t127) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t128 = $l1 + 324; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$t129 = (((unpack('V', $__astroPHP_M, $t128)[1]) + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t130 = $l7; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l1 + 328; $t132 = ($l14 + 1) & 0xFFFFFFFF; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
} while (false);
do {
do {
$t133 = (($l3 & 255) === 102);
if ($t133) { break 1; }
$l1 = $l5;
$l5 = 24;
break 2;
} while (false);
$t134 = $l1 + 548; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l3 = unpack('V', $__astroPHP_M, $t134)[1];
do {
$t135 = (($l6 & 255) !== 126);
if ($t135) { break 1; }
$t136 = C772::f772($l4, $l3);
$l14 = $t136;
do {
$t137 = $l1 + 328; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$l6 = unpack('V', $__astroPHP_M, $t137)[1];
$t138 = $l1 + 320; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$t139 = ($l6 !== (unpack('V', $__astroPHP_M, $t138)[1]));
if ($t139) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t140 = $l1 + 324; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$t141 = (((unpack('V', $__astroPHP_M, $t140)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t142 = $l14; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255); $__astroPHP_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroPHP_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroPHP_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l1 + 328; $t144 = ($l6 + 1) & 0xFFFFFFFF; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255); $__astroPHP_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroPHP_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroPHP_M[$t143 + 3] = chr(($t144 >> 24) & 255);
} while (false);
do {
do {
$t145 = $l1 + 544; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$l7 = unpack('V', $__astroPHP_M, $t145)[1];
$t146 = $l7 + 8; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$l6 = unpack('V', $__astroPHP_M, $t146)[1];
$t147 = $l6 + 16; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$l14 = unpack('V', $__astroPHP_M, $t147)[1];
$t148 = ($l14 >= 20);
if ($t148) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l14 = (($l14 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t149 = $l6; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$t150 = ($l14 < (unpack('V', $__astroPHP_M, $t149)[1]));
if ($t150) { break 1; }
$t151 = $l6 + 16; $t152 = $l14; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$l1 = $l14;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t153 = $l6;
if ($t153) { break 1; }
$t154 = C1786::f1786($l7, 4, 20);
$l1 = $t154;
} while (false);
$l1 = $l1;
$t155 = ($l1 === 0);
if ($t155) { break 2; }
$t156 = $l1 + 16; $t157 = 4294967295; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$__astroPHP_M[$t156] = chr($t157 & 255); $__astroPHP_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroPHP_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroPHP_M[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = $l1 + 12; $t159 = $l5; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$__astroPHP_M[$t158] = chr($t159 & 255); $__astroPHP_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroPHP_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroPHP_M[$t158 + 3] = chr(($t159 >> 24) & 255);
$t160 = $l1 + 8; $t161 = 24; if ($t160 < 0 || $t160 + 1 > $__astroPHP_N) __oob($t160);
$__astroPHP_M[$t160] = chr($t161 & 255);
$t162 = $l1 + 4; $t163 = $l3; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$__astroPHP_M[$t162] = chr($t163 & 255); $__astroPHP_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroPHP_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroPHP_M[$t162 + 3] = chr(($t163 >> 24) & 255);
$t164 = $l1; $t165 = $l4; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$__astroPHP_M[$t164] = chr($t165 & 255); $__astroPHP_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroPHP_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroPHP_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$l1 = $l1;
$l5 = 65;
} while (false);
$l5 = $l5;
$l1 = $l1;
break 2;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t166 = $l0; $t167 = $l5; if ($t166 < 0 || $t166 + 1 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255);
$t168 = $l0 + 4; $t169 = $l1; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$__astroPHP_M[$t168] = chr($t169 & 255); $__astroPHP_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroPHP_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroPHP_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
