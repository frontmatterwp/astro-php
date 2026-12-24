<?php
namespace AstroPHP\Internal\Generated;
final class C762 {
public static function f762($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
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
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l10 = unpack('P', $__astroPHP_M, $t0)[1];
do {
$t1 = $l0 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) & 255) === 24);
if ($t2) { break 1; }
C149::f149($l0, 24);
} while (false);
do {
$t3 = $l0 + 298; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) !== 1);
if ($t4) { break 1; }
$t5 = $l0 + 288; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l11 = unpack('P', $__astroPHP_M, $t5)[1];
C150::f150($l0, ($l11 & 0xFFFFFFFF), ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t6 = $l0 + 292; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 548; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
C151::f151(($l1 + 64) & 0xFFFFFFFF, $l0);
$t9 = $l1 + 64; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l11 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 72; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l12 = unpack('P', $__astroPHP_M, $t10)[1];
$t11 = $l0 + 296; $t12 = $l12; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l0 + 288; $t14 = $l11; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
do {
$t15 = (((($l12 & 0xFFFFFFFF)) & 255) === 110);
if ($t15) { break 1; }
C149::f149($l0, 110);
} while (false);
$t16 = $l0 + 292; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l0 + 548; $t18 = unpack('V', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
C151::f151(($l1 + 64) & 0xFFFFFFFF, $l0);
$t19 = $l1 + 64; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l11 = unpack('P', $__astroPHP_M, $t19)[1];
$t20 = $l1 + 72; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l12 = unpack('P', $__astroPHP_M, $t20)[1];
$t21 = $l0 + 296; $t22 = $l12; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l0 + 288; $t24 = $l11; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
do {
do {
$t25 = (((($l12 & 0xFFFFFFFF)) & 255) === 160);
if ($t25) { break 1; }
C184::f184(($l1 + 24) & 0xFFFFFFFF, $l0);
$t26 = $l1 + 28; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l1 + 68; $t28 = unpack('V', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1 + 24; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 64; $t31 = ord($__astroPHP_M[$t29]); if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
C1504::f1504(($l1 + 16) & 0xFFFFFFFF, ($l1 + 64) & 0xFFFFFFFF);
$t32 = $l1 + 16; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l2 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l0 + 288; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$l11 = unpack('P', $__astroPHP_M, $t33)[1];
$t34 = $l1 + 20; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l3 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l2;
$l2 = (int)(($l3 > $l2));
$l4 = ($l2) ? $t35 : (($l11 & 0xFFFFFFFF));
$l3 = ($l2) ? $l3 : (((__shru64($l11, 32)) & 0xFFFFFFFF));
$t36 = C783::f783($l4, $l3);
$l5 = $t36;
do {
$t37 = $l0 + 328; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l2 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l0 + 320; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = ($l2 !== (unpack('V', $__astroPHP_M, $t38)[1]));
if ($t39) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t40 = $l0 + 324; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = (((unpack('V', $__astroPHP_M, $t40)[1]) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t42 = $l5; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0 + 328; $t44 = ($l2 + 1) & 0xFFFFFFFF; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l1 + 60; $t46 = 0; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255);
$t47 = $l1 + 56; $t48 = 4294967295; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l1 + 48; $t50 = 0; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l1 + 40; $t52 = 1; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$t53 = $l1 + 36; $t54 = $l3; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l1 + 32; $t56 = $l4; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
break 2;
} while (false);
C235::f235(($l1 + 32) & 0xFFFFFFFF, $l0);
} while (false);
$l2 = 0;
do {
$t57 = $l0 + 296; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$t58 = (((((unpack('P', $__astroPHP_M, $t57)[1]) & 0xFFFFFFFF)) & 255) !== 100);
if ($t58) { break 1; }
$t59 = $l0 + 288; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$t60 = $l0 + 548; $t61 = __shru64((unpack('P', $__astroPHP_M, $t59)[1]), 32); if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
C151::f151(($l1 + 64) & 0xFFFFFFFF, $l0);
$t62 = $l1 + 64; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$l11 = unpack('P', $__astroPHP_M, $t62)[1];
$t63 = $l1 + 72; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$t64 = $l0 + 296; $t65 = unpack('P', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l0 + 288; $t67 = $l11; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
$t68 = C784::f784($l0);
$l2 = $t68;
} while (false);
$l4 = $l2;
do {
$t69 = $l0 + 296; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$t70 = ((ord($__astroPHP_M[$t69])) === 133);
if ($t70) { break 1; }
C149::f149($l0, 133);
} while (false);
$t71 = $l0 + 292; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l0 + 548; $t73 = unpack('V', $__astroPHP_M, $t71)[1]; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
C151::f151(($l1 + 64) & 0xFFFFFFFF, $l0);
$t74 = $l1 + 64; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$l11 = unpack('P', $__astroPHP_M, $t74)[1];
$t75 = $l1 + 72; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$l12 = unpack('P', $__astroPHP_M, $t75)[1];
$t76 = $l0 + 296; $t77 = $l12; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
$t78 = $l0 + 288; $t79 = $l11; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$l2 = 0;
$l3 = 2;
do {
$t80 = (((($l12 & 0xFFFFFFFF)) & 255) !== 101);
if ($t80) { break 1; }
$t81 = $l0 + 548; $t82 = __shru64($l11, 32); if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
C151::f151(($l1 + 64) & 0xFFFFFFFF, $l0);
$t83 = $l1 + 64; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
$l11 = unpack('P', $__astroPHP_M, $t83)[1];
$t84 = $l1 + 72; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
$t85 = $l0 + 296; $t86 = unpack('P', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$t87 = $l0 + 288; $t88 = $l11; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
__st64($__astroPHP_M, $t87, $t88);
C785::f785(($l1 + 8) & 0xFFFFFFFF, $l0);
$t89 = $l1 + 12; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l2 = unpack('V', $__astroPHP_M, $t89)[1];
$t90 = $l1 + 8; if ($t90 < 0 || $t90 + 1 > $__astroPHP_N) __oob($t90);
$l3 = ord($__astroPHP_M[$t90]);
} while (false);
$l3 = $l3;
$l5 = $l2;
$t91 = C777::f777($l0);
$l6 = $t91;
$t92 = $l0 + 548; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l7 = unpack('V', $__astroPHP_M, $t92)[1];
do {
do {
$t93 = $l0 + 544; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l8 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = $l8 + 8; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l2 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = $l2 + 16; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l9 = unpack('V', $__astroPHP_M, $t95)[1];
$t96 = ($l9 >= 60);
if ($t96) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l9 = (($l9 + 4294967236) & 0xFFFFFFFF) & 4294967292;
$t97 = $l2; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = ($l9 < (unpack('V', $__astroPHP_M, $t97)[1]));
if ($t98) { break 1; }
$t99 = $l2 + 16; $t100 = $l9; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$l0 = $l9;
} while (false);
$l2 = $l0;
$l0 = $l2;
do {
$t101 = $l2;
if ($t101) { break 1; }
$t102 = C1786::f1786($l8, 4, 60);
$l0 = $t102;
} while (false);
do {
$l0 = $l0;
$t103 = ($l0 === 0);
if ($t103) { break 1; }
$t104 = $l0 + 4; $t105 = $l7; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l0; $t107 = $l10; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l0 + 56; $t109 = 4294967295; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l0 + 52; $t111 = $l6; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l0 + 48; $t113 = $l5; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l0 + 44; $t115 = $l3; if ($t114 < 0 || $t114 + 1 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255);
$t116 = $l0 + 40; $t117 = $l4; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l1 + 32; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
$t119 = $l0 + 8; $t120 = unpack('P', $__astroPHP_M, $t118)[1]; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
__st64($__astroPHP_M, $t119, $t120);
$t121 = $l1 + 40; if ($t121 < 0 || $t121 + 8 > $__astroPHP_N) __oob($t121);
$t122 = $l0 + 16; $t123 = unpack('P', $__astroPHP_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
__st64($__astroPHP_M, $t122, $t123);
$t124 = $l1 + 48; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
$t125 = $l0 + 24; $t126 = unpack('P', $__astroPHP_M, $t124)[1]; if ($t125 < 0 || $t125 + 8 > $__astroPHP_N) __oob($t125);
__st64($__astroPHP_M, $t125, $t126);
$t127 = $l1 + 56; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
$t128 = $l0 + 32; $t129 = unpack('P', $__astroPHP_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
__st64($__astroPHP_M, $t128, $t129);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
