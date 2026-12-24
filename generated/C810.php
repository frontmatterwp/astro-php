<?php
namespace AstroPHP\Internal\Generated;
final class C810 {
public static function f810($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 112) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
C537::f537(($l4 + 32) & 0xFFFFFFFF, $l0);
$t0 = $l4 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l4 + 28; $t2 = unpack('V', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 48; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l4 + 20; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l4 + 40; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l4 + 12; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l4 + 32; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l4 + 4; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
do {
do {
do {
$t12 = $l0 + 296; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = (((((unpack('P', $__astroPHP_M, $t12)[1]) & 0xFFFFFFFF)) & 255) !== 101);
if ($t13) { break 1; }
$t14 = $l0 + 288; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = $l0 + 548; $t16 = __shru64((unpack('P', $__astroPHP_M, $t14)[1]), 32); if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
C151::f151(($l4 + 32) & 0xFFFFFFFF, $l0);
$t17 = $l4 + 32; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$l11 = unpack('P', $__astroPHP_M, $t17)[1];
$t18 = $l4 + 40; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 296; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l0 + 288; $t22 = $l11; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l4 + 48; $t24 = 0; if ($t23 < 0 || $t23 + 2 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255);
$t25 = $l4 + 32; $t26 = 0; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = C810::f810($l0, ($l11 & 0xFFFFFFFF), $l2, ($l4 + 32) & 0xFFFFFFFF);
$l5 = $t27;
$l6 = 0;
break 2;
} while (false);
$t28 = $l0 + 288; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l7 = unpack('V', $__astroPHP_M, $t28)[1];
do {
$t29 = $l0 + 296; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = ((ord($__astroPHP_M[$t29])) === 109);
if ($t30) { break 1; }
C149::f149($l0, 109);
} while (false);
$t31 = $l0 + 292; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l0 + 548; $t33 = unpack('V', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
C151::f151(($l4 + 32) & 0xFFFFFFFF, $l0);
$t34 = $l4 + 32; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$l11 = unpack('P', $__astroPHP_M, $t34)[1];
$t35 = $l4 + 40; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l0 + 296; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = $l0 + 288; $t39 = $l11; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l0 + 553; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$l5 = ord($__astroPHP_M[$t40]);
$t41 = $l0 + 553; $t42 = $l5 & 127; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255);
C750::f750(($l4 + 80) & 0xFFFFFFFF, $l0);
$t43 = $l0 + 553; $t44 = $l5; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255);
$t45 = $l4 + 104; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = $l4 + 72; $t47 = unpack('P', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l4 + 96; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$t49 = $l4 + 64; $t50 = unpack('P', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
__st64($__astroPHP_M, $t49, $t50);
do {
$t51 = $l0 + 296; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$t52 = ((ord($__astroPHP_M[$t51])) === 132);
if ($t52) { break 1; }
C149::f149($l0, 132);
} while (false);
$t53 = $l0 + 292; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l0 + 548; $t55 = unpack('V', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
C151::f151(($l4 + 32) & 0xFFFFFFFF, $l0);
$t56 = $l4 + 32; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$l11 = unpack('P', $__astroPHP_M, $t56)[1];
$t57 = $l4 + 40; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$t58 = $l0 + 296; $t59 = unpack('P', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$t60 = $l0 + 288; $t61 = $l11; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = $l0 + 548; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l8 = unpack('V', $__astroPHP_M, $t62)[1];
do {
do {
$t63 = $l0 + 544; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l9 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = $l9 + 8; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l6 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l6 + 16; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l10 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = ($l10 >= 44);
if ($t66) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l10 = (($l10 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t67 = $l6; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = ($l10 < (unpack('V', $__astroPHP_M, $t67)[1]));
if ($t68) { break 1; }
$t69 = $l6 + 16; $t70 = $l10; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$l5 = $l10;
} while (false);
$l6 = $l5;
$l5 = $l6;
do {
$t71 = $l6;
if ($t71) { break 1; }
$t72 = C1786::f1786($l9, 4, 44);
$l5 = $t72;
} while (false);
$l5 = $l5;
$t73 = ($l5 === 0);
if ($t73) { break 2; }
$t74 = $l5 + 4; $t75 = $l8; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l5; $t77 = $l7; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l4 + 80; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$t79 = $l5 + 8; $t80 = unpack('P', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$t81 = $l5 + 40; $t82 = 4294967295; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l4 + 88; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
$t84 = $l5 + 16; $t85 = unpack('P', $__astroPHP_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
__st64($__astroPHP_M, $t84, $t85);
$t86 = $l4 + 64; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
$t87 = $l5 + 24; $t88 = unpack('P', $__astroPHP_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
__st64($__astroPHP_M, $t87, $t88);
$t89 = $l4 + 72; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
$t90 = $l5 + 32; $t91 = unpack('P', $__astroPHP_M, $t89)[1]; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
__st64($__astroPHP_M, $t90, $t91);
$l5 = $l5;
$l6 = 1;
} while (false);
$l6 = $l6;
$l7 = $l5;
do {
$t92 = $l3 + 16; if ($t92 < 0 || $t92 + 2 > $__astroPHP_N) __oob($t92);
$l8 = (ord($__astroPHP_M[$t92]) | (ord($__astroPHP_M[$t92 + 1]) << 8));
$t93 = (($l8 & 61438) === 0);
if ($t93) { break 1; }
C401::f401($l0, $l3, 1, 1);
} while (false);
$t94 = $l0 + 548; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l3 = unpack('V', $__astroPHP_M, $t94)[1];
do {
do {
$t95 = $l0 + 544; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l9 = unpack('V', $__astroPHP_M, $t95)[1];
$t96 = $l9 + 8; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l5 = unpack('V', $__astroPHP_M, $t96)[1];
$t97 = $l5 + 16; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l10 = unpack('V', $__astroPHP_M, $t97)[1];
$t98 = ($l10 >= 64);
if ($t98) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l10 = (($l10 + 4294967232) & 0xFFFFFFFF) & 4294967292;
$t99 = $l5; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$t100 = ($l10 < (unpack('V', $__astroPHP_M, $t99)[1]));
if ($t100) { break 1; }
$t101 = $l5 + 16; $t102 = $l10; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$l0 = $l10;
} while (false);
$l5 = $l0;
$l0 = $l5;
do {
$t103 = $l5;
if ($t103) { break 1; }
$t104 = C1786::f1786($l9, 4, 64);
$l0 = $t104;
} while (false);
$l0 = $l0;
$t105 = ($l0 === 0);
if ($t105) { break 1; }
$t106 = $l0 + 4; $t107 = $l3; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l0; $t109 = $l1; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l0 + 8; $t111 = 0; if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255);
$t112 = $l0 + 60; $t113 = $l2; if ($t112 < 0 || $t112 + 1 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255);
$t114 = $l0 + 52; $t115 = 4294967295; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
__st64($__astroPHP_M, $t114, $t115);
$t116 = $l0 + 48; $t117 = $l7; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l0 + 44; $t119 = $l6; if ($t118 < 0 || $t118 + 1 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255);
$t120 = $l0 + 61; $t121 = $l8 & 1; if ($t120 < 0 || $t120 + 1 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255);
$t122 = $l4 + 1; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
$t123 = $l0 + 9; $t124 = unpack('P', $__astroPHP_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
__st64($__astroPHP_M, $t123, $t124);
$t125 = $l4 + 9; if ($t125 < 0 || $t125 + 8 > $__astroPHP_N) __oob($t125);
$t126 = $l0 + 17; $t127 = unpack('P', $__astroPHP_M, $t125)[1]; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
__st64($__astroPHP_M, $t126, $t127);
$t128 = $l4 + 17; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
$t129 = $l0 + 25; $t130 = unpack('P', $__astroPHP_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
__st64($__astroPHP_M, $t129, $t130);
$t131 = $l4 + 24; if ($t131 < 0 || $t131 + 8 > $__astroPHP_N) __oob($t131);
$t132 = $l0 + 32; $t133 = unpack('P', $__astroPHP_M, $t131)[1]; if ($t132 < 0 || $t132 + 8 > $__astroPHP_N) __oob($t132);
__st64($__astroPHP_M, $t132, $t133);
$__astroPHP_G0 = ($l4 + 112) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
