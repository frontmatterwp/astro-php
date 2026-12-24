<?php
namespace AstroPHP\Internal\Generated;
final class C686 {
public static function f686($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l5 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 103);
if ($t1) { break 1; }
C149::f149($l1, 103);
} while (false);
$t2 = $l1 + 292; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l1 + 548; $t4 = unpack('V', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
C151::f151(($l5 + 16) & 0xFFFFFFFF, $l1);
$t5 = $l5 + 16; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l12 = unpack('P', $__astroPHP_M, $t5)[1];
$t6 = $l5 + 24; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l13 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l1 + 296; $t8 = $l13; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l1 + 288; $t10 = $l12; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$l6 = ($l12 & 0xFFFFFFFF);
do {
do {
do {
$t11 = (((($l13 & 0xFFFFFFFF)) & 255) !== 66);
if ($t11) { break 1; }
do {
$t12 = $l1 + 298; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ((ord($__astroPHP_M[$t12])) !== 1);
if ($t13) { break 1; }
C150::f150($l1, $l6, ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t14 = $l1 + 292; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l1 + 548; $t16 = unpack('V', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
C151::f151(($l5 + 16) & 0xFFFFFFFF, $l1);
$t17 = $l5 + 16; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$l12 = unpack('P', $__astroPHP_M, $t17)[1];
$t18 = $l5 + 24; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l13 = unpack('P', $__astroPHP_M, $t18)[1];
$t19 = $l1 + 296; $t20 = $l13; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l1 + 288; $t22 = $l12; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
do {
$t23 = (((($l13 & 0xFFFFFFFF)) & 255) === 110);
if ($t23) { break 1; }
C149::f149($l1, 110);
} while (false);
$t24 = $l1 + 292; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l1 + 548; $t26 = unpack('V', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
C151::f151(($l5 + 16) & 0xFFFFFFFF, $l1);
$t27 = $l5 + 16; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$l12 = unpack('P', $__astroPHP_M, $t27)[1];
$t28 = $l5 + 24; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l1 + 296; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l1 + 288; $t32 = $l12; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
C235::f235(($l5 + 16) & 0xFFFFFFFF, $l1);
do {
$t33 = $l1 + 296; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$t34 = ((ord($__astroPHP_M[$t33])) === 133);
if ($t34) { break 1; }
C149::f149($l1, 133);
} while (false);
$t35 = $l1 + 292; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l1 + 548; $t37 = unpack('V', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
C151::f151(($l5 + 48) & 0xFFFFFFFF, $l1);
$t38 = $l5 + 48; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$l12 = unpack('P', $__astroPHP_M, $t38)[1];
$t39 = $l5 + 56; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = $l1 + 296; $t41 = unpack('P', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$t42 = $l1 + 288; $t43 = $l12; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l1 + 548; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l7 = unpack('V', $__astroPHP_M, $t44)[1];
do {
do {
$t45 = $l1 + 544; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l8 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l8 + 8; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l9 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l9 + 16; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l10 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = ($l10 >= 44);
if ($t48) { break 1; }
$l11 = 0;
break 2;
} while (false);
$l11 = 0;
$l10 = (($l10 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t49 = $l9; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = ($l10 < (unpack('V', $__astroPHP_M, $t49)[1]));
if ($t50) { break 1; }
$t51 = $l9 + 16; $t52 = $l10; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$l11 = $l10;
} while (false);
$l9 = $l11;
$l11 = $l9;
do {
$t53 = $l9;
if ($t53) { break 1; }
$t54 = C1786::f1786($l8, 4, 44);
$l11 = $t54;
} while (false);
$l11 = $l11;
$t55 = ($l11 === 0);
if ($t55) { break 3; }
$t56 = $l11 + 4; $t57 = $l7; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l11; $t59 = $l6; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l11 + 40; $t61 = 4294967295; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l5 + 16; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$t63 = $l11 + 8; $t64 = unpack('P', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$t65 = $l5 + 24; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
$t66 = $l11 + 16; $t67 = unpack('P', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
$t68 = $l5 + 32; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
$t69 = $l11 + 24; $t70 = unpack('P', $__astroPHP_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
__st64($__astroPHP_M, $t69, $t70);
$t71 = $l5 + 40; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
$t72 = $l11 + 32; $t73 = unpack('P', $__astroPHP_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
__st64($__astroPHP_M, $t72, $t73);
$l11 = $l11;
$l6 = 0;
break 2;
} while (false);
C814::f814(($l5 + 8) & 0xFFFFFFFF, $l1, $l6);
$t74 = $l5 + 12; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l11 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = $l5 + 8; if ($t75 < 0 || $t75 + 1 > $__astroPHP_N) __oob($t75);
$l6 = ord($__astroPHP_M[$t75]);
} while (false);
$l9 = $l6;
$l7 = $l11;
C480::f480($l1);
$t76 = $l1 + 548; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l11 = unpack('V', $__astroPHP_M, $t76)[1];
do {
$t77 = $l1 + 552; if ($t77 < 0 || $t77 + 1 > $__astroPHP_N) __oob($t77);
$t78 = ord($__astroPHP_M[$t77]);
if ($t78) { break 1; }
$t79 = C817::f817($l4, $l11);
$l10 = $t79;
do {
$t80 = $l1 + 328; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l6 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l1 + 320; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = ($l6 !== (unpack('V', $__astroPHP_M, $t81)[1]));
if ($t82) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t83 = $l1 + 324; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = (((unpack('V', $__astroPHP_M, $t83)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t85 = $l10; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l1 + 328; $t87 = ($l6 + 1) & 0xFFFFFFFF; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
} while (false);
do {
do {
$t88 = $l1 + 544; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l8 = unpack('V', $__astroPHP_M, $t88)[1];
$t89 = $l8 + 8; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l6 = unpack('V', $__astroPHP_M, $t89)[1];
$t90 = $l6 + 16; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l10 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = ($l10 >= 52);
if ($t91) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l10 = (($l10 + 4294967244) & 0xFFFFFFFF) & 4294967292;
$t92 = $l6; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$t93 = ($l10 < (unpack('V', $__astroPHP_M, $t92)[1]));
if ($t93) { break 1; }
$t94 = $l6 + 16; $t95 = $l10; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$l1 = $l10;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t96 = $l6;
if ($t96) { break 1; }
$t97 = C1786::f1786($l8, 4, 52);
$l1 = $t97;
} while (false);
$l1 = $l1;
$t98 = ($l1 === 0);
if ($t98) { break 1; }
$t99 = $l1 + 4; $t100 = $l11; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l1; $t102 = $l4; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l3; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$t104 = $l1 + 8; $t105 = unpack('P', $__astroPHP_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
$t106 = $l3 + 8; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
$t107 = $l1 + 16; $t108 = unpack('P', $__astroPHP_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
__st64($__astroPHP_M, $t107, $t108);
$t109 = $l3 + 16; if ($t109 < 0 || $t109 + 8 > $__astroPHP_N) __oob($t109);
$t110 = $l1 + 24; $t111 = unpack('P', $__astroPHP_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
__st64($__astroPHP_M, $t110, $t111);
$t112 = $l3 + 24; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$t113 = $l1 + 32; $t114 = unpack('V', $__astroPHP_M, $t112)[1]; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l1 + 48; $t116 = $l2; if ($t115 < 0 || $t115 + 1 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255);
$t117 = $l1 + 44; $t118 = 4294967295; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l1 + 40; $t120 = $l7; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l1 + 36; $t122 = $l9; if ($t121 < 0 || $t121 + 1 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255);
$t123 = $l0 + 4; $t124 = $l1; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l0; $t126 = 40; if ($t125 < 0 || $t125 + 1 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255);
$__astroPHP_G0 = ($l5 + 64) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
