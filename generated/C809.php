<?php
namespace AstroPHP\Internal\Generated;
final class C809 {
public static function f809($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l3 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l10 = unpack('P', $__astroPHP_M, $t0)[1];
do {
$t1 = $l0 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) & 255) === 77);
if ($t2) { break 1; }
C149::f149($l0, 77);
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
C151::f151($l3, $l0);
$t9 = $l3; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l11 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l3 + 8; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l12 = unpack('P', $__astroPHP_M, $t10)[1];
$t11 = $l0 + 296; $t12 = $l12; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l0 + 288; $t14 = $l11; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l0 + 548; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = unpack('V', $__astroPHP_M, $t15)[1];
do {
$t16 = (((($l12 & 0xFFFFFFFF)) & 255) === 109);
if ($t16) { break 1; }
C149::f149($l0, 109);
} while (false);
$t17 = $l0 + 292; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l0 + 548; $t19 = unpack('V', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C151::f151($l3, $l0);
$t20 = $l3; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l12 = unpack('P', $__astroPHP_M, $t20)[1];
$t21 = $l3 + 8; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l0 + 296; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l0 + 288; $t25 = $l12; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l0 + 553; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$l5 = ord($__astroPHP_M[$t26]);
$t27 = $l0 + 553; $t28 = $l5 & 127; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
C750::f750(($l3 + 64) & 0xFFFFFFFF, $l0);
$t29 = $l0 + 553; $t30 = $l5; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
$t31 = $l3 + 88; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$t32 = $l3 + 56; $t33 = unpack('P', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l3 + 80; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l3 + 48; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
do {
$t37 = $l0 + 296; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$t38 = ((ord($__astroPHP_M[$t37])) === 132);
if ($t38) { break 1; }
C149::f149($l0, 132);
} while (false);
$t39 = $l0 + 292; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l0 + 548; $t41 = unpack('V', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
C151::f151($l3, $l0);
$t42 = $l3; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$l12 = unpack('P', $__astroPHP_M, $t42)[1];
$t43 = $l3 + 8; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$t44 = $l0 + 296; $t45 = unpack('P', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
$t46 = $l0 + 288; $t47 = $l12; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l0 + 548; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l6 = unpack('V', $__astroPHP_M, $t48)[1];
do {
do {
$t49 = $l0 + 544; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l7 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l7 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l8 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l8 + 16; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l9 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = ($l9 >= 44);
if ($t52) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l9 = (($l9 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t53 = $l8; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = ($l9 < (unpack('V', $__astroPHP_M, $t53)[1]));
if ($t54) { break 1; }
$t55 = $l8 + 16; $t56 = $l9; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$l5 = $l9;
} while (false);
$l8 = $l5;
$l5 = $l8;
do {
$t57 = $l8;
if ($t57) { break 1; }
$t58 = C1786::f1786($l7, 4, 44);
$l5 = $t58;
} while (false);
do {
$l5 = $l5;
$t59 = ($l5 === 0);
if ($t59) { break 1; }
$t60 = $l5 + 4; $t61 = $l6; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l5; $t63 = ($l11 & 0xFFFFFFFF); if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l3 + 64; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
$t65 = $l5 + 8; $t66 = unpack('P', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
__st64($__astroPHP_M, $t65, $t66);
$t67 = $l5 + 40; $t68 = 4294967295; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l3 + 72; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$t70 = $l5 + 16; $t71 = unpack('P', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$t72 = $l3 + 48; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
$t73 = $l5 + 24; $t74 = unpack('P', $__astroPHP_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
__st64($__astroPHP_M, $t73, $t74);
$t75 = $l3 + 56; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$t76 = $l5 + 32; $t77 = unpack('P', $__astroPHP_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
$t78 = $l5 + 32; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$t79 = $l3 + 32; $t80 = unpack('P', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$t81 = $l5 + 24; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$t82 = $l3 + 24; $t83 = unpack('P', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
__st64($__astroPHP_M, $t82, $t83);
$t84 = $l5 + 16; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
$t85 = $l3 + 16; $t86 = unpack('P', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$t87 = $l5 + 8; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
$t88 = $l3 + 8; $t89 = unpack('P', $__astroPHP_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
__st64($__astroPHP_M, $t88, $t89);
$t90 = $l5 + 40; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = $l3 + 40; $t92 = unpack('V', $__astroPHP_M, $t90)[1]; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l5; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
$t94 = $l3; $t95 = unpack('P', $__astroPHP_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
__st64($__astroPHP_M, $t94, $t95);
do {
$t96 = $l2 + 16; if ($t96 < 0 || $t96 + 2 > $__astroPHP_N) __oob($t96);
$l8 = (ord($__astroPHP_M[$t96]) | (ord($__astroPHP_M[$t96 + 1]) << 8));
$t97 = (($l8 & 61438) === 0);
if ($t97) { break 1; }
C401::f401($l0, $l2, 1, 1);
} while (false);
$t98 = $l0 + 548; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l2 = unpack('V', $__astroPHP_M, $t98)[1];
do {
do {
$t99 = $l0 + 544; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l9 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = $l9 + 8; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l5 = unpack('V', $__astroPHP_M, $t100)[1];
$t101 = $l5 + 16; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l6 = unpack('V', $__astroPHP_M, $t101)[1];
$t102 = ($l6 >= 72);
if ($t102) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l6 = (($l6 + 4294967224) & 0xFFFFFFFF) & 4294967292;
$t103 = $l5; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$t104 = ($l6 < (unpack('V', $__astroPHP_M, $t103)[1]));
if ($t104) { break 1; }
$t105 = $l5 + 16; $t106 = $l6; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$l0 = $l6;
} while (false);
$l5 = $l0;
$l0 = $l5;
do {
$t107 = $l5;
if ($t107) { break 1; }
$t108 = C1786::f1786($l9, 4, 72);
$l0 = $t108;
} while (false);
$l0 = $l0;
$t109 = ($l0 === 0);
if ($t109) { break 1; }
$t110 = $l0 + 4; $t111 = $l2; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l0; $t113 = $l1; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l0 + 12; $t115 = $l4; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l0 + 8; $t117 = $l10; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l0 + 60; $t119 = 4294967295; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
__st64($__astroPHP_M, $t118, $t119);
$t120 = $l0 + 68; $t121 = $l8 & 1; if ($t120 < 0 || $t120 + 1 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255);
$t122 = $l3; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
$t123 = $l0 + 16; $t124 = unpack('P', $__astroPHP_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
__st64($__astroPHP_M, $t123, $t124);
$t125 = $l3 + 8; if ($t125 < 0 || $t125 + 8 > $__astroPHP_N) __oob($t125);
$t126 = $l0 + 24; $t127 = unpack('P', $__astroPHP_M, $t125)[1]; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
__st64($__astroPHP_M, $t126, $t127);
$t128 = $l3 + 16; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
$t129 = $l0 + 32; $t130 = unpack('P', $__astroPHP_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
__st64($__astroPHP_M, $t129, $t130);
$t131 = $l3 + 24; if ($t131 < 0 || $t131 + 8 > $__astroPHP_N) __oob($t131);
$t132 = $l0 + 40; $t133 = unpack('P', $__astroPHP_M, $t131)[1]; if ($t132 < 0 || $t132 + 8 > $__astroPHP_N) __oob($t132);
__st64($__astroPHP_M, $t132, $t133);
$t134 = $l3 + 32; if ($t134 < 0 || $t134 + 8 > $__astroPHP_N) __oob($t134);
$t135 = $l0 + 48; $t136 = unpack('P', $__astroPHP_M, $t134)[1]; if ($t135 < 0 || $t135 + 8 > $__astroPHP_N) __oob($t135);
__st64($__astroPHP_M, $t135, $t136);
$t137 = $l3 + 40; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$t138 = $l0 + 56; $t139 = unpack('V', $__astroPHP_M, $t137)[1]; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255); $__astroPHP_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroPHP_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroPHP_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 96) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
