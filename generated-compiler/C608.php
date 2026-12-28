<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C608 {
public static function f608($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
$t0 = C9150::f9150(($l2 + 44) & 0xFFFFFFFF, 141, 1);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = $l2 + 224; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4;
if ($t3) { break 2; }
} while (false);
$t4 = $l3 + 32; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C101::f101($l0, $l1, $l2, 0, ($l3 + 32) & 0xFFFFFFFF, 0);
C7423::f7423(($l3 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
$t6 = C10471::f10471($l1);
$t7 = $t6;
if ($t7) { break 1; }
$t8 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l1 + 24; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C101::f101(($l3 + 32) & 0xFFFFFFFF, $l1, $l2, 0, unpack('V', $__astroCompiler_M, $t8)[1], unpack('V', $__astroCompiler_M, $t9)[1]);
$t10 = $l3 + 32; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l1 === 4294967294);
if ($t11) { break 2; }
break 3;
} while (false);
$t12 = $l4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C78::f78(($l3 + 32) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t12)[1]);
do {
$t13 = $l3 + 32; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l5 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l5 === 4294967294);
if ($t14) { break 1; }
$t15 = $l3 + 60; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 28; $t17 = unpack('V', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 52; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$t19 = $l0 + 20; $t20 = unpack('P', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l3 + 44; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 12; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l3 + 36; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l0 + 4; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l0; $t28 = $l5; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
break 4;
} while (false);
C7427::f7427(($l3 + 32) & 0xFFFFFFFF, $l2);
do {
$t29 = $l3 + 32; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l5 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = ($l5 === 4294967294);
if ($t30) { break 1; }
$t31 = $l3 + 60; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l0 + 28; $t33 = unpack('V', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l3 + 52; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l0 + 20; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l3 + 44; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 12; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l3 + 36; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 4; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l0; $t44 = $l5; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
break 4;
} while (false);
C7486::f7486(($l3 + 32) & 0xFFFFFFFF, $l2, 123);
do {
$t45 = $l3 + 32; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l5 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = ($l5 === 4294967294);
if ($t46) { break 1; }
$t47 = $l3 + 60; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l0 + 28; $t49 = unpack('V', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l3 + 52; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l0 + 20; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l3 + 44; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l0 + 12; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = $l3 + 36; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l0 + 4; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l0; $t60 = $l5; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
break 4;
} while (false);
$t61 = $l2 + 231; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$t62 = $l2 + 231; $t63 = ((ord($__astroCompiler_M[$t61])) + 2) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255);
C8876::f8876(($l3 + 32) & 0xFFFFFFFF, $l2);
do {
$t64 = $l3 + 32; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l5 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = ($l5 === 4294967294);
if ($t65) { break 1; }
$t66 = $l3 + 60; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = $l0 + 28; $t68 = unpack('V', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l3 + 52; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
$t70 = $l0 + 20; $t71 = unpack('P', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
$t72 = $l3 + 44; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$t73 = $l0 + 12; $t74 = unpack('P', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l3 + 36; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$t76 = $l0 + 4; $t77 = unpack('P', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
$t78 = $l0; $t79 = $l5; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
break 4;
} while (false);
$t80 = $l4; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = $l1 + 24; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
C101::f101(($l3 + 32) & 0xFFFFFFFF, $l1, $l2, 0, unpack('V', $__astroCompiler_M, $t80)[1], unpack('V', $__astroCompiler_M, $t81)[1]);
$t82 = $l3 + 32; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l1 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = ($l1 !== 4294967294);
if ($t83) { break 2; }
$t84 = $l2 + 231; if ($t84 < 0 || $t84 + 1 > $__astroCompiler_N) __oob($t84);
$t85 = $l2 + 231; $t86 = ((ord($__astroCompiler_M[$t84])) + 4294967294) & 0xFFFFFFFF; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255);
C8876::f8876(($l3 + 32) & 0xFFFFFFFF, $l2);
do {
$t87 = $l3 + 32; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l1 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = ($l1 === 4294967294);
if ($t88) { break 1; }
$t89 = $l3 + 60; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = $l0 + 28; $t91 = unpack('V', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l3 + 52; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
$t93 = $l0 + 20; $t94 = unpack('P', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
__st64($__astroCompiler_M, $t93, $t94);
$t95 = $l3 + 44; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l0 + 12; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l3 + 36; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
$t99 = $l0 + 4; $t100 = unpack('P', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
$t101 = $l0; $t102 = $l1; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
break 4;
} while (false);
C7486::f7486(($l3 + 32) & 0xFFFFFFFF, $l2, 125);
$t103 = $l3 + 32; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$l2 = unpack('V', $__astroCompiler_M, $t103)[1];
$t104 = ($l2 === 4294967294);
if ($t104) { break 1; }
$t105 = $l3 + 60; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$t106 = $l0 + 28; $t107 = unpack('V', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l3 + 52; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
$t109 = $l0 + 20; $t110 = unpack('P', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
__st64($__astroCompiler_M, $t109, $t110);
$t111 = $l3 + 44; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l0 + 12; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = $l3 + 36; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
$t115 = $l0 + 4; $t116 = unpack('P', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
$t117 = $l0; $t118 = $l2; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
break 3;
} while (false);
$t119 = $l0; $t120 = 4294967294; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
break 2;
} while (false);
$t121 = $l3 + 60; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$l2 = unpack('V', $__astroCompiler_M, $t121)[1];
$t122 = $l3 + 24; $t123 = $l2; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255); $__astroCompiler_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroCompiler_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroCompiler_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l3 + 52; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
$l6 = unpack('P', $__astroCompiler_M, $t124)[1];
$t125 = $l3 + 16; $t126 = $l6; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
__st64($__astroCompiler_M, $t125, $t126);
$t127 = $l3 + 44; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
$l7 = unpack('P', $__astroCompiler_M, $t127)[1];
$t128 = $l3 + 8; $t129 = $l7; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
__st64($__astroCompiler_M, $t128, $t129);
$t130 = $l3 + 36; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
$l8 = unpack('P', $__astroCompiler_M, $t130)[1];
$t131 = $l3; $t132 = $l8; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
__st64($__astroCompiler_M, $t131, $t132);
$t133 = $l0; $t134 = $l1; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l0 + 4; $t136 = $l8; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
__st64($__astroCompiler_M, $t135, $t136);
$t137 = $l0 + 12; $t138 = $l7; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
__st64($__astroCompiler_M, $t137, $t138);
$t139 = $l0 + 20; $t140 = $l6; if ($t139 < 0 || $t139 + 8 > $__astroCompiler_N) __oob($t139);
__st64($__astroCompiler_M, $t139, $t140);
$t141 = $l0 + 28; $t142 = $l2; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255); $__astroCompiler_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroCompiler_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroCompiler_M[$t141 + 3] = chr(($t142 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
