<?php
namespace AstroPHP\Internal\Generated;
final class C595 {
public static function f595($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
C204::f204(($l4 + 24) & 0xFFFFFFFF, $l1);
$t1 = $l4 + 28; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l4 + 24; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l7 = ord($__astroPHP_M[$t2]);
do {
do {
$t3 = $l1 + 552; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) === 1);
if ($t4) { break 1; }
$l8 = 0;
$l9 = 0;
break 2;
} while (false);
do {
do {
$t5 = $l7 & 255;
if ($t5) { break 1; }
$t6 = $l1 + 296; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l14 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = (($l14 & 256) !== 0);
if ($t7) { break 1; }
$l10 = 0;
$t8 = (((($l14 & 0xFFFFFFFF)) & 255) !== 96);
if ($t8) { break 2; }
$t9 = $l1 + 288; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l14 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 292; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l1 + 548; $t12 = unpack('V', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
C151::f151(($l4 + 32) & 0xFFFFFFFF, $l1);
$t13 = $l4 + 32; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l15 = unpack('P', $__astroPHP_M, $t13)[1];
$t14 = $l4 + 40; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = $l1 + 296; $t16 = unpack('P', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l1 + 288; $t18 = $l15; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$l8 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
$l9 = ($l14 & 0xFFFFFFFF);
$l10 = 1;
break 2;
} while (false);
$l10 = 0;
} while (false);
$l11 = $l10;
$l9 = $l9;
$l8 = $l8;
do {
$t19 = $l1 + 296; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = (((((unpack('P', $__astroPHP_M, $t19)[1]) & 0xFFFFFFFF)) & 255) !== 126);
if ($t20) { break 1; }
$t21 = $l1 + 288; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l14 = unpack('P', $__astroPHP_M, $t21)[1];
$t22 = C601::f601(($l14 & 0xFFFFFFFF), ((__shru64($l14, 32)) & 0xFFFFFFFF));
$l12 = $t22;
do {
$t23 = $l1 + 328; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l10 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l1 + 320; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ($l10 !== (unpack('V', $__astroPHP_M, $t24)[1]));
if ($t25) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t26 = $l1 + 324; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = (((unpack('V', $__astroPHP_M, $t26)[1]) + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t28 = $l12; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1 + 328; $t30 = ($l10 + 1) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
C484::f484($l1);
} while (false);
$l10 = $l8;
$l12 = $l9;
$l8 = $l11;
$t31 = C602::f602($l1);
$l9 = $t31;
} while (false);
$l9 = $l9;
$l8 = $l8;
$l11 = $l12;
$l13 = $l10;
$l12 = 255;
do {
$t32 = $l1 + 296; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = (((((unpack('P', $__astroPHP_M, $t32)[1]) & 0xFFFFFFFF)) & 255) !== 103);
if ($t33) { break 1; }
$t34 = $l1 + 288; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l1 + 548; $t36 = __shru64((unpack('P', $__astroPHP_M, $t34)[1]), 32); if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
C151::f151(($l4 + 32) & 0xFFFFFFFF, $l1);
$t37 = $l4 + 32; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$l14 = unpack('P', $__astroPHP_M, $t37)[1];
$t38 = $l4 + 40; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l1 + 296; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l1 + 288; $t42 = $l14; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
C177::f177(($l4 + 16) & 0xFFFFFFFF, $l1, 1);
$t43 = $l4 + 20; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l10 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = $l4 + 16; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$l12 = ord($__astroPHP_M[$t44]);
} while (false);
$t45 = $l4 + 65; $t46 = $l8; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255);
$t47 = $l4 + 64; $t48 = $l3; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255);
$t49 = $l4 + 60; $t50 = 4294967295; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l4 + 56; $t52 = $l10; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$l10 = $l12;
$t53 = $l4 + 52; $t54 = $l10; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255);
$t55 = $l4 + 48; $t56 = $l9; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l4 + 44; $t58 = $l6; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l4 + 40; $t60 = $l7; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255);
$t61 = $l4 + 32; $t62 = $l5; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l1 + 548; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = $l4 + 36; $t65 = unpack('V', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
do {
$t66 = $l1 + 553; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$t67 = (((ord($__astroPHP_M[$t66])) & 64) === 0);
if ($t67) { break 1; }
$t68 = (($l10 & 255) === 255);
if ($t68) { break 1; }
$t69 = C1584::f1584($l3);
$l3 = $t69;
do {
$t70 = $l9;
if ($t70) { break 1; }
$t71 = $l3;
if ($t71) { break 2; }
} while (false);
C1504::f1504(($l4 + 8) & 0xFFFFFFFF, ($l4 + 52) & 0xFFFFFFFF);
$t72 = $l4 + 8; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = $l4 + 12; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = C603::f603(unpack('V', $__astroPHP_M, $t72)[1], unpack('V', $__astroPHP_M, $t73)[1]);
$l7 = $t74;
do {
$t75 = $l1 + 328; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l3 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = $l1 + 320; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = ($l3 !== (unpack('V', $__astroPHP_M, $t76)[1]));
if ($t77) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t78 = $l1 + 324; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = (((unpack('V', $__astroPHP_M, $t78)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t80 = $l7; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l1 + 328; $t82 = ($l3 + 1) & 0xFFFFFFFF; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
} while (false);
do {
$t83 = ($l2 === 0);
if ($t83) { break 1; }
C597::f597($l1, ($l4 + 32) & 0xFFFFFFFF);
} while (false);
do {
$t84 = ($l8 === 0);
if ($t84) { break 1; }
do {
$t85 = $l4 + 52; if ($t85 < 0 || $t85 + 1 > $__astroPHP_N) __oob($t85);
$t86 = ((ord($__astroPHP_M[$t85])) !== 255);
if ($t86) { break 1; }
$t87 = $l4 + 48; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = unpack('V', $__astroPHP_M, $t87)[1];
if ($t88) { break 2; }
$t89 = C604::f604($l11, $l13);
$l3 = $t89;
do {
$t90 = $l1 + 328; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l8 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = $l1 + 320; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$t92 = ($l8 !== (unpack('V', $__astroPHP_M, $t91)[1]));
if ($t92) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t93 = $l1 + 324; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = (((unpack('V', $__astroPHP_M, $t93)[1]) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t95 = $l3; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l1 + 328; $t97 = ($l8 + 1) & 0xFFFFFFFF; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
break 2;
} while (false);
$t98 = C605::f605($l11, $l13);
$l3 = $t98;
do {
$t99 = $l1 + 328; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l8 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = $l1 + 320; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$t101 = ($l8 !== (unpack('V', $__astroPHP_M, $t100)[1]));
if ($t101) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t102 = $l1 + 324; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = (((unpack('V', $__astroPHP_M, $t102)[1]) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t104 = $l3; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l1 + 328; $t106 = ($l8 + 1) & 0xFFFFFFFF; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
} while (false);
$t107 = $l4 + 64; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = $l0 + 32; $t109 = unpack('V', $__astroPHP_M, $t107)[1]; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l4 + 56; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
$t111 = $l0 + 24; $t112 = unpack('P', $__astroPHP_M, $t110)[1]; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
__st64($__astroPHP_M, $t111, $t112);
$t113 = $l4 + 48; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
$t114 = $l0 + 16; $t115 = unpack('P', $__astroPHP_M, $t113)[1]; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
__st64($__astroPHP_M, $t114, $t115);
$t116 = $l4 + 40; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
$t117 = $l0 + 8; $t118 = unpack('P', $__astroPHP_M, $t116)[1]; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
__st64($__astroPHP_M, $t117, $t118);
$t119 = $l4 + 32; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
$t120 = $l0; $t121 = unpack('P', $__astroPHP_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroPHP_N) __oob($t120);
__st64($__astroPHP_M, $t120, $t121);
$__astroPHP_G0 = ($l4 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
