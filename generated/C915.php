<?php
namespace AstroPHP\Internal\Generated;
final class C915 {
public static function f915($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t1) { break 1; }
$t2 = $l1 + 298; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = (((ord($__astroPHP_M[$t2])) & 1) === 0);
if ($t3) { break 1; }
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l15 = unpack('P', $__astroPHP_M, $t4)[1];
C150::f150($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l1 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l4 + 64) & 0xFFFFFFFF, $l1);
$t8 = $l4 + 64; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l15 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l4 + 72; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 296; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l15; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
C458::f458(($l4 + 36) & 0xFFFFFFFF, $l1);
C1615::f1615(($l4 + 24) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
$t14 = $l4 + 24; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l4 + 28; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = C459::f459(unpack('V', $__astroPHP_M, $t14)[1], unpack('V', $__astroPHP_M, $t15)[1]);
$l5 = $t16;
$t17 = $l1 + 288; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$l15 = unpack('P', $__astroPHP_M, $t17)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t18 = $l1 + 296; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l6 = ((unpack('P', $__astroPHP_M, $t18)[1]) & 0xFFFFFFFF);
$t19 = (($l6 & 255) + 4294967166) & 0xFFFFFFFF;
if ($t19 === 0) { break 2; } elseif ($t19 === 1) { break 3; } elseif ($t19 === 2) { break 3; } elseif ($t19 === 3) { break 3; } elseif ($t19 === 4) { break 3; } elseif ($t19 === 5) { break 3; } elseif ($t19 === 6) { break 3; } elseif ($t19 === 7) { break 3; } elseif ($t19 === 8) { break 3; } elseif ($t19 === 9) { break 3; } elseif ($t19 === 10) { break 3; } elseif ($t19 === 11) { break 1; } else { break 3; }
} while (false);
do {
$t20 = (((($l6 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t20) { break 1; }
$t21 = $l1 + 298; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$t22 = (((ord($__astroPHP_M[$t21])) & 1) === 0);
if ($t22) { break 1; }
C150::f150($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t23 = $l1 + 292; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 548; $t25 = unpack('V', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C151::f151(($l4 + 64) & 0xFFFFFFFF, $l1);
$t26 = $l4 + 64; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l15 = unpack('P', $__astroPHP_M, $t26)[1];
$t27 = $l4 + 72; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$l16 = unpack('P', $__astroPHP_M, $t27)[1];
$t28 = $l1 + 296; $t29 = $l16; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l1 + 288; $t31 = $l15; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
do {
$t32 = (((($l16 & 0xFFFFFFFF)) & 255) !== 130);
if ($t32) { break 1; }
$t33 = $l1 + 292; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l1 + 548; $t35 = unpack('V', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
C151::f151(($l4 + 64) & 0xFFFFFFFF, $l1);
$t36 = $l4 + 64; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$l15 = unpack('P', $__astroPHP_M, $t36)[1];
$t37 = $l4 + 72; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l1 + 296; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l1 + 288; $t41 = $l15; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
} while (false);
$t42 = $l1 + 548; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l7 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l5;
if ($t43) { break 5; }
C1743::f1743(($l4 + 16) & 0xFFFFFFFF, $l7);
$t44 = $l1 + 540; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l8 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l4 + 20; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l5 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l4 + 16; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l9 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l1 + 544; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l10 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l10 + 8; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l11 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l11 + 16; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l3 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = ($l3 >= 104);
if ($t50) { break 3; }
$l6 = 0;
break 4;
} while (false);
do {
$t51 = (((($l6 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t51) { break 1; }
$t52 = $l1 + 298; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$t53 = (((ord($__astroPHP_M[$t52])) & 1) === 0);
if ($t53) { break 1; }
C150::f150($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t54 = $l1 + 292; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l1 + 548; $t56 = unpack('V', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
C151::f151(($l4 + 64) & 0xFFFFFFFF, $l1);
$t57 = $l4 + 64; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$l15 = unpack('P', $__astroPHP_M, $t57)[1];
$t58 = $l4 + 72; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$t59 = $l1 + 296; $t60 = unpack('P', $__astroPHP_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$t61 = $l1 + 288; $t62 = $l15; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
} while (false);
$t63 = $l1 + 308; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l6 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = $l1 + 304; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l10 = unpack('V', $__astroPHP_M, $t64)[1];
do {
do {
$t65 = $l1 + 548; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l11 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = ($l11 === 0);
if ($t66) { break 1; }
do {
do {
$t67 = ($l6 > $l11);
if ($t67) { break 1; }
$l7 = (int)(($l6 === $l11));
break 2;
} while (false);
$t68 = (($l10 + $l11) & 0xFFFFFFFF); if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$l7 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t68])))) > __s32(4294967231)));
} while (false);
$t69 = $l7;
if ($t69) { break 1; }
$l10 = 0;
break 2;
} while (false);
$l6 = ($l6 - $l11) & 0xFFFFFFFF;
$l10 = ($l10 + $l11) & 0xFFFFFFFF;
} while (false);
$l6 = $l6;
do {
do {
$l10 = $l10;
$t70 = ($l10 === 0);
if ($t70) { break 1; }
C1896::f1896(($l4 + 64) & 0xFFFFFFFF, $l10, $l6, 1079786, 8);
C136::f136(($l4 + 52) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF);
$t71 = $l4 + 52; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = unpack('V', $__astroPHP_M, $t71)[1];
if ($t72) { break 2; }
} while (false);
$t73 = $l1 + 548; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l11 = unpack('V', $__astroPHP_M, $t73)[1];
C1743::f1743(($l4 + 8) & 0xFFFFFFFF, $l11);
$t74 = $l1 + 540; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l8 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = $l4 + 12; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l5 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = $l4 + 8; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l9 = unpack('V', $__astroPHP_M, $t76)[1];
do {
do {
$t77 = $l1 + 544; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l10 = unpack('V', $__astroPHP_M, $t77)[1];
$t78 = $l10 + 8; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l7 = unpack('V', $__astroPHP_M, $t78)[1];
$t79 = $l7 + 16; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l3 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = ($l3 >= 104);
if ($t80) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l3 = (($l3 + 4294967192) & 0xFFFFFFFF) & 4294967292;
$t81 = $l7; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = ($l3 < (unpack('V', $__astroPHP_M, $t81)[1]));
if ($t82) { break 1; }
$t83 = $l7 + 16; $t84 = $l3; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$l6 = $l3;
} while (false);
$l7 = $l6;
$l6 = $l7;
do {
$t85 = $l7;
if ($t85) { break 1; }
$t86 = C1786::f1786($l10, 4, 104);
$l6 = $t86;
} while (false);
$l6 = $l6;
$t87 = ($l6 === 0);
if ($t87) { break 9; }
$t88 = $l6 + 100; $t89 = $l8; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l6 + 92; $t91 = 4294967295; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
__st64($__astroPHP_M, $t90, $t91);
$t92 = $l6 + 88; $t93 = $l10; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l6 + 84; $t95 = 0; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l6 + 76; $t97 = 4; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
__st64($__astroPHP_M, $t96, $t97);
$t98 = $l6 + 72; $t99 = $l10; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l6 + 68; $t101 = 0; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l6 + 60; $t103 = 4; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
__st64($__astroPHP_M, $t102, $t103);
$t104 = $l6 + 48; $t105 = 0; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l6 + 36; $t107 = $l10; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l6 + 32; $t109 = 0; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l6 + 24; $t111 = 4; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
__st64($__astroPHP_M, $t110, $t111);
$t112 = $l6 + 16; $t113 = 1; if ($t112 < 0 || $t112 + 8 > $__astroPHP_N) __oob($t112);
__st64($__astroPHP_M, $t112, $t113);
$t114 = $l6 + 12; $t115 = $l5; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l6 + 8; $t117 = $l9; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l6 + 4; $t119 = $l11; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l6; $t121 = $l2; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
do {
do {
$t122 = $l1 + 544; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$l5 = unpack('V', $__astroPHP_M, $t122)[1];
$t123 = $l5 + 8; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l7 = unpack('V', $__astroPHP_M, $t123)[1];
$t124 = $l7 + 16; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l8 = unpack('V', $__astroPHP_M, $t124)[1];
$t125 = ($l8 >= 20);
if ($t125) { break 1; }
$l10 = 0;
break 2;
} while (false);
$l10 = 0;
$l8 = (($l8 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t126 = $l7; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$t127 = ($l8 < (unpack('V', $__astroPHP_M, $t126)[1]));
if ($t127) { break 1; }
$t128 = $l7 + 16; $t129 = $l8; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$l10 = $l8;
} while (false);
$l7 = $l10;
$l10 = $l7;
do {
$t130 = $l7;
if ($t130) { break 1; }
$t131 = C1786::f1786($l5, 4, 20);
$l10 = $t131;
} while (false);
$l7 = $l10;
$t132 = ($l7 === 0);
if ($t132) { break 9; }
$t133 = $l7 + 12; $t134 = -4294967290; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
__st64($__astroPHP_M, $t133, $t134);
$t135 = $l7 + 8; $t136 = 1079780; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l7 + 4; $t138 = ($l2 + 7) & 0xFFFFFFFF; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255); $__astroPHP_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroPHP_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroPHP_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$t139 = $l7; $t140 = ($l2 + 1) & 0xFFFFFFFF; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
do {
do {
$t141 = $l1 + 544; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$l8 = unpack('V', $__astroPHP_M, $t141)[1];
$t142 = $l8 + 8; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$l5 = unpack('V', $__astroPHP_M, $t142)[1];
$t143 = $l5 + 16; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$l9 = unpack('V', $__astroPHP_M, $t143)[1];
$t144 = ($l9 >= 40);
if ($t144) { break 1; }
$l10 = 0;
break 2;
} while (false);
$l10 = 0;
$l9 = (($l9 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t145 = $l5; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$t146 = ($l9 < (unpack('V', $__astroPHP_M, $t145)[1]));
if ($t146) { break 1; }
$t147 = $l5 + 16; $t148 = $l9; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$l10 = $l9;
} while (false);
$l5 = $l10;
$l10 = $l5;
do {
$t149 = $l5;
if ($t149) { break 1; }
$t150 = C1786::f1786($l8, 4, 40);
$l10 = $t150;
} while (false);
$l10 = $l10;
$t151 = ($l10 === 0);
if ($t151) { break 9; }
$t152 = $l10 + 36; $t153 = 4294967295; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$__astroPHP_M[$t152] = chr($t153 & 255); $__astroPHP_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroPHP_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroPHP_M[$t152 + 3] = chr(($t153 >> 24) & 255);
$t154 = $l10 + 32; $t155 = $l8; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$__astroPHP_M[$t154] = chr($t155 & 255); $__astroPHP_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroPHP_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroPHP_M[$t154 + 3] = chr(($t155 >> 24) & 255);
$t156 = $l10 + 24; $t157 = 0; if ($t156 < 0 || $t156 + 8 > $__astroPHP_N) __oob($t156);
__st64($__astroPHP_M, $t156, $t157);
$t158 = $l10 + 16; $t159 = 17179869184; if ($t158 < 0 || $t158 + 8 > $__astroPHP_N) __oob($t158);
__st64($__astroPHP_M, $t158, $t159);
$t160 = $l10 + 12; $t161 = $l7; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$__astroPHP_M[$t160] = chr($t161 & 255); $__astroPHP_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroPHP_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroPHP_M[$t160 + 3] = chr(($t161 >> 24) & 255);
$t162 = $l10 + 8; $t163 = 0; if ($t162 < 0 || $t162 + 1 > $__astroPHP_N) __oob($t162);
$__astroPHP_M[$t162] = chr($t163 & 255);
$t164 = $l10 + 4; $t165 = $l11; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$__astroPHP_M[$t164] = chr($t165 & 255); $__astroPHP_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroPHP_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroPHP_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l10; $t167 = $l2; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255); $__astroPHP_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroPHP_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroPHP_M[$t166 + 3] = chr(($t167 >> 24) & 255);
do {
do {
$t168 = $l1 + 544; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$l5 = unpack('V', $__astroPHP_M, $t168)[1];
$t169 = $l5 + 8; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$l7 = unpack('V', $__astroPHP_M, $t169)[1];
$t170 = $l7 + 16; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$l8 = unpack('V', $__astroPHP_M, $t170)[1];
$t171 = ($l8 >= 8);
if ($t171) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l8 = (($l8 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t172 = $l7; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$t173 = ($l8 < (unpack('V', $__astroPHP_M, $t172)[1]));
if ($t173) { break 1; }
$t174 = $l7 + 16; $t175 = $l8; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$__astroPHP_M[$t174] = chr($t175 & 255); $__astroPHP_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroPHP_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroPHP_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$l1 = $l8;
} while (false);
$l7 = $l1;
$l1 = $l7;
do {
$t176 = $l7;
if ($t176) { break 1; }
$t177 = C1786::f1786($l5, 4, 8);
$l1 = $t177;
} while (false);
$l8 = $l1;
$t178 = ($l8 === 0);
if ($t178) { break 9; }
$t179 = $l8 + 4; $t180 = $l6; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$__astroPHP_M[$t179] = chr($t180 & 255); $__astroPHP_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroPHP_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroPHP_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l8; $t182 = 5; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$__astroPHP_M[$t181] = chr($t182 & 255); $__astroPHP_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroPHP_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroPHP_M[$t181 + 3] = chr(($t182 >> 24) & 255);
do {
do {
$t183 = $l5 + 8; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$l6 = unpack('V', $__astroPHP_M, $t183)[1];
$t184 = $l6 + 16; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$l7 = unpack('V', $__astroPHP_M, $t184)[1];
$t185 = ($l7 >= 36);
if ($t185) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l7 = (($l7 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t186 = $l6; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$t187 = ($l7 < (unpack('V', $__astroPHP_M, $t186)[1]));
if ($t187) { break 1; }
$t188 = $l6 + 16; $t189 = $l7; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$__astroPHP_M[$t188] = chr($t189 & 255); $__astroPHP_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroPHP_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroPHP_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$l1 = $l7;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t190 = $l6;
if ($t190) { break 1; }
$t191 = C1786::f1786($l5, 4, 36);
$l1 = $t191;
} while (false);
$l1 = $l1;
$t192 = ($l1 === 0);
if ($t192) { break 9; }
$l1 = $l1;
$l7 = $l11;
$l6 = $l10;
$l10 = $l8;
$l11 = 1;
$l8 = $l5;
$l5 = 0;
break 8;
} while (false);
$t193 = $l4 + 56; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$l12 = unpack('V', $__astroPHP_M, $t193)[1];
$l9 = ($l12 + $l11) & 0xFFFFFFFF;
$t194 = $l1 + 64; $t195 = $l9; if ($t194 < 0 || $t194 + 4 > $__astroPHP_N) __oob($t194);
$__astroPHP_M[$t194] = chr($t195 & 255); $__astroPHP_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroPHP_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroPHP_M[$t194 + 3] = chr(($t195 >> 24) & 255);
$t196 = $l1 + 48; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$t197 = $l1 + 56; $t198 = ((unpack('V', $__astroPHP_M, $t196)[1]) + $l9) & 0xFFFFFFFF; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
$__astroPHP_M[$t197] = chr($t198 & 255); $__astroPHP_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroPHP_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroPHP_M[$t197 + 3] = chr(($t198 >> 24) & 255);
$t199 = C461::f461($l1);
$l6 = $t199;
$t200 = $l1 + 208; $t201 = $l6; if ($t200 < 0 || $t200 + 1 > $__astroPHP_N) __oob($t200);
$__astroPHP_M[$t200] = chr($t201 & 255);
$t202 = $l1 + 72; if ($t202 < 0 || $t202 + 8 > $__astroPHP_N) __oob($t202);
$l15 = ((unpack('P', $__astroPHP_M, $t202)[1]) & -256) | ($l6 & 255);
$t203 = $l1 + 72; $t204 = $l15; if ($t203 < 0 || $t203 + 8 > $__astroPHP_N) __oob($t203);
__st64($__astroPHP_M, $t203, $t204);
$t205 = $l1 + 56; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$t206 = $l1 + 48; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$l13 = ((unpack('V', $__astroPHP_M, $t205)[1]) - (unpack('V', $__astroPHP_M, $t206)[1])) & 0xFFFFFFFF;
$t207 = $l1 + 64; if ($t207 < 0 || $t207 + 8 > $__astroPHP_N) __oob($t207);
$l17 = unpack('P', $__astroPHP_M, $t207)[1];
$l16 = ($l13 << (32 & 63)) | ($l17 & 4294967295);
$t208 = $l1 + 64; $t209 = $l16; if ($t208 < 0 || $t208 + 8 > $__astroPHP_N) __oob($t208);
__st64($__astroPHP_M, $t208, $t209);
do {
$t210 = $l1 + 200; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$l6 = unpack('V', $__astroPHP_M, $t210)[1];
$t211 = $l1 + 184; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$l14 = unpack('V', $__astroPHP_M, $t211)[1];
$t212 = ($l6 >= $l14);
if ($t212) { break 1; }
$l8 = ($l17 & 0xFFFFFFFF);
$l6 = ($l6 << (4 & 31)) & 0xFFFFFFFF;
$l10 = ((($l14 << (4 & 31)) & 0xFFFFFFFF) - $l6) & 0xFFFFFFFF;
$t213 = $l1 + 180; if ($t213 < 0 || $t213 + 4 > $__astroPHP_N) __oob($t213);
$l6 = ((($l6 + (unpack('V', $__astroPHP_M, $t213)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$t214 = $l6; $t215 = $l8; if ($t214 < 0 || $t214 + 4 > $__astroPHP_N) __oob($t214);
$__astroPHP_M[$t214] = chr($t215 & 255); $__astroPHP_M[$t214 + 1] = chr(($t215 >> 8) & 255); $__astroPHP_M[$t214 + 2] = chr(($t215 >> 16) & 255); $__astroPHP_M[$t214 + 3] = chr(($t215 >> 24) & 255);
$t216 = (($l6 + 5) & 0xFFFFFFFF); $t217 = 0; if ($t216 < 0 || $t216 + 1 > $__astroPHP_N) __oob($t216);
$__astroPHP_M[$t216] = chr($t217 & 255);
$l7 = ($l10 + 4294967280) & 0xFFFFFFFF;
$l10 = $l7;
$l6 = ($l6 + 16) & 0xFFFFFFFF;
$t218 = $l7;
if ($t218) { continue 1; }
break;
}
$t219 = $l1 + 200; $t220 = $l14; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$__astroPHP_M[$t219] = chr($t220 & 255); $__astroPHP_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroPHP_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroPHP_M[$t219 + 3] = chr(($t220 >> 24) & 255);
} while (false);
$t221 = $l1 + 288; $t222 = $l16; if ($t221 < 0 || $t221 + 8 > $__astroPHP_N) __oob($t221);
__st64($__astroPHP_M, $t221, $t222);
$t223 = $l1 + 72; $t224 = 0; if ($t223 < 0 || $t223 + 8 > $__astroPHP_N) __oob($t223);
__st64($__astroPHP_M, $t223, $t224);
$t225 = $l1 + 64; $t226 = 0; if ($t225 < 0 || $t225 + 8 > $__astroPHP_N) __oob($t225);
__st64($__astroPHP_M, $t225, $t226);
$t227 = $l1 + 548; $t228 = $l13; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$__astroPHP_M[$t227] = chr($t228 & 255); $__astroPHP_M[$t227 + 1] = chr(($t228 >> 8) & 255); $__astroPHP_M[$t227 + 2] = chr(($t228 >> 16) & 255); $__astroPHP_M[$t227 + 3] = chr(($t228 >> 24) & 255);
$t229 = $l1 + 204; $t230 = 0; if ($t229 < 0 || $t229 + 2 > $__astroPHP_N) __oob($t229);
$__astroPHP_M[$t229] = chr($t230 & 255); $__astroPHP_M[$t229 + 1] = chr(($t230 >> 8) & 255);
$t231 = $l1 + 296; $t232 = $l15; if ($t231 < 0 || $t231 + 8 > $__astroPHP_N) __oob($t231);
__st64($__astroPHP_M, $t231, $t232);
C151::f151(($l4 + 64) & 0xFFFFFFFF, $l1);
$t233 = $l4 + 64; if ($t233 < 0 || $t233 + 8 > $__astroPHP_N) __oob($t233);
$l15 = unpack('P', $__astroPHP_M, $t233)[1];
$t234 = $l4 + 72; if ($t234 < 0 || $t234 + 8 > $__astroPHP_N) __oob($t234);
$l16 = unpack('P', $__astroPHP_M, $t234)[1];
$t235 = $l1 + 296; $t236 = $l16; if ($t235 < 0 || $t235 + 8 > $__astroPHP_N) __oob($t235);
__st64($__astroPHP_M, $t235, $t236);
$t237 = $l1 + 288; $t238 = $l15; if ($t237 < 0 || $t237 + 8 > $__astroPHP_N) __oob($t237);
__st64($__astroPHP_M, $t237, $t238);
do {
$t239 = (((((($l16 & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t239) { break 1; }
$t240 = $l1 + 298; if ($t240 < 0 || $t240 + 1 > $__astroPHP_N) __oob($t240);
$t241 = (((ord($__astroPHP_M[$t240])) & 1) === 0);
if ($t241) { break 1; }
C150::f150($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t242 = $l1 + 292; if ($t242 < 0 || $t242 + 4 > $__astroPHP_N) __oob($t242);
$t243 = $l1 + 548; $t244 = unpack('V', $__astroPHP_M, $t242)[1]; if ($t243 < 0 || $t243 + 4 > $__astroPHP_N) __oob($t243);
$__astroPHP_M[$t243] = chr($t244 & 255); $__astroPHP_M[$t243 + 1] = chr(($t244 >> 8) & 255); $__astroPHP_M[$t243 + 2] = chr(($t244 >> 16) & 255); $__astroPHP_M[$t243 + 3] = chr(($t244 >> 24) & 255);
C151::f151(($l4 + 64) & 0xFFFFFFFF, $l1);
$t245 = $l4 + 64; if ($t245 < 0 || $t245 + 8 > $__astroPHP_N) __oob($t245);
$l15 = unpack('P', $__astroPHP_M, $t245)[1];
$t246 = $l4 + 72; if ($t246 < 0 || $t246 + 8 > $__astroPHP_N) __oob($t246);
$l16 = unpack('P', $__astroPHP_M, $t246)[1];
$t247 = $l1 + 296; $t248 = $l16; if ($t247 < 0 || $t247 + 8 > $__astroPHP_N) __oob($t247);
__st64($__astroPHP_M, $t247, $t248);
$t249 = $l1 + 288; $t250 = $l15; if ($t249 < 0 || $t249 + 8 > $__astroPHP_N) __oob($t249);
__st64($__astroPHP_M, $t249, $t250);
do {
$t251 = (((((($l16 & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t251) { break 1; }
$t252 = $l1 + 298; if ($t252 < 0 || $t252 + 1 > $__astroPHP_N) __oob($t252);
$t253 = (((ord($__astroPHP_M[$t252])) & 1) === 0);
if ($t253) { break 1; }
C150::f150($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
} while (false);
$t254 = $l1 + 292; if ($t254 < 0 || $t254 + 4 > $__astroPHP_N) __oob($t254);
$t255 = $l1 + 548; $t256 = unpack('V', $__astroPHP_M, $t254)[1]; if ($t255 < 0 || $t255 + 4 > $__astroPHP_N) __oob($t255);
$__astroPHP_M[$t255] = chr($t256 & 255); $__astroPHP_M[$t255 + 1] = chr(($t256 >> 8) & 255); $__astroPHP_M[$t255 + 2] = chr(($t256 >> 16) & 255); $__astroPHP_M[$t255 + 3] = chr(($t256 >> 24) & 255);
C151::f151(($l4 + 64) & 0xFFFFFFFF, $l1);
$t257 = $l4 + 64; if ($t257 < 0 || $t257 + 8 > $__astroPHP_N) __oob($t257);
$l15 = unpack('P', $__astroPHP_M, $t257)[1];
$t258 = $l4 + 72; if ($t258 < 0 || $t258 + 8 > $__astroPHP_N) __oob($t258);
$l16 = unpack('P', $__astroPHP_M, $t258)[1];
$t259 = $l1 + 296; $t260 = $l16; if ($t259 < 0 || $t259 + 8 > $__astroPHP_N) __oob($t259);
__st64($__astroPHP_M, $t259, $t260);
$t261 = $l1 + 288; $t262 = $l15; if ($t261 < 0 || $t261 + 8 > $__astroPHP_N) __oob($t261);
__st64($__astroPHP_M, $t261, $t262);
do {
do {
$t263 = (((($l16 & 0xFFFFFFFF)) & 255) === 130);
if ($t263) { break 1; }
$l6 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
break 2;
} while (false);
$t264 = $l1 + 292; if ($t264 < 0 || $t264 + 4 > $__astroPHP_N) __oob($t264);
$t265 = $l1 + 548; $t266 = unpack('V', $__astroPHP_M, $t264)[1]; if ($t265 < 0 || $t265 + 4 > $__astroPHP_N) __oob($t265);
$__astroPHP_M[$t265] = chr($t266 & 255); $__astroPHP_M[$t265 + 1] = chr(($t266 >> 8) & 255); $__astroPHP_M[$t265 + 2] = chr(($t266 >> 16) & 255); $__astroPHP_M[$t265 + 3] = chr(($t266 >> 24) & 255);
C151::f151(($l4 + 64) & 0xFFFFFFFF, $l1);
$t267 = $l4 + 64; if ($t267 < 0 || $t267 + 8 > $__astroPHP_N) __oob($t267);
$l15 = unpack('P', $__astroPHP_M, $t267)[1];
$t268 = $l4 + 72; if ($t268 < 0 || $t268 + 8 > $__astroPHP_N) __oob($t268);
$t269 = $l1 + 296; $t270 = unpack('P', $__astroPHP_M, $t268)[1]; if ($t269 < 0 || $t269 + 8 > $__astroPHP_N) __oob($t269);
__st64($__astroPHP_M, $t269, $t270);
$t271 = $l1 + 288; $t272 = $l15; if ($t271 < 0 || $t271 + 8 > $__astroPHP_N) __oob($t271);
__st64($__astroPHP_M, $t271, $t272);
$t273 = $l1 + 548; if ($t273 < 0 || $t273 + 4 > $__astroPHP_N) __oob($t273);
$l6 = unpack('V', $__astroPHP_M, $t273)[1];
} while (false);
$t274 = $l1 + 48; if ($t274 < 0 || $t274 + 4 > $__astroPHP_N) __oob($t274);
$l13 = $l6;
$t275 = $l1 + 56; $t276 = ((unpack('V', $__astroPHP_M, $t274)[1]) + $l13) & 0xFFFFFFFF; if ($t275 < 0 || $t275 + 4 > $__astroPHP_N) __oob($t275);
$__astroPHP_M[$t275] = chr($t276 & 255); $__astroPHP_M[$t275 + 1] = chr(($t276 >> 8) & 255); $__astroPHP_M[$t275 + 2] = chr(($t276 >> 16) & 255); $__astroPHP_M[$t275 + 3] = chr(($t276 >> 24) & 255);
do {
do {
$t277 = $l3;
if ($t277) { break 1; }
C151::f151(($l4 + 64) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
$t278 = $l1 + 64; $t279 = $l13; if ($t278 < 0 || $t278 + 4 > $__astroPHP_N) __oob($t278);
$__astroPHP_M[$t278] = chr($t279 & 255); $__astroPHP_M[$t278 + 1] = chr(($t279 >> 8) & 255); $__astroPHP_M[$t278 + 2] = chr(($t279 >> 16) & 255); $__astroPHP_M[$t278 + 3] = chr(($t279 >> 24) & 255);
$t280 = C461::f461($l1);
$l6 = $t280;
$t281 = $l1 + 208; $t282 = $l6; if ($t281 < 0 || $t281 + 1 > $__astroPHP_N) __oob($t281);
$__astroPHP_M[$t281] = chr($t282 & 255);
$t283 = $l1 + 72; if ($t283 < 0 || $t283 + 8 > $__astroPHP_N) __oob($t283);
$l15 = ((unpack('P', $__astroPHP_M, $t283)[1]) & -256) | ($l6 & 255);
$t284 = $l1 + 72; $t285 = $l15; if ($t284 < 0 || $t284 + 8 > $__astroPHP_N) __oob($t284);
__st64($__astroPHP_M, $t284, $t285);
$t286 = $l1 + 56; if ($t286 < 0 || $t286 + 4 > $__astroPHP_N) __oob($t286);
$t287 = $l1 + 48; if ($t287 < 0 || $t287 + 4 > $__astroPHP_N) __oob($t287);
$t288 = $l1 + 64; if ($t288 < 0 || $t288 + 8 > $__astroPHP_N) __oob($t288);
$l17 = unpack('P', $__astroPHP_M, $t288)[1];
$l16 = (((((unpack('V', $__astroPHP_M, $t286)[1]) - (unpack('V', $__astroPHP_M, $t287)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l17 & 4294967295);
$t289 = $l1 + 64; $t290 = $l16; if ($t289 < 0 || $t289 + 8 > $__astroPHP_N) __oob($t289);
__st64($__astroPHP_M, $t289, $t290);
$t291 = $l4 + 72; $t292 = $l15; if ($t291 < 0 || $t291 + 8 > $__astroPHP_N) __oob($t291);
__st64($__astroPHP_M, $t291, $t292);
$t293 = $l4 + 64; $t294 = $l16; if ($t293 < 0 || $t293 + 8 > $__astroPHP_N) __oob($t293);
__st64($__astroPHP_M, $t293, $t294);
do {
$t295 = $l1 + 200; if ($t295 < 0 || $t295 + 4 > $__astroPHP_N) __oob($t295);
$l6 = unpack('V', $__astroPHP_M, $t295)[1];
$t296 = $l1 + 184; if ($t296 < 0 || $t296 + 4 > $__astroPHP_N) __oob($t296);
$l3 = unpack('V', $__astroPHP_M, $t296)[1];
$t297 = ($l6 >= $l3);
if ($t297) { break 1; }
$l8 = ($l17 & 0xFFFFFFFF);
$l6 = ($l6 << (4 & 31)) & 0xFFFFFFFF;
$l10 = ((($l3 << (4 & 31)) & 0xFFFFFFFF) - $l6) & 0xFFFFFFFF;
$t298 = $l1 + 180; if ($t298 < 0 || $t298 + 4 > $__astroPHP_N) __oob($t298);
$l6 = ((($l6 + (unpack('V', $__astroPHP_M, $t298)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$t299 = $l6; $t300 = $l8; if ($t299 < 0 || $t299 + 4 > $__astroPHP_N) __oob($t299);
$__astroPHP_M[$t299] = chr($t300 & 255); $__astroPHP_M[$t299 + 1] = chr(($t300 >> 8) & 255); $__astroPHP_M[$t299 + 2] = chr(($t300 >> 16) & 255); $__astroPHP_M[$t299 + 3] = chr(($t300 >> 24) & 255);
$t301 = (($l6 + 5) & 0xFFFFFFFF); $t302 = 0; if ($t301 < 0 || $t301 + 1 > $__astroPHP_N) __oob($t301);
$__astroPHP_M[$t301] = chr($t302 & 255);
$l7 = ($l10 + 4294967280) & 0xFFFFFFFF;
$l10 = $l7;
$l6 = ($l6 + 16) & 0xFFFFFFFF;
$t303 = $l7;
if ($t303) { continue 1; }
break;
}
$t304 = $l1 + 200; $t305 = $l3; if ($t304 < 0 || $t304 + 4 > $__astroPHP_N) __oob($t304);
$__astroPHP_M[$t304] = chr($t305 & 255); $__astroPHP_M[$t304 + 1] = chr(($t305 >> 8) & 255); $__astroPHP_M[$t304 + 2] = chr(($t305 >> 16) & 255); $__astroPHP_M[$t304 + 3] = chr(($t305 >> 24) & 255);
} while (false);
$t306 = $l1 + 72; $t307 = 0; if ($t306 < 0 || $t306 + 8 > $__astroPHP_N) __oob($t306);
__st64($__astroPHP_M, $t306, $t307);
$t308 = $l1 + 64; $t309 = 0; if ($t308 < 0 || $t308 + 8 > $__astroPHP_N) __oob($t308);
__st64($__astroPHP_M, $t308, $t309);
$t310 = $l1 + 204; $t311 = 0; if ($t310 < 0 || $t310 + 2 > $__astroPHP_N) __oob($t310);
$__astroPHP_M[$t310] = chr($t311 & 255); $__astroPHP_M[$t310 + 1] = chr(($t311 >> 8) & 255);
} while (false);
$t312 = $l4 + 72; if ($t312 < 0 || $t312 + 8 > $__astroPHP_N) __oob($t312);
$t313 = $l1 + 296; $t314 = unpack('P', $__astroPHP_M, $t312)[1]; if ($t313 < 0 || $t313 + 8 > $__astroPHP_N) __oob($t313);
__st64($__astroPHP_M, $t313, $t314);
$t315 = $l4 + 64; if ($t315 < 0 || $t315 + 8 > $__astroPHP_N) __oob($t315);
$t316 = $l1 + 288; $t317 = unpack('P', $__astroPHP_M, $t315)[1]; if ($t316 < 0 || $t316 + 8 > $__astroPHP_N) __oob($t316);
__st64($__astroPHP_M, $t316, $t317);
do {
$t318 = $l5;
if ($t318) { break 1; }
$t319 = $l1 + 540; if ($t319 < 0 || $t319 + 4 > $__astroPHP_N) __oob($t319);
$l8 = unpack('V', $__astroPHP_M, $t319)[1];
do {
do {
$t320 = $l1 + 544; if ($t320 < 0 || $t320 + 4 > $__astroPHP_N) __oob($t320);
$l10 = unpack('V', $__astroPHP_M, $t320)[1];
$t321 = $l10 + 8; if ($t321 < 0 || $t321 + 4 > $__astroPHP_N) __oob($t321);
$l7 = unpack('V', $__astroPHP_M, $t321)[1];
$t322 = $l7 + 16; if ($t322 < 0 || $t322 + 4 > $__astroPHP_N) __oob($t322);
$l5 = unpack('V', $__astroPHP_M, $t322)[1];
$t323 = ($l5 >= 104);
if ($t323) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l5 = (($l5 + 4294967192) & 0xFFFFFFFF) & 4294967292;
$t324 = $l7; if ($t324 < 0 || $t324 + 4 > $__astroPHP_N) __oob($t324);
$t325 = ($l5 < (unpack('V', $__astroPHP_M, $t324)[1]));
if ($t325) { break 1; }
$t326 = $l7 + 16; $t327 = $l5; if ($t326 < 0 || $t326 + 4 > $__astroPHP_N) __oob($t326);
$__astroPHP_M[$t326] = chr($t327 & 255); $__astroPHP_M[$t326 + 1] = chr(($t327 >> 8) & 255); $__astroPHP_M[$t326 + 2] = chr(($t327 >> 16) & 255); $__astroPHP_M[$t326 + 3] = chr(($t327 >> 24) & 255);
$l6 = $l5;
} while (false);
$l7 = $l6;
$l6 = $l7;
do {
$t328 = $l7;
if ($t328) { break 1; }
$t329 = C1786::f1786($l10, 4, 104);
$l6 = $t329;
} while (false);
$l6 = $l6;
$t330 = ($l6 === 0);
if ($t330) { break 9; }
$t331 = $l6 + 100; $t332 = $l8; if ($t331 < 0 || $t331 + 4 > $__astroPHP_N) __oob($t331);
$__astroPHP_M[$t331] = chr($t332 & 255); $__astroPHP_M[$t331 + 1] = chr(($t332 >> 8) & 255); $__astroPHP_M[$t331 + 2] = chr(($t332 >> 16) & 255); $__astroPHP_M[$t331 + 3] = chr(($t332 >> 24) & 255);
$t333 = $l6 + 92; $t334 = 4294967295; if ($t333 < 0 || $t333 + 8 > $__astroPHP_N) __oob($t333);
__st64($__astroPHP_M, $t333, $t334);
$t335 = $l6 + 88; $t336 = $l10; if ($t335 < 0 || $t335 + 4 > $__astroPHP_N) __oob($t335);
$__astroPHP_M[$t335] = chr($t336 & 255); $__astroPHP_M[$t335 + 1] = chr(($t336 >> 8) & 255); $__astroPHP_M[$t335 + 2] = chr(($t336 >> 16) & 255); $__astroPHP_M[$t335 + 3] = chr(($t336 >> 24) & 255);
$t337 = $l6 + 84; $t338 = 0; if ($t337 < 0 || $t337 + 4 > $__astroPHP_N) __oob($t337);
$__astroPHP_M[$t337] = chr($t338 & 255); $__astroPHP_M[$t337 + 1] = chr(($t338 >> 8) & 255); $__astroPHP_M[$t337 + 2] = chr(($t338 >> 16) & 255); $__astroPHP_M[$t337 + 3] = chr(($t338 >> 24) & 255);
$t339 = $l6 + 76; $t340 = 4; if ($t339 < 0 || $t339 + 8 > $__astroPHP_N) __oob($t339);
__st64($__astroPHP_M, $t339, $t340);
$t341 = $l6 + 72; $t342 = $l10; if ($t341 < 0 || $t341 + 4 > $__astroPHP_N) __oob($t341);
$__astroPHP_M[$t341] = chr($t342 & 255); $__astroPHP_M[$t341 + 1] = chr(($t342 >> 8) & 255); $__astroPHP_M[$t341 + 2] = chr(($t342 >> 16) & 255); $__astroPHP_M[$t341 + 3] = chr(($t342 >> 24) & 255);
$t343 = $l6 + 68; $t344 = 0; if ($t343 < 0 || $t343 + 4 > $__astroPHP_N) __oob($t343);
$__astroPHP_M[$t343] = chr($t344 & 255); $__astroPHP_M[$t343 + 1] = chr(($t344 >> 8) & 255); $__astroPHP_M[$t343 + 2] = chr(($t344 >> 16) & 255); $__astroPHP_M[$t343 + 3] = chr(($t344 >> 24) & 255);
$t345 = $l6 + 60; $t346 = 4; if ($t345 < 0 || $t345 + 8 > $__astroPHP_N) __oob($t345);
__st64($__astroPHP_M, $t345, $t346);
$t347 = $l6 + 48; $t348 = 0; if ($t347 < 0 || $t347 + 4 > $__astroPHP_N) __oob($t347);
$__astroPHP_M[$t347] = chr($t348 & 255); $__astroPHP_M[$t347 + 1] = chr(($t348 >> 8) & 255); $__astroPHP_M[$t347 + 2] = chr(($t348 >> 16) & 255); $__astroPHP_M[$t347 + 3] = chr(($t348 >> 24) & 255);
$t349 = $l6 + 36; $t350 = $l10; if ($t349 < 0 || $t349 + 4 > $__astroPHP_N) __oob($t349);
$__astroPHP_M[$t349] = chr($t350 & 255); $__astroPHP_M[$t349 + 1] = chr(($t350 >> 8) & 255); $__astroPHP_M[$t349 + 2] = chr(($t350 >> 16) & 255); $__astroPHP_M[$t349 + 3] = chr(($t350 >> 24) & 255);
$t351 = $l6 + 32; $t352 = 0; if ($t351 < 0 || $t351 + 4 > $__astroPHP_N) __oob($t351);
$__astroPHP_M[$t351] = chr($t352 & 255); $__astroPHP_M[$t351 + 1] = chr(($t352 >> 8) & 255); $__astroPHP_M[$t351 + 2] = chr(($t352 >> 16) & 255); $__astroPHP_M[$t351 + 3] = chr(($t352 >> 24) & 255);
$t353 = $l6 + 24; $t354 = 4; if ($t353 < 0 || $t353 + 8 > $__astroPHP_N) __oob($t353);
__st64($__astroPHP_M, $t353, $t354);
$t355 = $l6 + 16; $t356 = 1; if ($t355 < 0 || $t355 + 8 > $__astroPHP_N) __oob($t355);
__st64($__astroPHP_M, $t355, $t356);
$t357 = $l6 + 12; $t358 = $l9; if ($t357 < 0 || $t357 + 4 > $__astroPHP_N) __oob($t357);
$__astroPHP_M[$t357] = chr($t358 & 255); $__astroPHP_M[$t357 + 1] = chr(($t358 >> 8) & 255); $__astroPHP_M[$t357 + 2] = chr(($t358 >> 16) & 255); $__astroPHP_M[$t357 + 3] = chr(($t358 >> 24) & 255);
$t359 = $l6 + 8; $t360 = $l11; if ($t359 < 0 || $t359 + 4 > $__astroPHP_N) __oob($t359);
$__astroPHP_M[$t359] = chr($t360 & 255); $__astroPHP_M[$t359 + 1] = chr(($t360 >> 8) & 255); $__astroPHP_M[$t359 + 2] = chr(($t360 >> 16) & 255); $__astroPHP_M[$t359 + 3] = chr(($t360 >> 24) & 255);
$t361 = $l6 + 4; $t362 = $l13; if ($t361 < 0 || $t361 + 4 > $__astroPHP_N) __oob($t361);
$__astroPHP_M[$t361] = chr($t362 & 255); $__astroPHP_M[$t361 + 1] = chr(($t362 >> 8) & 255); $__astroPHP_M[$t361 + 2] = chr(($t362 >> 16) & 255); $__astroPHP_M[$t361 + 3] = chr(($t362 >> 24) & 255);
$t363 = $l6; $t364 = $l2; if ($t363 < 0 || $t363 + 4 > $__astroPHP_N) __oob($t363);
$__astroPHP_M[$t363] = chr($t364 & 255); $__astroPHP_M[$t363 + 1] = chr(($t364 >> 8) & 255); $__astroPHP_M[$t363 + 2] = chr(($t364 >> 16) & 255); $__astroPHP_M[$t363 + 3] = chr(($t364 >> 24) & 255);
do {
do {
$t365 = $l1 + 544; if ($t365 < 0 || $t365 + 4 > $__astroPHP_N) __oob($t365);
$l5 = unpack('V', $__astroPHP_M, $t365)[1];
$t366 = $l5 + 8; if ($t366 < 0 || $t366 + 4 > $__astroPHP_N) __oob($t366);
$l7 = unpack('V', $__astroPHP_M, $t366)[1];
$t367 = $l7 + 16; if ($t367 < 0 || $t367 + 4 > $__astroPHP_N) __oob($t367);
$l8 = unpack('V', $__astroPHP_M, $t367)[1];
$t368 = ($l8 >= 20);
if ($t368) { break 1; }
$l10 = 0;
break 2;
} while (false);
$l10 = 0;
$l8 = (($l8 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t369 = $l7; if ($t369 < 0 || $t369 + 4 > $__astroPHP_N) __oob($t369);
$t370 = ($l8 < (unpack('V', $__astroPHP_M, $t369)[1]));
if ($t370) { break 1; }
$t371 = $l7 + 16; $t372 = $l8; if ($t371 < 0 || $t371 + 4 > $__astroPHP_N) __oob($t371);
$__astroPHP_M[$t371] = chr($t372 & 255); $__astroPHP_M[$t371 + 1] = chr(($t372 >> 8) & 255); $__astroPHP_M[$t371 + 2] = chr(($t372 >> 16) & 255); $__astroPHP_M[$t371 + 3] = chr(($t372 >> 24) & 255);
$l10 = $l8;
} while (false);
$l7 = $l10;
$l10 = $l7;
do {
$t373 = $l7;
if ($t373) { break 1; }
$t374 = C1786::f1786($l5, 4, 20);
$l10 = $t374;
} while (false);
$l7 = $l10;
$t375 = ($l7 === 0);
if ($t375) { break 9; }
$t376 = $l7 + 12; $t377 = -4294967290; if ($t376 < 0 || $t376 + 8 > $__astroPHP_N) __oob($t376);
__st64($__astroPHP_M, $t376, $t377);
$t378 = $l7 + 8; $t379 = 1079780; if ($t378 < 0 || $t378 + 4 > $__astroPHP_N) __oob($t378);
$__astroPHP_M[$t378] = chr($t379 & 255); $__astroPHP_M[$t378 + 1] = chr(($t379 >> 8) & 255); $__astroPHP_M[$t378 + 2] = chr(($t379 >> 16) & 255); $__astroPHP_M[$t378 + 3] = chr(($t379 >> 24) & 255);
$t380 = $l7 + 4; $t381 = ($l2 + 7) & 0xFFFFFFFF; if ($t380 < 0 || $t380 + 4 > $__astroPHP_N) __oob($t380);
$__astroPHP_M[$t380] = chr($t381 & 255); $__astroPHP_M[$t380 + 1] = chr(($t381 >> 8) & 255); $__astroPHP_M[$t380 + 2] = chr(($t381 >> 16) & 255); $__astroPHP_M[$t380 + 3] = chr(($t381 >> 24) & 255);
$t382 = $l7; $t383 = ($l2 + 1) & 0xFFFFFFFF; if ($t382 < 0 || $t382 + 4 > $__astroPHP_N) __oob($t382);
$__astroPHP_M[$t382] = chr($t383 & 255); $__astroPHP_M[$t382 + 1] = chr(($t383 >> 8) & 255); $__astroPHP_M[$t382 + 2] = chr(($t383 >> 16) & 255); $__astroPHP_M[$t382 + 3] = chr(($t383 >> 24) & 255);
$t384 = $l1 + 544; if ($t384 < 0 || $t384 + 4 > $__astroPHP_N) __oob($t384);
$l8 = unpack('V', $__astroPHP_M, $t384)[1];
$t385 = $l4 + 44; if ($t385 < 0 || $t385 + 8 > $__astroPHP_N) __oob($t385);
$t386 = $l4 + 72; $t387 = unpack('P', $__astroPHP_M, $t385)[1]; if ($t386 < 0 || $t386 + 8 > $__astroPHP_N) __oob($t386);
__st64($__astroPHP_M, $t386, $t387);
$t388 = $l4 + 36; if ($t388 < 0 || $t388 + 8 > $__astroPHP_N) __oob($t388);
$t389 = $l4 + 64; $t390 = unpack('P', $__astroPHP_M, $t388)[1]; if ($t389 < 0 || $t389 + 8 > $__astroPHP_N) __oob($t389);
__st64($__astroPHP_M, $t389, $t390);
do {
do {
$t391 = $l8 + 8; if ($t391 < 0 || $t391 + 4 > $__astroPHP_N) __oob($t391);
$l5 = unpack('V', $__astroPHP_M, $t391)[1];
$t392 = $l5 + 16; if ($t392 < 0 || $t392 + 4 > $__astroPHP_N) __oob($t392);
$l3 = unpack('V', $__astroPHP_M, $t392)[1];
$t393 = ($l3 >= 40);
if ($t393) { break 1; }
$l10 = 0;
break 2;
} while (false);
$l10 = 0;
$l3 = (($l3 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t394 = $l5; if ($t394 < 0 || $t394 + 4 > $__astroPHP_N) __oob($t394);
$t395 = ($l3 < (unpack('V', $__astroPHP_M, $t394)[1]));
if ($t395) { break 1; }
$t396 = $l5 + 16; $t397 = $l3; if ($t396 < 0 || $t396 + 4 > $__astroPHP_N) __oob($t396);
$__astroPHP_M[$t396] = chr($t397 & 255); $__astroPHP_M[$t396 + 1] = chr(($t397 >> 8) & 255); $__astroPHP_M[$t396 + 2] = chr(($t397 >> 16) & 255); $__astroPHP_M[$t396 + 3] = chr(($t397 >> 24) & 255);
$l10 = $l3;
} while (false);
$l5 = $l10;
$l10 = $l5;
do {
$t398 = $l5;
if ($t398) { break 1; }
$t399 = C1786::f1786($l8, 4, 40);
$l10 = $t399;
} while (false);
$l10 = $l10;
$t400 = ($l10 === 0);
if ($t400) { break 9; }
$t401 = $l10 + 4; $t402 = $l11; if ($t401 < 0 || $t401 + 4 > $__astroPHP_N) __oob($t401);
$__astroPHP_M[$t401] = chr($t402 & 255); $__astroPHP_M[$t401 + 1] = chr(($t402 >> 8) & 255); $__astroPHP_M[$t401 + 2] = chr(($t402 >> 16) & 255); $__astroPHP_M[$t401 + 3] = chr(($t402 >> 24) & 255);
$t403 = $l10; $t404 = $l2; if ($t403 < 0 || $t403 + 4 > $__astroPHP_N) __oob($t403);
$__astroPHP_M[$t403] = chr($t404 & 255); $__astroPHP_M[$t403 + 1] = chr(($t404 >> 8) & 255); $__astroPHP_M[$t403 + 2] = chr(($t404 >> 16) & 255); $__astroPHP_M[$t403 + 3] = chr(($t404 >> 24) & 255);
$t405 = $l10 + 12; $t406 = $l7; if ($t405 < 0 || $t405 + 4 > $__astroPHP_N) __oob($t405);
$__astroPHP_M[$t405] = chr($t406 & 255); $__astroPHP_M[$t405 + 1] = chr(($t406 >> 8) & 255); $__astroPHP_M[$t405 + 2] = chr(($t406 >> 16) & 255); $__astroPHP_M[$t405 + 3] = chr(($t406 >> 24) & 255);
$t407 = $l10 + 8; $t408 = 0; if ($t407 < 0 || $t407 + 1 > $__astroPHP_N) __oob($t407);
$__astroPHP_M[$t407] = chr($t408 & 255);
$t409 = $l10 + 16; $t410 = 0; if ($t409 < 0 || $t409 + 4 > $__astroPHP_N) __oob($t409);
$__astroPHP_M[$t409] = chr($t410 & 255); $__astroPHP_M[$t409 + 1] = chr(($t410 >> 8) & 255); $__astroPHP_M[$t409 + 2] = chr(($t410 >> 16) & 255); $__astroPHP_M[$t409 + 3] = chr(($t410 >> 24) & 255);
$t411 = $l10 + 36; $t412 = 4294967295; if ($t411 < 0 || $t411 + 4 > $__astroPHP_N) __oob($t411);
$__astroPHP_M[$t411] = chr($t412 & 255); $__astroPHP_M[$t411 + 1] = chr(($t412 >> 8) & 255); $__astroPHP_M[$t411 + 2] = chr(($t412 >> 16) & 255); $__astroPHP_M[$t411 + 3] = chr(($t412 >> 24) & 255);
$t413 = $l4 + 64; if ($t413 < 0 || $t413 + 8 > $__astroPHP_N) __oob($t413);
$t414 = $l10 + 20; $t415 = unpack('P', $__astroPHP_M, $t413)[1]; if ($t414 < 0 || $t414 + 8 > $__astroPHP_N) __oob($t414);
__st64($__astroPHP_M, $t414, $t415);
$t416 = $l4 + 72; if ($t416 < 0 || $t416 + 8 > $__astroPHP_N) __oob($t416);
$t417 = $l10 + 28; $t418 = unpack('P', $__astroPHP_M, $t416)[1]; if ($t417 < 0 || $t417 + 8 > $__astroPHP_N) __oob($t417);
__st64($__astroPHP_M, $t417, $t418);
do {
do {
$t419 = $l1 + 544; if ($t419 < 0 || $t419 + 4 > $__astroPHP_N) __oob($t419);
$l5 = unpack('V', $__astroPHP_M, $t419)[1];
$t420 = $l5 + 8; if ($t420 < 0 || $t420 + 4 > $__astroPHP_N) __oob($t420);
$l11 = unpack('V', $__astroPHP_M, $t420)[1];
$t421 = $l11 + 16; if ($t421 < 0 || $t421 + 4 > $__astroPHP_N) __oob($t421);
$l8 = unpack('V', $__astroPHP_M, $t421)[1];
$t422 = ($l8 >= 20);
if ($t422) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$l8 = (($l8 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t423 = $l11; if ($t423 < 0 || $t423 + 4 > $__astroPHP_N) __oob($t423);
$t424 = ($l8 < (unpack('V', $__astroPHP_M, $t423)[1]));
if ($t424) { break 1; }
$t425 = $l11 + 16; $t426 = $l8; if ($t425 < 0 || $t425 + 4 > $__astroPHP_N) __oob($t425);
$__astroPHP_M[$t425] = chr($t426 & 255); $__astroPHP_M[$t425 + 1] = chr(($t426 >> 8) & 255); $__astroPHP_M[$t425 + 2] = chr(($t426 >> 16) & 255); $__astroPHP_M[$t425 + 3] = chr(($t426 >> 24) & 255);
$l7 = $l8;
} while (false);
$l11 = $l7;
$l7 = $l11;
do {
$t427 = $l11;
if ($t427) { break 1; }
$t428 = C1786::f1786($l5, 4, 20);
$l7 = $t428;
} while (false);
$l7 = $l7;
$t429 = ($l7 === 0);
if ($t429) { break 9; }
$t430 = $l7 + 12; $t431 = -4294967290; if ($t430 < 0 || $t430 + 8 > $__astroPHP_N) __oob($t430);
__st64($__astroPHP_M, $t430, $t431);
$t432 = $l7 + 8; $t433 = 1079780; if ($t432 < 0 || $t432 + 4 > $__astroPHP_N) __oob($t432);
$__astroPHP_M[$t432] = chr($t433 & 255); $__astroPHP_M[$t432 + 1] = chr(($t433 >> 8) & 255); $__astroPHP_M[$t432 + 2] = chr(($t433 >> 16) & 255); $__astroPHP_M[$t432 + 3] = chr(($t433 >> 24) & 255);
$t434 = $l7 + 4; $t435 = ($l13 + 4294967295) & 0xFFFFFFFF; if ($t434 < 0 || $t434 + 4 > $__astroPHP_N) __oob($t434);
$__astroPHP_M[$t434] = chr($t435 & 255); $__astroPHP_M[$t434 + 1] = chr(($t435 >> 8) & 255); $__astroPHP_M[$t434 + 2] = chr(($t435 >> 16) & 255); $__astroPHP_M[$t434 + 3] = chr(($t435 >> 24) & 255);
$t436 = $l7; $t437 = ($l9 + 2) & 0xFFFFFFFF; if ($t436 < 0 || $t436 + 4 > $__astroPHP_N) __oob($t436);
$__astroPHP_M[$t436] = chr($t437 & 255); $__astroPHP_M[$t436 + 1] = chr(($t437 >> 8) & 255); $__astroPHP_M[$t436 + 2] = chr(($t437 >> 16) & 255); $__astroPHP_M[$t436 + 3] = chr(($t437 >> 24) & 255);
do {
do {
$t438 = $l1 + 544; if ($t438 < 0 || $t438 + 4 > $__astroPHP_N) __oob($t438);
$l3 = unpack('V', $__astroPHP_M, $t438)[1];
$t439 = $l3 + 8; if ($t439 < 0 || $t439 + 4 > $__astroPHP_N) __oob($t439);
$l8 = unpack('V', $__astroPHP_M, $t439)[1];
$t440 = $l8 + 16; if ($t440 < 0 || $t440 + 4 > $__astroPHP_N) __oob($t440);
$l5 = unpack('V', $__astroPHP_M, $t440)[1];
$t441 = ($l5 >= 20);
if ($t441) { break 1; }
$l11 = 0;
break 2;
} while (false);
$l11 = 0;
$l5 = (($l5 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t442 = $l8; if ($t442 < 0 || $t442 + 4 > $__astroPHP_N) __oob($t442);
$t443 = ($l5 < (unpack('V', $__astroPHP_M, $t442)[1]));
if ($t443) { break 1; }
$t444 = $l8 + 16; $t445 = $l5; if ($t444 < 0 || $t444 + 4 > $__astroPHP_N) __oob($t444);
$__astroPHP_M[$t444] = chr($t445 & 255); $__astroPHP_M[$t444 + 1] = chr(($t445 >> 8) & 255); $__astroPHP_M[$t444 + 2] = chr(($t445 >> 16) & 255); $__astroPHP_M[$t444 + 3] = chr(($t445 >> 24) & 255);
$l11 = $l5;
} while (false);
$l8 = $l11;
$l11 = $l8;
do {
$t446 = $l8;
if ($t446) { break 1; }
$t447 = C1786::f1786($l3, 4, 20);
$l11 = $t447;
} while (false);
$l5 = $l11;
$t448 = ($l5 === 0);
if ($t448) { break 9; }
$t449 = $l5 + 16; $t450 = 4294967295; if ($t449 < 0 || $t449 + 4 > $__astroPHP_N) __oob($t449);
$__astroPHP_M[$t449] = chr($t450 & 255); $__astroPHP_M[$t449 + 1] = chr(($t450 >> 8) & 255); $__astroPHP_M[$t449 + 2] = chr(($t450 >> 16) & 255); $__astroPHP_M[$t449 + 3] = chr(($t450 >> 24) & 255);
$t451 = $l5 + 12; $t452 = $l7; if ($t451 < 0 || $t451 + 4 > $__astroPHP_N) __oob($t451);
$__astroPHP_M[$t451] = chr($t452 & 255); $__astroPHP_M[$t451 + 1] = chr(($t452 >> 8) & 255); $__astroPHP_M[$t451 + 2] = chr(($t452 >> 16) & 255); $__astroPHP_M[$t451 + 3] = chr(($t452 >> 24) & 255);
$t453 = $l5 + 8; $t454 = 0; if ($t453 < 0 || $t453 + 1 > $__astroPHP_N) __oob($t453);
$__astroPHP_M[$t453] = chr($t454 & 255);
$t455 = $l5 + 4; $t456 = $l13; if ($t455 < 0 || $t455 + 4 > $__astroPHP_N) __oob($t455);
$__astroPHP_M[$t455] = chr($t456 & 255); $__astroPHP_M[$t455 + 1] = chr(($t456 >> 8) & 255); $__astroPHP_M[$t455 + 2] = chr(($t456 >> 16) & 255); $__astroPHP_M[$t455 + 3] = chr(($t456 >> 24) & 255);
$t457 = $l5; $t458 = $l9; if ($t457 < 0 || $t457 + 4 > $__astroPHP_N) __oob($t457);
$__astroPHP_M[$t457] = chr($t458 & 255); $__astroPHP_M[$t457 + 1] = chr(($t458 >> 8) & 255); $__astroPHP_M[$t457 + 2] = chr(($t458 >> 16) & 255); $__astroPHP_M[$t457 + 3] = chr(($t458 >> 24) & 255);
do {
do {
$t459 = $l1 + 544; if ($t459 < 0 || $t459 + 4 > $__astroPHP_N) __oob($t459);
$l8 = unpack('V', $__astroPHP_M, $t459)[1];
$t460 = $l8 + 8; if ($t460 < 0 || $t460 + 4 > $__astroPHP_N) __oob($t460);
$l7 = unpack('V', $__astroPHP_M, $t460)[1];
$t461 = $l7 + 16; if ($t461 < 0 || $t461 + 4 > $__astroPHP_N) __oob($t461);
$l11 = unpack('V', $__astroPHP_M, $t461)[1];
$t462 = ($l11 >= 8);
if ($t462) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l11 = (($l11 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t463 = $l7; if ($t463 < 0 || $t463 + 4 > $__astroPHP_N) __oob($t463);
$t464 = ($l11 < (unpack('V', $__astroPHP_M, $t463)[1]));
if ($t464) { break 1; }
$t465 = $l7 + 16; $t466 = $l11; if ($t465 < 0 || $t465 + 4 > $__astroPHP_N) __oob($t465);
$__astroPHP_M[$t465] = chr($t466 & 255); $__astroPHP_M[$t465 + 1] = chr(($t466 >> 8) & 255); $__astroPHP_M[$t465 + 2] = chr(($t466 >> 16) & 255); $__astroPHP_M[$t465 + 3] = chr(($t466 >> 24) & 255);
$l1 = $l11;
} while (false);
$l7 = $l1;
$l1 = $l7;
do {
$t467 = $l7;
if ($t467) { break 1; }
$t468 = C1786::f1786($l8, 4, 8);
$l1 = $t468;
} while (false);
$l11 = $l1;
$t469 = ($l11 === 0);
if ($t469) { break 9; }
$t470 = $l11 + 4; $t471 = $l6; if ($t470 < 0 || $t470 + 4 > $__astroPHP_N) __oob($t470);
$__astroPHP_M[$t470] = chr($t471 & 255); $__astroPHP_M[$t470 + 1] = chr(($t471 >> 8) & 255); $__astroPHP_M[$t470 + 2] = chr(($t471 >> 16) & 255); $__astroPHP_M[$t470 + 3] = chr(($t471 >> 24) & 255);
$t472 = $l11; $t473 = 5; if ($t472 < 0 || $t472 + 4 > $__astroPHP_N) __oob($t472);
$__astroPHP_M[$t472] = chr($t473 & 255); $__astroPHP_M[$t472 + 1] = chr(($t473 >> 8) & 255); $__astroPHP_M[$t472 + 2] = chr(($t473 >> 16) & 255); $__astroPHP_M[$t472 + 3] = chr(($t473 >> 24) & 255);
do {
do {
$t474 = $l8 + 8; if ($t474 < 0 || $t474 + 4 > $__astroPHP_N) __oob($t474);
$l6 = unpack('V', $__astroPHP_M, $t474)[1];
$t475 = $l6 + 16; if ($t475 < 0 || $t475 + 4 > $__astroPHP_N) __oob($t475);
$l7 = unpack('V', $__astroPHP_M, $t475)[1];
$t476 = ($l7 >= 36);
if ($t476) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l7 = (($l7 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t477 = $l6; if ($t477 < 0 || $t477 + 4 > $__astroPHP_N) __oob($t477);
$t478 = ($l7 < (unpack('V', $__astroPHP_M, $t477)[1]));
if ($t478) { break 1; }
$t479 = $l6 + 16; $t480 = $l7; if ($t479 < 0 || $t479 + 4 > $__astroPHP_N) __oob($t479);
$__astroPHP_M[$t479] = chr($t480 & 255); $__astroPHP_M[$t479 + 1] = chr(($t480 >> 8) & 255); $__astroPHP_M[$t479 + 2] = chr(($t480 >> 16) & 255); $__astroPHP_M[$t479 + 3] = chr(($t480 >> 24) & 255);
$l1 = $l7;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t481 = $l6;
if ($t481) { break 1; }
$t482 = C1786::f1786($l8, 4, 36);
$l1 = $t482;
} while (false);
$l1 = $l1;
$t483 = ($l1 === 0);
if ($t483) { break 9; }
$l1 = $l1;
$l7 = $l13;
$l6 = $l10;
$l10 = $l11;
$l11 = 1;
$l8 = $l8;
$l5 = $l5;
break 8;
} while (false);
do {
do {
$t484 = $l1 + 544; if ($t484 < 0 || $t484 + 4 > $__astroPHP_N) __oob($t484);
$l8 = unpack('V', $__astroPHP_M, $t484)[1];
$t485 = $l8 + 8; if ($t485 < 0 || $t485 + 4 > $__astroPHP_N) __oob($t485);
$l10 = unpack('V', $__astroPHP_M, $t485)[1];
$t486 = $l10 + 16; if ($t486 < 0 || $t486 + 4 > $__astroPHP_N) __oob($t486);
$l7 = unpack('V', $__astroPHP_M, $t486)[1];
$t487 = ($l7 >= 20);
if ($t487) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l7 = (($l7 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t488 = $l10; if ($t488 < 0 || $t488 + 4 > $__astroPHP_N) __oob($t488);
$t489 = ($l7 < (unpack('V', $__astroPHP_M, $t488)[1]));
if ($t489) { break 1; }
$t490 = $l10 + 16; $t491 = $l7; if ($t490 < 0 || $t490 + 4 > $__astroPHP_N) __oob($t490);
$__astroPHP_M[$t490] = chr($t491 & 255); $__astroPHP_M[$t490 + 1] = chr(($t491 >> 8) & 255); $__astroPHP_M[$t490 + 2] = chr(($t491 >> 16) & 255); $__astroPHP_M[$t490 + 3] = chr(($t491 >> 24) & 255);
$l6 = $l7;
} while (false);
$l10 = $l6;
$l6 = $l10;
do {
$t492 = $l10;
if ($t492) { break 1; }
$t493 = C1786::f1786($l8, 4, 20);
$l6 = $t493;
} while (false);
$l10 = $l6;
$t494 = ($l10 === 0);
if ($t494) { break 8; }
$t495 = $l10 + 12; $t496 = -4294967290; if ($t495 < 0 || $t495 + 8 > $__astroPHP_N) __oob($t495);
__st64($__astroPHP_M, $t495, $t496);
$t497 = $l10 + 8; $t498 = 1079780; if ($t497 < 0 || $t497 + 4 > $__astroPHP_N) __oob($t497);
$__astroPHP_M[$t497] = chr($t498 & 255); $__astroPHP_M[$t497 + 1] = chr(($t498 >> 8) & 255); $__astroPHP_M[$t497 + 2] = chr(($t498 >> 16) & 255); $__astroPHP_M[$t497 + 3] = chr(($t498 >> 24) & 255);
$t499 = $l10 + 4; $t500 = ($l2 + 7) & 0xFFFFFFFF; if ($t499 < 0 || $t499 + 4 > $__astroPHP_N) __oob($t499);
$__astroPHP_M[$t499] = chr($t500 & 255); $__astroPHP_M[$t499 + 1] = chr(($t500 >> 8) & 255); $__astroPHP_M[$t499 + 2] = chr(($t500 >> 16) & 255); $__astroPHP_M[$t499 + 3] = chr(($t500 >> 24) & 255);
$t501 = $l10; $t502 = ($l2 + 1) & 0xFFFFFFFF; if ($t501 < 0 || $t501 + 4 > $__astroPHP_N) __oob($t501);
$__astroPHP_M[$t501] = chr($t502 & 255); $__astroPHP_M[$t501 + 1] = chr(($t502 >> 8) & 255); $__astroPHP_M[$t501 + 2] = chr(($t502 >> 16) & 255); $__astroPHP_M[$t501 + 3] = chr(($t502 >> 24) & 255);
$t503 = $l1 + 544; if ($t503 < 0 || $t503 + 4 > $__astroPHP_N) __oob($t503);
$l7 = unpack('V', $__astroPHP_M, $t503)[1];
$t504 = $l4 + 44; if ($t504 < 0 || $t504 + 8 > $__astroPHP_N) __oob($t504);
$t505 = $l4 + 72; $t506 = unpack('P', $__astroPHP_M, $t504)[1]; if ($t505 < 0 || $t505 + 8 > $__astroPHP_N) __oob($t505);
__st64($__astroPHP_M, $t505, $t506);
$t507 = $l4 + 36; if ($t507 < 0 || $t507 + 8 > $__astroPHP_N) __oob($t507);
$t508 = $l4 + 64; $t509 = unpack('P', $__astroPHP_M, $t507)[1]; if ($t508 < 0 || $t508 + 8 > $__astroPHP_N) __oob($t508);
__st64($__astroPHP_M, $t508, $t509);
do {
do {
$t510 = $l7 + 8; if ($t510 < 0 || $t510 + 4 > $__astroPHP_N) __oob($t510);
$l8 = unpack('V', $__astroPHP_M, $t510)[1];
$t511 = $l8 + 16; if ($t511 < 0 || $t511 + 4 > $__astroPHP_N) __oob($t511);
$l5 = unpack('V', $__astroPHP_M, $t511)[1];
$t512 = ($l5 >= 40);
if ($t512) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l5 = (($l5 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t513 = $l8; if ($t513 < 0 || $t513 + 4 > $__astroPHP_N) __oob($t513);
$t514 = ($l5 < (unpack('V', $__astroPHP_M, $t513)[1]));
if ($t514) { break 1; }
$t515 = $l8 + 16; $t516 = $l5; if ($t515 < 0 || $t515 + 4 > $__astroPHP_N) __oob($t515);
$__astroPHP_M[$t515] = chr($t516 & 255); $__astroPHP_M[$t515 + 1] = chr(($t516 >> 8) & 255); $__astroPHP_M[$t515 + 2] = chr(($t516 >> 16) & 255); $__astroPHP_M[$t515 + 3] = chr(($t516 >> 24) & 255);
$l6 = $l5;
} while (false);
$l8 = $l6;
$l6 = $l8;
do {
$t517 = $l8;
if ($t517) { break 1; }
$t518 = C1786::f1786($l7, 4, 40);
$l6 = $t518;
} while (false);
$l6 = $l6;
$t519 = ($l6 === 0);
if ($t519) { break 8; }
$t520 = $l6 + 4; $t521 = $l11; if ($t520 < 0 || $t520 + 4 > $__astroPHP_N) __oob($t520);
$__astroPHP_M[$t520] = chr($t521 & 255); $__astroPHP_M[$t520 + 1] = chr(($t521 >> 8) & 255); $__astroPHP_M[$t520 + 2] = chr(($t521 >> 16) & 255); $__astroPHP_M[$t520 + 3] = chr(($t521 >> 24) & 255);
$t522 = $l6; $t523 = $l2; if ($t522 < 0 || $t522 + 4 > $__astroPHP_N) __oob($t522);
$__astroPHP_M[$t522] = chr($t523 & 255); $__astroPHP_M[$t522 + 1] = chr(($t523 >> 8) & 255); $__astroPHP_M[$t522 + 2] = chr(($t523 >> 16) & 255); $__astroPHP_M[$t522 + 3] = chr(($t523 >> 24) & 255);
$t524 = $l6 + 12; $t525 = $l10; if ($t524 < 0 || $t524 + 4 > $__astroPHP_N) __oob($t524);
$__astroPHP_M[$t524] = chr($t525 & 255); $__astroPHP_M[$t524 + 1] = chr(($t525 >> 8) & 255); $__astroPHP_M[$t524 + 2] = chr(($t525 >> 16) & 255); $__astroPHP_M[$t524 + 3] = chr(($t525 >> 24) & 255);
$t526 = $l6 + 8; $t527 = 0; if ($t526 < 0 || $t526 + 1 > $__astroPHP_N) __oob($t526);
$__astroPHP_M[$t526] = chr($t527 & 255);
$t528 = $l6 + 16; $t529 = 0; if ($t528 < 0 || $t528 + 4 > $__astroPHP_N) __oob($t528);
$__astroPHP_M[$t528] = chr($t529 & 255); $__astroPHP_M[$t528 + 1] = chr(($t529 >> 8) & 255); $__astroPHP_M[$t528 + 2] = chr(($t529 >> 16) & 255); $__astroPHP_M[$t528 + 3] = chr(($t529 >> 24) & 255);
$t530 = $l6 + 36; $t531 = 4294967295; if ($t530 < 0 || $t530 + 4 > $__astroPHP_N) __oob($t530);
$__astroPHP_M[$t530] = chr($t531 & 255); $__astroPHP_M[$t530 + 1] = chr(($t531 >> 8) & 255); $__astroPHP_M[$t530 + 2] = chr(($t531 >> 16) & 255); $__astroPHP_M[$t530 + 3] = chr(($t531 >> 24) & 255);
$t532 = $l4 + 64; if ($t532 < 0 || $t532 + 8 > $__astroPHP_N) __oob($t532);
$t533 = $l6 + 20; $t534 = unpack('P', $__astroPHP_M, $t532)[1]; if ($t533 < 0 || $t533 + 8 > $__astroPHP_N) __oob($t533);
__st64($__astroPHP_M, $t533, $t534);
$t535 = $l4 + 72; if ($t535 < 0 || $t535 + 8 > $__astroPHP_N) __oob($t535);
$t536 = $l6 + 28; $t537 = unpack('P', $__astroPHP_M, $t535)[1]; if ($t536 < 0 || $t536 + 8 > $__astroPHP_N) __oob($t536);
__st64($__astroPHP_M, $t536, $t537);
do {
do {
$t538 = $l1 + 544; if ($t538 < 0 || $t538 + 4 > $__astroPHP_N) __oob($t538);
$l5 = unpack('V', $__astroPHP_M, $t538)[1];
$t539 = $l5 + 8; if ($t539 < 0 || $t539 + 4 > $__astroPHP_N) __oob($t539);
$l7 = unpack('V', $__astroPHP_M, $t539)[1];
$t540 = $l7 + 16; if ($t540 < 0 || $t540 + 4 > $__astroPHP_N) __oob($t540);
$l8 = unpack('V', $__astroPHP_M, $t540)[1];
$t541 = ($l8 >= 20);
if ($t541) { break 1; }
$l10 = 0;
break 2;
} while (false);
$l10 = 0;
$l8 = (($l8 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t542 = $l7; if ($t542 < 0 || $t542 + 4 > $__astroPHP_N) __oob($t542);
$t543 = ($l8 < (unpack('V', $__astroPHP_M, $t542)[1]));
if ($t543) { break 1; }
$t544 = $l7 + 16; $t545 = $l8; if ($t544 < 0 || $t544 + 4 > $__astroPHP_N) __oob($t544);
$__astroPHP_M[$t544] = chr($t545 & 255); $__astroPHP_M[$t544 + 1] = chr(($t545 >> 8) & 255); $__astroPHP_M[$t544 + 2] = chr(($t545 >> 16) & 255); $__astroPHP_M[$t544 + 3] = chr(($t545 >> 24) & 255);
$l10 = $l8;
} while (false);
$l7 = $l10;
$l10 = $l7;
do {
$t546 = $l7;
if ($t546) { break 1; }
$t547 = C1786::f1786($l5, 4, 20);
$l10 = $t547;
} while (false);
$l10 = $l10;
$t548 = ($l10 === 0);
if ($t548) { break 8; }
$t549 = $l10 + 12; $t550 = -4294967290; if ($t549 < 0 || $t549 + 8 > $__astroPHP_N) __oob($t549);
__st64($__astroPHP_M, $t549, $t550);
$t551 = $l10 + 8; $t552 = 1079780; if ($t551 < 0 || $t551 + 4 > $__astroPHP_N) __oob($t551);
$__astroPHP_M[$t551] = chr($t552 & 255); $__astroPHP_M[$t551 + 1] = chr(($t552 >> 8) & 255); $__astroPHP_M[$t551 + 2] = chr(($t552 >> 16) & 255); $__astroPHP_M[$t551 + 3] = chr(($t552 >> 24) & 255);
$t553 = $l10 + 4; $t554 = ($l13 + 4294967295) & 0xFFFFFFFF; if ($t553 < 0 || $t553 + 4 > $__astroPHP_N) __oob($t553);
$__astroPHP_M[$t553] = chr($t554 & 255); $__astroPHP_M[$t553 + 1] = chr(($t554 >> 8) & 255); $__astroPHP_M[$t553 + 2] = chr(($t554 >> 16) & 255); $__astroPHP_M[$t553 + 3] = chr(($t554 >> 24) & 255);
$t555 = $l10; $t556 = ($l9 + 2) & 0xFFFFFFFF; if ($t555 < 0 || $t555 + 4 > $__astroPHP_N) __oob($t555);
$__astroPHP_M[$t555] = chr($t556 & 255); $__astroPHP_M[$t555 + 1] = chr(($t556 >> 8) & 255); $__astroPHP_M[$t555 + 2] = chr(($t556 >> 16) & 255); $__astroPHP_M[$t555 + 3] = chr(($t556 >> 24) & 255);
do {
do {
$t557 = $l1 + 544; if ($t557 < 0 || $t557 + 4 > $__astroPHP_N) __oob($t557);
$l3 = unpack('V', $__astroPHP_M, $t557)[1];
$t558 = $l3 + 8; if ($t558 < 0 || $t558 + 4 > $__astroPHP_N) __oob($t558);
$l8 = unpack('V', $__astroPHP_M, $t558)[1];
$t559 = $l8 + 16; if ($t559 < 0 || $t559 + 4 > $__astroPHP_N) __oob($t559);
$l5 = unpack('V', $__astroPHP_M, $t559)[1];
$t560 = ($l5 >= 20);
if ($t560) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$l5 = (($l5 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t561 = $l8; if ($t561 < 0 || $t561 + 4 > $__astroPHP_N) __oob($t561);
$t562 = ($l5 < (unpack('V', $__astroPHP_M, $t561)[1]));
if ($t562) { break 1; }
$t563 = $l8 + 16; $t564 = $l5; if ($t563 < 0 || $t563 + 4 > $__astroPHP_N) __oob($t563);
$__astroPHP_M[$t563] = chr($t564 & 255); $__astroPHP_M[$t563 + 1] = chr(($t564 >> 8) & 255); $__astroPHP_M[$t563 + 2] = chr(($t564 >> 16) & 255); $__astroPHP_M[$t563 + 3] = chr(($t564 >> 24) & 255);
$l7 = $l5;
} while (false);
$l8 = $l7;
$l7 = $l8;
do {
$t565 = $l8;
if ($t565) { break 1; }
$t566 = C1786::f1786($l3, 4, 20);
$l7 = $t566;
} while (false);
$l5 = $l7;
$t567 = ($l5 === 0);
if ($t567) { break 8; }
$t568 = $l5 + 16; $t569 = 4294967295; if ($t568 < 0 || $t568 + 4 > $__astroPHP_N) __oob($t568);
$__astroPHP_M[$t568] = chr($t569 & 255); $__astroPHP_M[$t568 + 1] = chr(($t569 >> 8) & 255); $__astroPHP_M[$t568 + 2] = chr(($t569 >> 16) & 255); $__astroPHP_M[$t568 + 3] = chr(($t569 >> 24) & 255);
$t570 = $l5 + 12; $t571 = $l10; if ($t570 < 0 || $t570 + 4 > $__astroPHP_N) __oob($t570);
$__astroPHP_M[$t570] = chr($t571 & 255); $__astroPHP_M[$t570 + 1] = chr(($t571 >> 8) & 255); $__astroPHP_M[$t570 + 2] = chr(($t571 >> 16) & 255); $__astroPHP_M[$t570 + 3] = chr(($t571 >> 24) & 255);
$t572 = $l5 + 8; $t573 = 0; if ($t572 < 0 || $t572 + 1 > $__astroPHP_N) __oob($t572);
$__astroPHP_M[$t572] = chr($t573 & 255);
$t574 = $l5 + 4; $t575 = $l13; if ($t574 < 0 || $t574 + 4 > $__astroPHP_N) __oob($t574);
$__astroPHP_M[$t574] = chr($t575 & 255); $__astroPHP_M[$t574 + 1] = chr(($t575 >> 8) & 255); $__astroPHP_M[$t574 + 2] = chr(($t575 >> 16) & 255); $__astroPHP_M[$t574 + 3] = chr(($t575 >> 24) & 255);
$t576 = $l5; $t577 = $l9; if ($t576 < 0 || $t576 + 4 > $__astroPHP_N) __oob($t576);
$__astroPHP_M[$t576] = chr($t577 & 255); $__astroPHP_M[$t576 + 1] = chr(($t577 >> 8) & 255); $__astroPHP_M[$t576 + 2] = chr(($t577 >> 16) & 255); $__astroPHP_M[$t576 + 3] = chr(($t577 >> 24) & 255);
$t578 = $l1 + 308; if ($t578 < 0 || $t578 + 4 > $__astroPHP_N) __oob($t578);
$l10 = unpack('V', $__astroPHP_M, $t578)[1];
$t579 = $l1 + 304; if ($t579 < 0 || $t579 + 4 > $__astroPHP_N) __oob($t579);
$l7 = unpack('V', $__astroPHP_M, $t579)[1];
$t580 = ($l11 > $l9);
if ($t580) { break 9; }
$t581 = ($l9 > $l10);
if ($t581) { break 9; }
$t582 = ($l11 === $l10);
if ($t582) { break 6; }
$t583 = $l11;
if ($t583) { break 4; }
break 5;
} while (false);
$l6 = 0;
$l3 = (($l3 + 4294967192) & 0xFFFFFFFF) & 4294967292;
$t584 = $l11; if ($t584 < 0 || $t584 + 4 > $__astroPHP_N) __oob($t584);
$t585 = ($l3 < (unpack('V', $__astroPHP_M, $t584)[1]));
if ($t585) { break 1; }
$t586 = $l11 + 16; $t587 = $l3; if ($t586 < 0 || $t586 + 4 > $__astroPHP_N) __oob($t586);
$__astroPHP_M[$t586] = chr($t587 & 255); $__astroPHP_M[$t586 + 1] = chr(($t587 >> 8) & 255); $__astroPHP_M[$t586 + 2] = chr(($t587 >> 16) & 255); $__astroPHP_M[$t586 + 3] = chr(($t587 >> 24) & 255);
$l6 = $l3;
} while (false);
$l11 = $l6;
$l6 = $l11;
do {
$t588 = $l11;
if ($t588) { break 1; }
$t589 = C1786::f1786($l10, 4, 104);
$l6 = $t589;
} while (false);
$l6 = $l6;
$t590 = ($l6 === 0);
if ($t590) { break 6; }
$t591 = $l6 + 100; $t592 = $l8; if ($t591 < 0 || $t591 + 4 > $__astroPHP_N) __oob($t591);
$__astroPHP_M[$t591] = chr($t592 & 255); $__astroPHP_M[$t591 + 1] = chr(($t592 >> 8) & 255); $__astroPHP_M[$t591 + 2] = chr(($t592 >> 16) & 255); $__astroPHP_M[$t591 + 3] = chr(($t592 >> 24) & 255);
$t593 = $l6 + 92; $t594 = 4294967295; if ($t593 < 0 || $t593 + 8 > $__astroPHP_N) __oob($t593);
__st64($__astroPHP_M, $t593, $t594);
$t595 = $l6 + 88; $t596 = $l10; if ($t595 < 0 || $t595 + 4 > $__astroPHP_N) __oob($t595);
$__astroPHP_M[$t595] = chr($t596 & 255); $__astroPHP_M[$t595 + 1] = chr(($t596 >> 8) & 255); $__astroPHP_M[$t595 + 2] = chr(($t596 >> 16) & 255); $__astroPHP_M[$t595 + 3] = chr(($t596 >> 24) & 255);
$t597 = $l6 + 84; $t598 = 0; if ($t597 < 0 || $t597 + 4 > $__astroPHP_N) __oob($t597);
$__astroPHP_M[$t597] = chr($t598 & 255); $__astroPHP_M[$t597 + 1] = chr(($t598 >> 8) & 255); $__astroPHP_M[$t597 + 2] = chr(($t598 >> 16) & 255); $__astroPHP_M[$t597 + 3] = chr(($t598 >> 24) & 255);
$t599 = $l6 + 76; $t600 = 4; if ($t599 < 0 || $t599 + 8 > $__astroPHP_N) __oob($t599);
__st64($__astroPHP_M, $t599, $t600);
$t601 = $l6 + 72; $t602 = $l10; if ($t601 < 0 || $t601 + 4 > $__astroPHP_N) __oob($t601);
$__astroPHP_M[$t601] = chr($t602 & 255); $__astroPHP_M[$t601 + 1] = chr(($t602 >> 8) & 255); $__astroPHP_M[$t601 + 2] = chr(($t602 >> 16) & 255); $__astroPHP_M[$t601 + 3] = chr(($t602 >> 24) & 255);
$t603 = $l6 + 68; $t604 = 0; if ($t603 < 0 || $t603 + 4 > $__astroPHP_N) __oob($t603);
$__astroPHP_M[$t603] = chr($t604 & 255); $__astroPHP_M[$t603 + 1] = chr(($t604 >> 8) & 255); $__astroPHP_M[$t603 + 2] = chr(($t604 >> 16) & 255); $__astroPHP_M[$t603 + 3] = chr(($t604 >> 24) & 255);
$t605 = $l6 + 60; $t606 = 4; if ($t605 < 0 || $t605 + 8 > $__astroPHP_N) __oob($t605);
__st64($__astroPHP_M, $t605, $t606);
$t607 = $l6 + 48; $t608 = 0; if ($t607 < 0 || $t607 + 4 > $__astroPHP_N) __oob($t607);
$__astroPHP_M[$t607] = chr($t608 & 255); $__astroPHP_M[$t607 + 1] = chr(($t608 >> 8) & 255); $__astroPHP_M[$t607 + 2] = chr(($t608 >> 16) & 255); $__astroPHP_M[$t607 + 3] = chr(($t608 >> 24) & 255);
$t609 = $l6 + 36; $t610 = $l10; if ($t609 < 0 || $t609 + 4 > $__astroPHP_N) __oob($t609);
$__astroPHP_M[$t609] = chr($t610 & 255); $__astroPHP_M[$t609 + 1] = chr(($t610 >> 8) & 255); $__astroPHP_M[$t609 + 2] = chr(($t610 >> 16) & 255); $__astroPHP_M[$t609 + 3] = chr(($t610 >> 24) & 255);
$t611 = $l6 + 32; $t612 = 0; if ($t611 < 0 || $t611 + 4 > $__astroPHP_N) __oob($t611);
$__astroPHP_M[$t611] = chr($t612 & 255); $__astroPHP_M[$t611 + 1] = chr(($t612 >> 8) & 255); $__astroPHP_M[$t611 + 2] = chr(($t612 >> 16) & 255); $__astroPHP_M[$t611 + 3] = chr(($t612 >> 24) & 255);
$t613 = $l6 + 24; $t614 = 4; if ($t613 < 0 || $t613 + 8 > $__astroPHP_N) __oob($t613);
__st64($__astroPHP_M, $t613, $t614);
$t615 = $l6 + 16; $t616 = 1; if ($t615 < 0 || $t615 + 8 > $__astroPHP_N) __oob($t615);
__st64($__astroPHP_M, $t615, $t616);
$t617 = $l6 + 12; $t618 = $l5; if ($t617 < 0 || $t617 + 4 > $__astroPHP_N) __oob($t617);
$__astroPHP_M[$t617] = chr($t618 & 255); $__astroPHP_M[$t617 + 1] = chr(($t618 >> 8) & 255); $__astroPHP_M[$t617 + 2] = chr(($t618 >> 16) & 255); $__astroPHP_M[$t617 + 3] = chr(($t618 >> 24) & 255);
$t619 = $l6 + 8; $t620 = $l9; if ($t619 < 0 || $t619 + 4 > $__astroPHP_N) __oob($t619);
$__astroPHP_M[$t619] = chr($t620 & 255); $__astroPHP_M[$t619 + 1] = chr(($t620 >> 8) & 255); $__astroPHP_M[$t619 + 2] = chr(($t620 >> 16) & 255); $__astroPHP_M[$t619 + 3] = chr(($t620 >> 24) & 255);
$t621 = $l6 + 4; $t622 = $l7; if ($t621 < 0 || $t621 + 4 > $__astroPHP_N) __oob($t621);
$__astroPHP_M[$t621] = chr($t622 & 255); $__astroPHP_M[$t621 + 1] = chr(($t622 >> 8) & 255); $__astroPHP_M[$t621 + 2] = chr(($t622 >> 16) & 255); $__astroPHP_M[$t621 + 3] = chr(($t622 >> 24) & 255);
$t623 = $l6; $t624 = $l2; if ($t623 < 0 || $t623 + 4 > $__astroPHP_N) __oob($t623);
$__astroPHP_M[$t623] = chr($t624 & 255); $__astroPHP_M[$t623 + 1] = chr(($t624 >> 8) & 255); $__astroPHP_M[$t623 + 2] = chr(($t624 >> 16) & 255); $__astroPHP_M[$t623 + 3] = chr(($t624 >> 24) & 255);
do {
do {
$t625 = $l1 + 544; if ($t625 < 0 || $t625 + 4 > $__astroPHP_N) __oob($t625);
$l5 = unpack('V', $__astroPHP_M, $t625)[1];
$t626 = $l5 + 8; if ($t626 < 0 || $t626 + 4 > $__astroPHP_N) __oob($t626);
$l11 = unpack('V', $__astroPHP_M, $t626)[1];
$t627 = $l11 + 16; if ($t627 < 0 || $t627 + 4 > $__astroPHP_N) __oob($t627);
$l8 = unpack('V', $__astroPHP_M, $t627)[1];
$t628 = ($l8 >= 20);
if ($t628) { break 1; }
$l10 = 0;
break 2;
} while (false);
$l10 = 0;
$l8 = (($l8 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t629 = $l11; if ($t629 < 0 || $t629 + 4 > $__astroPHP_N) __oob($t629);
$t630 = ($l8 < (unpack('V', $__astroPHP_M, $t629)[1]));
if ($t630) { break 1; }
$t631 = $l11 + 16; $t632 = $l8; if ($t631 < 0 || $t631 + 4 > $__astroPHP_N) __oob($t631);
$__astroPHP_M[$t631] = chr($t632 & 255); $__astroPHP_M[$t631 + 1] = chr(($t632 >> 8) & 255); $__astroPHP_M[$t631 + 2] = chr(($t632 >> 16) & 255); $__astroPHP_M[$t631 + 3] = chr(($t632 >> 24) & 255);
$l10 = $l8;
} while (false);
$l11 = $l10;
$l10 = $l11;
do {
$t633 = $l11;
if ($t633) { break 1; }
$t634 = C1786::f1786($l5, 4, 20);
$l10 = $t634;
} while (false);
$l11 = $l10;
$t635 = ($l11 === 0);
if ($t635) { break 6; }
$t636 = $l11 + 12; $t637 = -4294967290; if ($t636 < 0 || $t636 + 8 > $__astroPHP_N) __oob($t636);
__st64($__astroPHP_M, $t636, $t637);
$t638 = $l11 + 8; $t639 = 1079780; if ($t638 < 0 || $t638 + 4 > $__astroPHP_N) __oob($t638);
$__astroPHP_M[$t638] = chr($t639 & 255); $__astroPHP_M[$t638 + 1] = chr(($t639 >> 8) & 255); $__astroPHP_M[$t638 + 2] = chr(($t639 >> 16) & 255); $__astroPHP_M[$t638 + 3] = chr(($t639 >> 24) & 255);
$t640 = $l11 + 4; $t641 = ($l2 + 7) & 0xFFFFFFFF; if ($t640 < 0 || $t640 + 4 > $__astroPHP_N) __oob($t640);
$__astroPHP_M[$t640] = chr($t641 & 255); $__astroPHP_M[$t640 + 1] = chr(($t641 >> 8) & 255); $__astroPHP_M[$t640 + 2] = chr(($t641 >> 16) & 255); $__astroPHP_M[$t640 + 3] = chr(($t641 >> 24) & 255);
$t642 = $l11; $t643 = ($l2 + 1) & 0xFFFFFFFF; if ($t642 < 0 || $t642 + 4 > $__astroPHP_N) __oob($t642);
$__astroPHP_M[$t642] = chr($t643 & 255); $__astroPHP_M[$t642 + 1] = chr(($t643 >> 8) & 255); $__astroPHP_M[$t642 + 2] = chr(($t643 >> 16) & 255); $__astroPHP_M[$t642 + 3] = chr(($t643 >> 24) & 255);
$t644 = $l1 + 544; if ($t644 < 0 || $t644 + 4 > $__astroPHP_N) __oob($t644);
$l8 = unpack('V', $__astroPHP_M, $t644)[1];
$t645 = $l4 + 44; if ($t645 < 0 || $t645 + 8 > $__astroPHP_N) __oob($t645);
$t646 = $l4 + 72; $t647 = unpack('P', $__astroPHP_M, $t645)[1]; if ($t646 < 0 || $t646 + 8 > $__astroPHP_N) __oob($t646);
__st64($__astroPHP_M, $t646, $t647);
$t648 = $l4 + 36; if ($t648 < 0 || $t648 + 8 > $__astroPHP_N) __oob($t648);
$t649 = $l4 + 64; $t650 = unpack('P', $__astroPHP_M, $t648)[1]; if ($t649 < 0 || $t649 + 8 > $__astroPHP_N) __oob($t649);
__st64($__astroPHP_M, $t649, $t650);
do {
do {
$t651 = $l8 + 8; if ($t651 < 0 || $t651 + 4 > $__astroPHP_N) __oob($t651);
$l5 = unpack('V', $__astroPHP_M, $t651)[1];
$t652 = $l5 + 16; if ($t652 < 0 || $t652 + 4 > $__astroPHP_N) __oob($t652);
$l9 = unpack('V', $__astroPHP_M, $t652)[1];
$t653 = ($l9 >= 40);
if ($t653) { break 1; }
$l10 = 0;
break 2;
} while (false);
$l10 = 0;
$l9 = (($l9 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t654 = $l5; if ($t654 < 0 || $t654 + 4 > $__astroPHP_N) __oob($t654);
$t655 = ($l9 < (unpack('V', $__astroPHP_M, $t654)[1]));
if ($t655) { break 1; }
$t656 = $l5 + 16; $t657 = $l9; if ($t656 < 0 || $t656 + 4 > $__astroPHP_N) __oob($t656);
$__astroPHP_M[$t656] = chr($t657 & 255); $__astroPHP_M[$t656 + 1] = chr(($t657 >> 8) & 255); $__astroPHP_M[$t656 + 2] = chr(($t657 >> 16) & 255); $__astroPHP_M[$t656 + 3] = chr(($t657 >> 24) & 255);
$l10 = $l9;
} while (false);
$l5 = $l10;
$l10 = $l5;
do {
$t658 = $l5;
if ($t658) { break 1; }
$t659 = C1786::f1786($l8, 4, 40);
$l10 = $t659;
} while (false);
$l10 = $l10;
$t660 = ($l10 === 0);
if ($t660) { break 6; }
$t661 = $l10 + 4; $t662 = $l7; if ($t661 < 0 || $t661 + 4 > $__astroPHP_N) __oob($t661);
$__astroPHP_M[$t661] = chr($t662 & 255); $__astroPHP_M[$t661 + 1] = chr(($t662 >> 8) & 255); $__astroPHP_M[$t661 + 2] = chr(($t662 >> 16) & 255); $__astroPHP_M[$t661 + 3] = chr(($t662 >> 24) & 255);
$t663 = $l10; $t664 = $l2; if ($t663 < 0 || $t663 + 4 > $__astroPHP_N) __oob($t663);
$__astroPHP_M[$t663] = chr($t664 & 255); $__astroPHP_M[$t663 + 1] = chr(($t664 >> 8) & 255); $__astroPHP_M[$t663 + 2] = chr(($t664 >> 16) & 255); $__astroPHP_M[$t663 + 3] = chr(($t664 >> 24) & 255);
$t665 = $l10 + 12; $t666 = $l11; if ($t665 < 0 || $t665 + 4 > $__astroPHP_N) __oob($t665);
$__astroPHP_M[$t665] = chr($t666 & 255); $__astroPHP_M[$t665 + 1] = chr(($t666 >> 8) & 255); $__astroPHP_M[$t665 + 2] = chr(($t666 >> 16) & 255); $__astroPHP_M[$t665 + 3] = chr(($t666 >> 24) & 255);
$t667 = $l10 + 8; $t668 = 0; if ($t667 < 0 || $t667 + 1 > $__astroPHP_N) __oob($t667);
$__astroPHP_M[$t667] = chr($t668 & 255);
$t669 = $l10 + 16; $t670 = 0; if ($t669 < 0 || $t669 + 4 > $__astroPHP_N) __oob($t669);
$__astroPHP_M[$t669] = chr($t670 & 255); $__astroPHP_M[$t669 + 1] = chr(($t670 >> 8) & 255); $__astroPHP_M[$t669 + 2] = chr(($t670 >> 16) & 255); $__astroPHP_M[$t669 + 3] = chr(($t670 >> 24) & 255);
$t671 = $l10 + 36; $t672 = 4294967295; if ($t671 < 0 || $t671 + 4 > $__astroPHP_N) __oob($t671);
$__astroPHP_M[$t671] = chr($t672 & 255); $__astroPHP_M[$t671 + 1] = chr(($t672 >> 8) & 255); $__astroPHP_M[$t671 + 2] = chr(($t672 >> 16) & 255); $__astroPHP_M[$t671 + 3] = chr(($t672 >> 24) & 255);
$t673 = $l4 + 64; if ($t673 < 0 || $t673 + 8 > $__astroPHP_N) __oob($t673);
$t674 = $l10 + 20; $t675 = unpack('P', $__astroPHP_M, $t673)[1]; if ($t674 < 0 || $t674 + 8 > $__astroPHP_N) __oob($t674);
__st64($__astroPHP_M, $t674, $t675);
$t676 = $l4 + 72; if ($t676 < 0 || $t676 + 8 > $__astroPHP_N) __oob($t676);
$t677 = $l10 + 28; $t678 = unpack('P', $__astroPHP_M, $t676)[1]; if ($t677 < 0 || $t677 + 8 > $__astroPHP_N) __oob($t677);
__st64($__astroPHP_M, $t677, $t678);
do {
do {
$t679 = $l1 + 544; if ($t679 < 0 || $t679 + 4 > $__astroPHP_N) __oob($t679);
$l8 = unpack('V', $__astroPHP_M, $t679)[1];
$t680 = $l8 + 8; if ($t680 < 0 || $t680 + 4 > $__astroPHP_N) __oob($t680);
$l11 = unpack('V', $__astroPHP_M, $t680)[1];
$t681 = $l11 + 16; if ($t681 < 0 || $t681 + 4 > $__astroPHP_N) __oob($t681);
$l5 = unpack('V', $__astroPHP_M, $t681)[1];
$t682 = ($l5 >= 8);
if ($t682) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l5 = (($l5 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t683 = $l11; if ($t683 < 0 || $t683 + 4 > $__astroPHP_N) __oob($t683);
$t684 = ($l5 < (unpack('V', $__astroPHP_M, $t683)[1]));
if ($t684) { break 1; }
$t685 = $l11 + 16; $t686 = $l5; if ($t685 < 0 || $t685 + 4 > $__astroPHP_N) __oob($t685);
$__astroPHP_M[$t685] = chr($t686 & 255); $__astroPHP_M[$t685 + 1] = chr(($t686 >> 8) & 255); $__astroPHP_M[$t685 + 2] = chr(($t686 >> 16) & 255); $__astroPHP_M[$t685 + 3] = chr(($t686 >> 24) & 255);
$l1 = $l5;
} while (false);
$l11 = $l1;
$l1 = $l11;
do {
$t687 = $l11;
if ($t687) { break 1; }
$t688 = C1786::f1786($l8, 4, 8);
$l1 = $t688;
} while (false);
$l11 = $l1;
$t689 = ($l11 === 0);
if ($t689) { break 6; }
$t690 = $l11 + 4; $t691 = $l6; if ($t690 < 0 || $t690 + 4 > $__astroPHP_N) __oob($t690);
$__astroPHP_M[$t690] = chr($t691 & 255); $__astroPHP_M[$t690 + 1] = chr(($t691 >> 8) & 255); $__astroPHP_M[$t690 + 2] = chr(($t691 >> 16) & 255); $__astroPHP_M[$t690 + 3] = chr(($t691 >> 24) & 255);
$t692 = $l11; $t693 = 5; if ($t692 < 0 || $t692 + 4 > $__astroPHP_N) __oob($t692);
$__astroPHP_M[$t692] = chr($t693 & 255); $__astroPHP_M[$t692 + 1] = chr(($t693 >> 8) & 255); $__astroPHP_M[$t692 + 2] = chr(($t693 >> 16) & 255); $__astroPHP_M[$t692 + 3] = chr(($t693 >> 24) & 255);
do {
do {
$t694 = $l8 + 8; if ($t694 < 0 || $t694 + 4 > $__astroPHP_N) __oob($t694);
$l6 = unpack('V', $__astroPHP_M, $t694)[1];
$t695 = $l6 + 16; if ($t695 < 0 || $t695 + 4 > $__astroPHP_N) __oob($t695);
$l5 = unpack('V', $__astroPHP_M, $t695)[1];
$t696 = ($l5 >= 36);
if ($t696) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l5 = (($l5 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t697 = $l6; if ($t697 < 0 || $t697 + 4 > $__astroPHP_N) __oob($t697);
$t698 = ($l5 < (unpack('V', $__astroPHP_M, $t697)[1]));
if ($t698) { break 1; }
$t699 = $l6 + 16; $t700 = $l5; if ($t699 < 0 || $t699 + 4 > $__astroPHP_N) __oob($t699);
$__astroPHP_M[$t699] = chr($t700 & 255); $__astroPHP_M[$t699 + 1] = chr(($t700 >> 8) & 255); $__astroPHP_M[$t699 + 2] = chr(($t700 >> 16) & 255); $__astroPHP_M[$t699 + 3] = chr(($t700 >> 24) & 255);
$l1 = $l5;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t701 = $l6;
if ($t701) { break 1; }
$t702 = C1786::f1786($l8, 4, 36);
$l1 = $t702;
} while (false);
$l1 = $l1;
$t703 = ($l1 === 0);
if ($t703) { break 6; }
$l1 = $l1;
$l7 = $l7;
$l6 = $l10;
$l10 = $l11;
$l11 = 1;
$l8 = $l8;
$l5 = 0;
break 5;
} while (false);
do {
do {
$t704 = $l1 + 544; if ($t704 < 0 || $t704 + 4 > $__astroPHP_N) __oob($t704);
$l8 = unpack('V', $__astroPHP_M, $t704)[1];
$t705 = $l8 + 8; if ($t705 < 0 || $t705 + 4 > $__astroPHP_N) __oob($t705);
$l10 = unpack('V', $__astroPHP_M, $t705)[1];
$t706 = $l10 + 16; if ($t706 < 0 || $t706 + 4 > $__astroPHP_N) __oob($t706);
$l11 = unpack('V', $__astroPHP_M, $t706)[1];
$t707 = ($l11 >= 20);
if ($t707) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l11 = (($l11 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t708 = $l10; if ($t708 < 0 || $t708 + 4 > $__astroPHP_N) __oob($t708);
$t709 = ($l11 < (unpack('V', $__astroPHP_M, $t708)[1]));
if ($t709) { break 1; }
$t710 = $l10 + 16; $t711 = $l11; if ($t710 < 0 || $t710 + 4 > $__astroPHP_N) __oob($t710);
$__astroPHP_M[$t710] = chr($t711 & 255); $__astroPHP_M[$t710 + 1] = chr(($t711 >> 8) & 255); $__astroPHP_M[$t710 + 2] = chr(($t711 >> 16) & 255); $__astroPHP_M[$t710 + 3] = chr(($t711 >> 24) & 255);
$l6 = $l11;
} while (false);
$l10 = $l6;
$l6 = $l10;
do {
$t712 = $l10;
if ($t712) { break 1; }
$t713 = C1786::f1786($l8, 4, 20);
$l6 = $t713;
} while (false);
$l10 = $l6;
$t714 = ($l10 === 0);
if ($t714) { break 5; }
$t715 = $l10 + 12; $t716 = -4294967290; if ($t715 < 0 || $t715 + 8 > $__astroPHP_N) __oob($t715);
__st64($__astroPHP_M, $t715, $t716);
$t717 = $l10 + 8; $t718 = 1079780; if ($t717 < 0 || $t717 + 4 > $__astroPHP_N) __oob($t717);
$__astroPHP_M[$t717] = chr($t718 & 255); $__astroPHP_M[$t717 + 1] = chr(($t718 >> 8) & 255); $__astroPHP_M[$t717 + 2] = chr(($t718 >> 16) & 255); $__astroPHP_M[$t717 + 3] = chr(($t718 >> 24) & 255);
$t719 = $l10 + 4; $t720 = ($l2 + 7) & 0xFFFFFFFF; if ($t719 < 0 || $t719 + 4 > $__astroPHP_N) __oob($t719);
$__astroPHP_M[$t719] = chr($t720 & 255); $__astroPHP_M[$t719 + 1] = chr(($t720 >> 8) & 255); $__astroPHP_M[$t719 + 2] = chr(($t720 >> 16) & 255); $__astroPHP_M[$t719 + 3] = chr(($t720 >> 24) & 255);
$t721 = $l10; $t722 = ($l2 + 1) & 0xFFFFFFFF; if ($t721 < 0 || $t721 + 4 > $__astroPHP_N) __oob($t721);
$__astroPHP_M[$t721] = chr($t722 & 255); $__astroPHP_M[$t721 + 1] = chr(($t722 >> 8) & 255); $__astroPHP_M[$t721 + 2] = chr(($t722 >> 16) & 255); $__astroPHP_M[$t721 + 3] = chr(($t722 >> 24) & 255);
$t723 = $l1 + 544; if ($t723 < 0 || $t723 + 4 > $__astroPHP_N) __oob($t723);
$l11 = unpack('V', $__astroPHP_M, $t723)[1];
$t724 = $l4 + 44; if ($t724 < 0 || $t724 + 8 > $__astroPHP_N) __oob($t724);
$t725 = $l4 + 72; $t726 = unpack('P', $__astroPHP_M, $t724)[1]; if ($t725 < 0 || $t725 + 8 > $__astroPHP_N) __oob($t725);
__st64($__astroPHP_M, $t725, $t726);
$t727 = $l4 + 36; if ($t727 < 0 || $t727 + 8 > $__astroPHP_N) __oob($t727);
$t728 = $l4 + 64; $t729 = unpack('P', $__astroPHP_M, $t727)[1]; if ($t728 < 0 || $t728 + 8 > $__astroPHP_N) __oob($t728);
__st64($__astroPHP_M, $t728, $t729);
do {
do {
$t730 = $l11 + 8; if ($t730 < 0 || $t730 + 4 > $__astroPHP_N) __oob($t730);
$l8 = unpack('V', $__astroPHP_M, $t730)[1];
$t731 = $l8 + 16; if ($t731 < 0 || $t731 + 4 > $__astroPHP_N) __oob($t731);
$l5 = unpack('V', $__astroPHP_M, $t731)[1];
$t732 = ($l5 >= 40);
if ($t732) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l5 = (($l5 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t733 = $l8; if ($t733 < 0 || $t733 + 4 > $__astroPHP_N) __oob($t733);
$t734 = ($l5 < (unpack('V', $__astroPHP_M, $t733)[1]));
if ($t734) { break 1; }
$t735 = $l8 + 16; $t736 = $l5; if ($t735 < 0 || $t735 + 4 > $__astroPHP_N) __oob($t735);
$__astroPHP_M[$t735] = chr($t736 & 255); $__astroPHP_M[$t735 + 1] = chr(($t736 >> 8) & 255); $__astroPHP_M[$t735 + 2] = chr(($t736 >> 16) & 255); $__astroPHP_M[$t735 + 3] = chr(($t736 >> 24) & 255);
$l6 = $l5;
} while (false);
$l8 = $l6;
$l6 = $l8;
do {
$t737 = $l8;
if ($t737) { break 1; }
$t738 = C1786::f1786($l11, 4, 40);
$l6 = $t738;
} while (false);
$l6 = $l6;
$t739 = ($l6 === 0);
if ($t739) { break 5; }
$t740 = $l6 + 4; $t741 = $l7; if ($t740 < 0 || $t740 + 4 > $__astroPHP_N) __oob($t740);
$__astroPHP_M[$t740] = chr($t741 & 255); $__astroPHP_M[$t740 + 1] = chr(($t741 >> 8) & 255); $__astroPHP_M[$t740 + 2] = chr(($t741 >> 16) & 255); $__astroPHP_M[$t740 + 3] = chr(($t741 >> 24) & 255);
$t742 = $l6; $t743 = $l2; if ($t742 < 0 || $t742 + 4 > $__astroPHP_N) __oob($t742);
$__astroPHP_M[$t742] = chr($t743 & 255); $__astroPHP_M[$t742 + 1] = chr(($t743 >> 8) & 255); $__astroPHP_M[$t742 + 2] = chr(($t743 >> 16) & 255); $__astroPHP_M[$t742 + 3] = chr(($t743 >> 24) & 255);
$t744 = $l6 + 12; $t745 = $l10; if ($t744 < 0 || $t744 + 4 > $__astroPHP_N) __oob($t744);
$__astroPHP_M[$t744] = chr($t745 & 255); $__astroPHP_M[$t744 + 1] = chr(($t745 >> 8) & 255); $__astroPHP_M[$t744 + 2] = chr(($t745 >> 16) & 255); $__astroPHP_M[$t744 + 3] = chr(($t745 >> 24) & 255);
$t746 = $l6 + 8; $t747 = 0; if ($t746 < 0 || $t746 + 1 > $__astroPHP_N) __oob($t746);
$__astroPHP_M[$t746] = chr($t747 & 255);
$t748 = $l6 + 16; $t749 = 0; if ($t748 < 0 || $t748 + 4 > $__astroPHP_N) __oob($t748);
$__astroPHP_M[$t748] = chr($t749 & 255); $__astroPHP_M[$t748 + 1] = chr(($t749 >> 8) & 255); $__astroPHP_M[$t748 + 2] = chr(($t749 >> 16) & 255); $__astroPHP_M[$t748 + 3] = chr(($t749 >> 24) & 255);
$t750 = $l6 + 36; $t751 = 4294967295; if ($t750 < 0 || $t750 + 4 > $__astroPHP_N) __oob($t750);
$__astroPHP_M[$t750] = chr($t751 & 255); $__astroPHP_M[$t750 + 1] = chr(($t751 >> 8) & 255); $__astroPHP_M[$t750 + 2] = chr(($t751 >> 16) & 255); $__astroPHP_M[$t750 + 3] = chr(($t751 >> 24) & 255);
$t752 = $l4 + 64; if ($t752 < 0 || $t752 + 8 > $__astroPHP_N) __oob($t752);
$t753 = $l6 + 20; $t754 = unpack('P', $__astroPHP_M, $t752)[1]; if ($t753 < 0 || $t753 + 8 > $__astroPHP_N) __oob($t753);
__st64($__astroPHP_M, $t753, $t754);
$t755 = $l4 + 72; if ($t755 < 0 || $t755 + 8 > $__astroPHP_N) __oob($t755);
$t756 = $l6 + 28; $t757 = unpack('P', $__astroPHP_M, $t755)[1]; if ($t756 < 0 || $t756 + 8 > $__astroPHP_N) __oob($t756);
__st64($__astroPHP_M, $t756, $t757);
do {
do {
$t758 = $l1 + 544; if ($t758 < 0 || $t758 + 4 > $__astroPHP_N) __oob($t758);
$l8 = unpack('V', $__astroPHP_M, $t758)[1];
$t759 = $l8 + 8; if ($t759 < 0 || $t759 + 4 > $__astroPHP_N) __oob($t759);
$l10 = unpack('V', $__astroPHP_M, $t759)[1];
$t760 = $l10 + 16; if ($t760 < 0 || $t760 + 4 > $__astroPHP_N) __oob($t760);
$l11 = unpack('V', $__astroPHP_M, $t760)[1];
$t761 = ($l11 >= 36);
if ($t761) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l11 = (($l11 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t762 = $l10; if ($t762 < 0 || $t762 + 4 > $__astroPHP_N) __oob($t762);
$t763 = ($l11 < (unpack('V', $__astroPHP_M, $t762)[1]));
if ($t763) { break 1; }
$t764 = $l10 + 16; $t765 = $l11; if ($t764 < 0 || $t764 + 4 > $__astroPHP_N) __oob($t764);
$__astroPHP_M[$t764] = chr($t765 & 255); $__astroPHP_M[$t764 + 1] = chr(($t765 >> 8) & 255); $__astroPHP_M[$t764 + 2] = chr(($t765 >> 16) & 255); $__astroPHP_M[$t764 + 3] = chr(($t765 >> 24) & 255);
$l1 = $l11;
} while (false);
$l10 = $l1;
$l1 = $l10;
do {
$t766 = $l10;
if ($t766) { break 1; }
$t767 = C1786::f1786($l8, 4, 36);
$l1 = $t767;
} while (false);
$l1 = $l1;
$t768 = ($l1 === 0);
if ($t768) { break 5; }
$l1 = $l1;
$l7 = $l7;
$l6 = $l6;
$l10 = 4;
$l11 = 0;
$l8 = $l8;
$l5 = 0;
break 4;
} while (false);
$t769 = (($l7 + $l11) & 0xFFFFFFFF); if ($t769 < 0 || $t769 + 1 > $__astroPHP_N) __oob($t769);
$t770 = (__s32((__s8_32(ord($__astroPHP_M[$t769])))) <= __s32(4294967231));
if ($t770) { break 5; }
} while (false);
$t771 = ($l9 === $l10);
if ($t771) { break 1; }
$t772 = (($l7 + $l9) & 0xFFFFFFFF); if ($t772 < 0 || $t772 + 1 > $__astroPHP_N) __oob($t772);
$t773 = (__s32((__s8_32(ord($__astroPHP_M[$t772])))) <= __s32(4294967231));
if ($t773) { break 4; }
} while (false);
do {
do {
$t774 = $l1 + 544; if ($t774 < 0 || $t774 + 4 > $__astroPHP_N) __oob($t774);
$l14 = unpack('V', $__astroPHP_M, $t774)[1];
$t775 = $l14 + 8; if ($t775 < 0 || $t775 + 4 > $__astroPHP_N) __oob($t775);
$l8 = unpack('V', $__astroPHP_M, $t775)[1];
$t776 = $l8 + 16; if ($t776 < 0 || $t776 + 4 > $__astroPHP_N) __oob($t776);
$l3 = unpack('V', $__astroPHP_M, $t776)[1];
$t777 = ($l3 >= 28);
if ($t777) { break 1; }
$l10 = 0;
break 2;
} while (false);
$l10 = 0;
$l3 = (($l3 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t778 = $l8; if ($t778 < 0 || $t778 + 4 > $__astroPHP_N) __oob($t778);
$t779 = ($l3 < (unpack('V', $__astroPHP_M, $t778)[1]));
if ($t779) { break 1; }
$t780 = $l8 + 16; $t781 = $l3; if ($t780 < 0 || $t780 + 4 > $__astroPHP_N) __oob($t780);
$__astroPHP_M[$t780] = chr($t781 & 255); $__astroPHP_M[$t780 + 1] = chr(($t781 >> 8) & 255); $__astroPHP_M[$t780 + 2] = chr(($t781 >> 16) & 255); $__astroPHP_M[$t780 + 3] = chr(($t781 >> 24) & 255);
$l10 = $l3;
} while (false);
$l8 = $l10;
$l10 = $l8;
do {
$t782 = $l8;
if ($t782) { break 1; }
$t783 = C1786::f1786($l14, 4, 28);
$l10 = $t783;
} while (false);
$l10 = $l10;
$t784 = ($l10 === 0);
if ($t784) { break 2; }
$t785 = $l10 + 24; $t786 = 4294967295; if ($t785 < 0 || $t785 + 4 > $__astroPHP_N) __oob($t785);
$__astroPHP_M[$t785] = chr($t786 & 255); $__astroPHP_M[$t785 + 1] = chr(($t786 >> 8) & 255); $__astroPHP_M[$t785 + 2] = chr(($t786 >> 16) & 255); $__astroPHP_M[$t785 + 3] = chr(($t786 >> 24) & 255);
$l8 = $l12;
$t787 = $l10 + 20; $t788 = $l8; if ($t787 < 0 || $t787 + 4 > $__astroPHP_N) __oob($t787);
$__astroPHP_M[$t787] = chr($t788 & 255); $__astroPHP_M[$t787 + 1] = chr(($t788 >> 8) & 255); $__astroPHP_M[$t787 + 2] = chr(($t788 >> 16) & 255); $__astroPHP_M[$t787 + 3] = chr(($t788 >> 24) & 255);
$l7 = ($l7 + $l11) & 0xFFFFFFFF;
$t789 = $l10 + 16; $t790 = $l7; if ($t789 < 0 || $t789 + 4 > $__astroPHP_N) __oob($t789);
$__astroPHP_M[$t789] = chr($t790 & 255); $__astroPHP_M[$t789 + 1] = chr(($t790 >> 8) & 255); $__astroPHP_M[$t789 + 2] = chr(($t790 >> 16) & 255); $__astroPHP_M[$t789 + 3] = chr(($t790 >> 24) & 255);
$t791 = $l10 + 12; $t792 = $l8; if ($t791 < 0 || $t791 + 4 > $__astroPHP_N) __oob($t791);
$__astroPHP_M[$t791] = chr($t792 & 255); $__astroPHP_M[$t791 + 1] = chr(($t792 >> 8) & 255); $__astroPHP_M[$t791 + 2] = chr(($t792 >> 16) & 255); $__astroPHP_M[$t791 + 3] = chr(($t792 >> 24) & 255);
$t793 = $l10 + 8; $t794 = $l7; if ($t793 < 0 || $t793 + 4 > $__astroPHP_N) __oob($t793);
$__astroPHP_M[$t793] = chr($t794 & 255); $__astroPHP_M[$t793 + 1] = chr(($t794 >> 8) & 255); $__astroPHP_M[$t793 + 2] = chr(($t794 >> 16) & 255); $__astroPHP_M[$t793 + 3] = chr(($t794 >> 24) & 255);
$t795 = $l10 + 4; $t796 = $l9; if ($t795 < 0 || $t795 + 4 > $__astroPHP_N) __oob($t795);
$__astroPHP_M[$t795] = chr($t796 & 255); $__astroPHP_M[$t795 + 1] = chr(($t796 >> 8) & 255); $__astroPHP_M[$t795 + 2] = chr(($t796 >> 16) & 255); $__astroPHP_M[$t795 + 3] = chr(($t796 >> 24) & 255);
$t797 = $l10; $t798 = $l11; if ($t797 < 0 || $t797 + 4 > $__astroPHP_N) __oob($t797);
$__astroPHP_M[$t797] = chr($t798 & 255); $__astroPHP_M[$t797 + 1] = chr(($t798 >> 8) & 255); $__astroPHP_M[$t797 + 2] = chr(($t798 >> 16) & 255); $__astroPHP_M[$t797 + 3] = chr(($t798 >> 24) & 255);
do {
do {
$t799 = $l1 + 544; if ($t799 < 0 || $t799 + 4 > $__astroPHP_N) __oob($t799);
$l8 = unpack('V', $__astroPHP_M, $t799)[1];
$t800 = $l8 + 8; if ($t800 < 0 || $t800 + 4 > $__astroPHP_N) __oob($t800);
$l7 = unpack('V', $__astroPHP_M, $t800)[1];
$t801 = $l7 + 16; if ($t801 < 0 || $t801 + 4 > $__astroPHP_N) __oob($t801);
$l11 = unpack('V', $__astroPHP_M, $t801)[1];
$t802 = ($l11 >= 8);
if ($t802) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l11 = (($l11 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t803 = $l7; if ($t803 < 0 || $t803 + 4 > $__astroPHP_N) __oob($t803);
$t804 = ($l11 < (unpack('V', $__astroPHP_M, $t803)[1]));
if ($t804) { break 1; }
$t805 = $l7 + 16; $t806 = $l11; if ($t805 < 0 || $t805 + 4 > $__astroPHP_N) __oob($t805);
$__astroPHP_M[$t805] = chr($t806 & 255); $__astroPHP_M[$t805 + 1] = chr(($t806 >> 8) & 255); $__astroPHP_M[$t805 + 2] = chr(($t806 >> 16) & 255); $__astroPHP_M[$t805 + 3] = chr(($t806 >> 24) & 255);
$l1 = $l11;
} while (false);
$l7 = $l1;
$l1 = $l7;
do {
$t807 = $l7;
if ($t807) { break 1; }
$t808 = C1786::f1786($l8, 4, 8);
$l1 = $t808;
} while (false);
$l11 = $l1;
$t809 = ($l11 === 0);
if ($t809) { break 2; }
$t810 = $l11 + 4; $t811 = $l10; if ($t810 < 0 || $t810 + 4 > $__astroPHP_N) __oob($t810);
$__astroPHP_M[$t810] = chr($t811 & 255); $__astroPHP_M[$t810 + 1] = chr(($t811 >> 8) & 255); $__astroPHP_M[$t810 + 2] = chr(($t811 >> 16) & 255); $__astroPHP_M[$t810 + 3] = chr(($t811 >> 24) & 255);
$t812 = $l11; $t813 = 0; if ($t812 < 0 || $t812 + 4 > $__astroPHP_N) __oob($t812);
$__astroPHP_M[$t812] = chr($t813 & 255); $__astroPHP_M[$t812 + 1] = chr(($t813 >> 8) & 255); $__astroPHP_M[$t812 + 2] = chr(($t813 >> 16) & 255); $__astroPHP_M[$t812 + 3] = chr(($t813 >> 24) & 255);
do {
do {
$t814 = $l8 + 8; if ($t814 < 0 || $t814 + 4 > $__astroPHP_N) __oob($t814);
$l10 = unpack('V', $__astroPHP_M, $t814)[1];
$t815 = $l10 + 16; if ($t815 < 0 || $t815 + 4 > $__astroPHP_N) __oob($t815);
$l7 = unpack('V', $__astroPHP_M, $t815)[1];
$t816 = ($l7 >= 36);
if ($t816) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l7 = (($l7 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t817 = $l10; if ($t817 < 0 || $t817 + 4 > $__astroPHP_N) __oob($t817);
$t818 = ($l7 < (unpack('V', $__astroPHP_M, $t817)[1]));
if ($t818) { break 1; }
$t819 = $l10 + 16; $t820 = $l7; if ($t819 < 0 || $t819 + 4 > $__astroPHP_N) __oob($t819);
$__astroPHP_M[$t819] = chr($t820 & 255); $__astroPHP_M[$t819 + 1] = chr(($t820 >> 8) & 255); $__astroPHP_M[$t819 + 2] = chr(($t820 >> 16) & 255); $__astroPHP_M[$t819 + 3] = chr(($t820 >> 24) & 255);
$l1 = $l7;
} while (false);
$l10 = $l1;
$l1 = $l10;
do {
$t821 = $l10;
if ($t821) { break 1; }
$t822 = C1786::f1786($l8, 4, 36);
$l1 = $t822;
} while (false);
$l1 = $l1;
$t823 = ($l1 === 0);
if ($t823) { break 2; }
$l1 = $l1;
$l7 = $l13;
$l6 = $l6;
$l10 = $l11;
$l11 = 1;
$l8 = $l8;
$l5 = $l5;
} while (false);
$l1 = $l1;
$t824 = $l1 + 32; $t825 = 4294967295; if ($t824 < 0 || $t824 + 4 > $__astroPHP_N) __oob($t824);
$__astroPHP_M[$t824] = chr($t825 & 255); $__astroPHP_M[$t824 + 1] = chr(($t825 >> 8) & 255); $__astroPHP_M[$t824 + 2] = chr(($t825 >> 16) & 255); $__astroPHP_M[$t824 + 3] = chr(($t825 >> 24) & 255);
$t826 = $l1 + 28; $t827 = $l5; if ($t826 < 0 || $t826 + 4 > $__astroPHP_N) __oob($t826);
$__astroPHP_M[$t826] = chr($t827 & 255); $__astroPHP_M[$t826 + 1] = chr(($t827 >> 8) & 255); $__astroPHP_M[$t826 + 2] = chr(($t827 >> 16) & 255); $__astroPHP_M[$t826 + 3] = chr(($t827 >> 24) & 255);
$t828 = $l1 + 24; $t829 = $l8; if ($t828 < 0 || $t828 + 4 > $__astroPHP_N) __oob($t828);
$__astroPHP_M[$t828] = chr($t829 & 255); $__astroPHP_M[$t828 + 1] = chr(($t829 >> 8) & 255); $__astroPHP_M[$t828 + 2] = chr(($t829 >> 16) & 255); $__astroPHP_M[$t828 + 3] = chr(($t829 >> 24) & 255);
$l11 = $l11;
$t830 = $l1 + 20; $t831 = $l11; if ($t830 < 0 || $t830 + 4 > $__astroPHP_N) __oob($t830);
$__astroPHP_M[$t830] = chr($t831 & 255); $__astroPHP_M[$t830 + 1] = chr(($t831 >> 8) & 255); $__astroPHP_M[$t830 + 2] = chr(($t831 >> 16) & 255); $__astroPHP_M[$t830 + 3] = chr(($t831 >> 24) & 255);
$t832 = $l1 + 16; $t833 = $l11; if ($t832 < 0 || $t832 + 4 > $__astroPHP_N) __oob($t832);
$__astroPHP_M[$t832] = chr($t833 & 255); $__astroPHP_M[$t832 + 1] = chr(($t833 >> 8) & 255); $__astroPHP_M[$t832 + 2] = chr(($t833 >> 16) & 255); $__astroPHP_M[$t832 + 3] = chr(($t833 >> 24) & 255);
$t834 = $l1 + 12; $t835 = $l10; if ($t834 < 0 || $t834 + 4 > $__astroPHP_N) __oob($t834);
$__astroPHP_M[$t834] = chr($t835 & 255); $__astroPHP_M[$t834 + 1] = chr(($t835 >> 8) & 255); $__astroPHP_M[$t834 + 2] = chr(($t835 >> 16) & 255); $__astroPHP_M[$t834 + 3] = chr(($t835 >> 24) & 255);
$t836 = $l1 + 8; $t837 = $l6; if ($t836 < 0 || $t836 + 4 > $__astroPHP_N) __oob($t836);
$__astroPHP_M[$t836] = chr($t837 & 255); $__astroPHP_M[$t836 + 1] = chr(($t837 >> 8) & 255); $__astroPHP_M[$t836 + 2] = chr(($t837 >> 16) & 255); $__astroPHP_M[$t836 + 3] = chr(($t837 >> 24) & 255);
$t838 = $l1 + 4; $t839 = $l7; if ($t838 < 0 || $t838 + 4 > $__astroPHP_N) __oob($t838);
$__astroPHP_M[$t838] = chr($t839 & 255); $__astroPHP_M[$t838 + 1] = chr(($t839 >> 8) & 255); $__astroPHP_M[$t838 + 2] = chr(($t839 >> 16) & 255); $__astroPHP_M[$t838 + 3] = chr(($t839 >> 24) & 255);
$t840 = $l1; $t841 = $l2; if ($t840 < 0 || $t840 + 4 > $__astroPHP_N) __oob($t840);
$__astroPHP_M[$t840] = chr($t841 & 255); $__astroPHP_M[$t840 + 1] = chr(($t841 >> 8) & 255); $__astroPHP_M[$t840 + 2] = chr(($t841 >> 16) & 255); $__astroPHP_M[$t840 + 3] = chr(($t841 >> 24) & 255);
$t842 = $l0 + 4; $t843 = $l1; if ($t842 < 0 || $t842 + 4 > $__astroPHP_N) __oob($t842);
$__astroPHP_M[$t842] = chr($t843 & 255); $__astroPHP_M[$t842 + 1] = chr(($t843 >> 8) & 255); $__astroPHP_M[$t842 + 2] = chr(($t843 >> 16) & 255); $__astroPHP_M[$t842 + 3] = chr(($t843 >> 24) & 255);
$t844 = $l0; $t845 = 1; if ($t844 < 0 || $t844 + 1 > $__astroPHP_N) __oob($t844);
$__astroPHP_M[$t844] = chr($t845 & 255);
$__astroPHP_G0 = ($l4 + 128) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1898::f1898($l7, $l10, $l11, $l9, 1082352);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
