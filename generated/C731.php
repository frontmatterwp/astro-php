<?php
namespace AstroPHP\Internal\Generated;
final class C731 {
public static function f731($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l11 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = ($l11 & 0xFFFFFFFF);
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t2) { break 1; }
$t3 = $l1 + 298; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (((ord($__astroPHP_M[$t3])) & 1) === 0);
if ($t4) { break 1; }
C150::f150($l1, $l3, ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l1 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l11 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 24; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 296; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l11; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
C148::f148(($l2 + 16) & 0xFFFFFFFF, $l1, 109, 132);
$t14 = $l1 + 548; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l4 = unpack('V', $__astroPHP_M, $t14)[1];
do {
do {
$t15 = $l1 + 544; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l5 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l5 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l6 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l6 + 16; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l7 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = ($l7 >= 32);
if ($t18) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l8 = 0;
$l7 = (($l7 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t19 = $l6; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ($l7 < (unpack('V', $__astroPHP_M, $t19)[1]));
if ($t20) { break 1; }
$t21 = $l6 + 16; $t22 = $l7; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l8 = $l7;
} while (false);
$l6 = $l8;
$l8 = $l6;
do {
$t23 = $l6;
if ($t23) { break 1; }
$t24 = C1786::f1786($l5, 4, 32);
$l8 = $t24;
} while (false);
do {
$l8 = $l8;
$t25 = ($l8 === 0);
if ($t25) { break 1; }
$t26 = $l8 + 4; $t27 = $l4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l8; $t29 = ($l11 & 0xFFFFFFFF); if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l8 + 24; $t31 = 4294967295; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l2 + 16; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = $l8 + 8; $t34 = unpack('P', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = $l2 + 24; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l8 + 16; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$l6 = 0;
do {
$t38 = $l1 + 296; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$t39 = ((ord($__astroPHP_M[$t38])) !== 8);
if ($t39) { break 1; }
$t40 = C726::f726($l1);
$l6 = $t40;
} while (false);
$l4 = $l6;
$l6 = 0;
do {
$t41 = $l1 + 296; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = (((((unpack('P', $__astroPHP_M, $t41)[1]) & 0xFFFFFFFF)) & 255) !== 20);
if ($t42) { break 1; }
do {
$t43 = $l1 + 298; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$t44 = ((ord($__astroPHP_M[$t43])) !== 1);
if ($t44) { break 1; }
$t45 = $l1 + 288; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$l11 = unpack('P', $__astroPHP_M, $t45)[1];
C150::f150($l1, ($l11 & 0xFFFFFFFF), ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t46 = $l1 + 292; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = $l1 + 548; $t48 = unpack('V', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t49 = $l2 + 16; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$l11 = unpack('P', $__astroPHP_M, $t49)[1];
$t50 = $l2 + 24; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$t51 = $l1 + 296; $t52 = unpack('P', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$t53 = $l1 + 288; $t54 = $l11; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
C148::f148(($l2 + 16) & 0xFFFFFFFF, $l1, 109, 132);
$t55 = $l1 + 548; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l5 = unpack('V', $__astroPHP_M, $t55)[1];
do {
do {
$t56 = $l1 + 544; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l9 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = $l9 + 8; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l7 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l7 + 16; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l10 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = ($l10 >= 32);
if ($t59) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l10 = (($l10 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t60 = $l7; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = ($l10 < (unpack('V', $__astroPHP_M, $t60)[1]));
if ($t61) { break 1; }
$t62 = $l7 + 16; $t63 = $l10; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$l6 = $l10;
} while (false);
$l7 = $l6;
$l6 = $l7;
do {
$t64 = $l7;
if ($t64) { break 1; }
$t65 = C1786::f1786($l9, 4, 32);
$l6 = $t65;
} while (false);
$l6 = $l6;
$t66 = ($l6 === 0);
if ($t66) { break 2; }
$t67 = $l6 + 4; $t68 = $l5; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l6; $t70 = ($l11 & 0xFFFFFFFF); if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l6 + 24; $t72 = 4294967295; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
$t73 = $l2 + 16; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$t74 = $l6 + 8; $t75 = unpack('P', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = $l2 + 24; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$t77 = $l6 + 16; $t78 = unpack('P', $__astroPHP_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
$l6 = $l6;
} while (false);
do {
$l7 = $l6;
$t79 = $l4 | $l7;
if ($t79) { break 1; }
$t80 = $l8 + 4; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
C1743::f1743(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t80)[1]);
$t81 = $l2 + 8; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = $l2 + 12; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = C732::f732(unpack('V', $__astroPHP_M, $t81)[1], unpack('V', $__astroPHP_M, $t82)[1]);
$l5 = $t83;
do {
$t84 = $l1 + 328; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l6 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = $l1 + 320; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$t86 = ($l6 !== (unpack('V', $__astroPHP_M, $t85)[1]));
if ($t86) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t87 = $l1 + 324; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = (((unpack('V', $__astroPHP_M, $t87)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t89 = $l5; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l1 + 328; $t91 = ($l6 + 1) & 0xFFFFFFFF; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
} while (false);
$t92 = $l1 + 548; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l5 = unpack('V', $__astroPHP_M, $t92)[1];
do {
do {
$t93 = $l1 + 544; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l9 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = $l9 + 8; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l6 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = $l6 + 16; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l10 = unpack('V', $__astroPHP_M, $t95)[1];
$t96 = ($l10 >= 24);
if ($t96) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l10 = (($l10 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t97 = $l6; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = ($l10 < (unpack('V', $__astroPHP_M, $t97)[1]));
if ($t98) { break 1; }
$t99 = $l6 + 16; $t100 = $l10; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$l1 = $l10;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t101 = $l6;
if ($t101) { break 1; }
$t102 = C1786::f1786($l9, 4, 24);
$l1 = $t102;
} while (false);
$l1 = $l1;
$t103 = ($l1 === 0);
if ($t103) { break 1; }
$t104 = $l1 + 20; $t105 = 4294967295; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l1 + 16; $t107 = $l7; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l1 + 12; $t109 = $l4; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l1 + 8; $t111 = $l8; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l1 + 4; $t113 = $l5; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l1; $t115 = $l3; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l0 + 4; $t117 = $l1; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l0; $t119 = 15; if ($t118 < 0 || $t118 + 1 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
