<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9008 {
public static function f9008($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$l5 = ($l1 + 4) & 0xFFFFFFFF;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$l6 = ($l1 + 16) & 0xFFFFFFFF;
$l7 = ($l1 + 12) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
do {
$t2 = C9150::f9150(($l2 + 44) & 0xFFFFFFFF, 185, 32768);
$t3 = $t2;
if ($t3) { break 1; }
C8874::f8874(($l4 + 16) & 0xFFFFFFFF, $l2, 1204525, 4);
do {
$t4 = $l4 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l8 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l8 === 4294967294);
if ($t5) { break 1; }
$t6 = $l4 + 44; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 28; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 36; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 20; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l4 + 28; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 12; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l4 + 20; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 4; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l0; $t19 = $l8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 5;
} while (false);
C7489::f7489(($l4 + 16) & 0xFFFFFFFF, $l5, $l2);
do {
$t20 = $l4 + 16; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l5 === 4294967294);
if ($t21) { break 1; }
$t22 = $l4 + 44; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l0 + 28; $t24 = unpack('V', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l4 + 36; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l0 + 20; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l4 + 28; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l0 + 12; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l4 + 20; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l0 + 4; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l0; $t35 = $l5; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
break 5;
} while (false);
C7486::f7486(($l4 + 16) & 0xFFFFFFFF, $l2, 32);
do {
$t36 = $l4 + 16; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l5 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = ($l5 === 4294967294);
if ($t37) { break 1; }
$t38 = $l4 + 44; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 28; $t40 = unpack('V', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l4 + 36; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l0 + 20; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l4 + 28; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l0 + 12; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l4 + 20; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l0 + 4; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l0; $t51 = $l5; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
break 5;
} while (false);
C7489::f7489(($l4 + 16) & 0xFFFFFFFF, $l1, $l2);
do {
$t52 = $l4 + 16; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l1 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = ($l1 === 4294967294);
if ($t53) { break 1; }
$t54 = $l4 + 44; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = $l0 + 28; $t56 = unpack('V', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l4 + 36; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l0 + 20; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l4 + 28; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l0 + 12; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l4 + 20; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l0 + 4; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l0; $t67 = $l1; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
break 5;
} while (false);
C7486::f7486(($l4 + 16) & 0xFFFFFFFF, $l2, 32);
do {
$t68 = $l4 + 16; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l1 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = ($l1 === 4294967294);
if ($t69) { break 1; }
$t70 = $l4 + 44; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = $l0 + 28; $t72 = unpack('V', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l4 + 36; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l0 + 20; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l4 + 28; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l0 + 12; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l4 + 20; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l0 + 4; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
$t82 = $l0; $t83 = $l1; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
break 5;
} while (false);
C7489::f7489(($l4 + 16) & 0xFFFFFFFF, $l7, $l2);
do {
$t84 = $l4 + 16; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l1 = unpack('V', $__astroCompiler_M, $t84)[1];
$t85 = ($l1 === 4294967294);
if ($t85) { break 1; }
$t86 = $l4 + 44; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$t87 = $l0 + 28; $t88 = unpack('V', $__astroCompiler_M, $t86)[1]; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l4 + 36; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
$t90 = $l0 + 20; $t91 = unpack('P', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
__st64($__astroCompiler_M, $t90, $t91);
$t92 = $l4 + 28; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
$t93 = $l0 + 12; $t94 = unpack('P', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
__st64($__astroCompiler_M, $t93, $t94);
$t95 = $l4 + 20; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l0 + 4; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l0; $t99 = $l1; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
break 5;
} while (false);
C7476::f7476(($l4 + 16) & 0xFFFFFFFF, $l2, 47, 1);
do {
$t100 = $l4 + 16; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l1 = unpack('V', $__astroCompiler_M, $t100)[1];
$t101 = ($l1 === 4294967294);
if ($t101) { break 1; }
$t102 = $l4 + 44; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$t103 = $l0 + 28; $t104 = unpack('V', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l4 + 36; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$t106 = $l0 + 20; $t107 = unpack('P', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$t108 = $l4 + 28; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
$t109 = $l0 + 12; $t110 = unpack('P', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
__st64($__astroCompiler_M, $t109, $t110);
$t111 = $l4 + 20; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l0 + 4; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = $l0; $t115 = $l1; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
break 5;
} while (false);
C8868::f8868(($l4 + 16) & 0xFFFFFFFF, $l6, $l2, $l3);
do {
$t116 = $l4 + 16; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$l1 = unpack('V', $__astroCompiler_M, $t116)[1];
$t117 = ($l1 === 4294967294);
if ($t117) { break 1; }
$t118 = $l4 + 44; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$t119 = $l0 + 28; $t120 = unpack('V', $__astroCompiler_M, $t118)[1]; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l4 + 36; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
$t122 = $l0 + 20; $t123 = unpack('P', $__astroCompiler_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
__st64($__astroCompiler_M, $t122, $t123);
$t124 = $l4 + 28; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
$t125 = $l0 + 12; $t126 = unpack('P', $__astroCompiler_M, $t124)[1]; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
__st64($__astroCompiler_M, $t125, $t126);
$t127 = $l4 + 20; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
$t128 = $l0 + 4; $t129 = unpack('P', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
__st64($__astroCompiler_M, $t128, $t129);
$t130 = $l0; $t131 = $l1; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255); $__astroCompiler_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroCompiler_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroCompiler_M[$t130 + 3] = chr(($t131 >> 24) & 255);
break 5;
} while (false);
C7486::f7486($l0, $l2, 41);
break 4;
} while (false);
C8874::f8874(($l4 + 16) & 0xFFFFFFFF, $l2, 1204529, 5);
do {
$t132 = $l4 + 16; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l8 = unpack('V', $__astroCompiler_M, $t132)[1];
$t133 = ($l8 === 4294967294);
if ($t133) { break 1; }
$t134 = $l4 + 44; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$t135 = $l0 + 28; $t136 = unpack('V', $__astroCompiler_M, $t134)[1]; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255); $__astroCompiler_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroCompiler_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroCompiler_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l4 + 36; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
$t138 = $l0 + 20; $t139 = unpack('P', $__astroCompiler_M, $t137)[1]; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
__st64($__astroCompiler_M, $t138, $t139);
$t140 = $l4 + 28; if ($t140 < 0 || $t140 + 8 > $__astroCompiler_N) __oob($t140);
$t141 = $l0 + 12; $t142 = unpack('P', $__astroCompiler_M, $t140)[1]; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
__st64($__astroCompiler_M, $t141, $t142);
$t143 = $l4 + 20; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
$t144 = $l0 + 4; $t145 = unpack('P', $__astroCompiler_M, $t143)[1]; if ($t144 < 0 || $t144 + 8 > $__astroCompiler_N) __oob($t144);
__st64($__astroCompiler_M, $t144, $t145);
$t146 = $l0; $t147 = $l8; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
break 4;
} while (false);
C7489::f7489(($l4 + 16) & 0xFFFFFFFF, $l5, $l2);
do {
$t148 = $l4 + 16; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$l5 = unpack('V', $__astroCompiler_M, $t148)[1];
$t149 = ($l5 === 4294967294);
if ($t149) { break 1; }
$t150 = $l4 + 44; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$t151 = $l0 + 28; $t152 = unpack('V', $__astroCompiler_M, $t150)[1]; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l4 + 36; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
$t154 = $l0 + 20; $t155 = unpack('P', $__astroCompiler_M, $t153)[1]; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
__st64($__astroCompiler_M, $t154, $t155);
$t156 = $l4 + 28; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
$t157 = $l0 + 12; $t158 = unpack('P', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
__st64($__astroCompiler_M, $t157, $t158);
$t159 = $l4 + 20; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
$t160 = $l0 + 4; $t161 = unpack('P', $__astroCompiler_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
__st64($__astroCompiler_M, $t160, $t161);
$t162 = $l0; $t163 = $l5; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$__astroCompiler_M[$t162] = chr($t163 & 255); $__astroCompiler_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroCompiler_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroCompiler_M[$t162 + 3] = chr(($t163 >> 24) & 255);
break 4;
} while (false);
C7476::f7476(($l4 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t164 = $l4 + 16; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
$l5 = unpack('V', $__astroCompiler_M, $t164)[1];
$t165 = ($l5 === 4294967294);
if ($t165) { break 1; }
$t166 = $l4 + 44; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$t167 = $l0 + 28; $t168 = unpack('V', $__astroCompiler_M, $t166)[1]; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l4 + 36; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
$t170 = $l0 + 20; $t171 = unpack('P', $__astroCompiler_M, $t169)[1]; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
__st64($__astroCompiler_M, $t170, $t171);
$t172 = $l4 + 28; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
$t173 = $l0 + 12; $t174 = unpack('P', $__astroCompiler_M, $t172)[1]; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
__st64($__astroCompiler_M, $t173, $t174);
$t175 = $l4 + 20; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
$t176 = $l0 + 4; $t177 = unpack('P', $__astroCompiler_M, $t175)[1]; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
__st64($__astroCompiler_M, $t176, $t177);
$t178 = $l0; $t179 = $l5; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$__astroCompiler_M[$t178] = chr($t179 & 255); $__astroCompiler_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroCompiler_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroCompiler_M[$t178 + 3] = chr(($t179 >> 24) & 255);
break 4;
} while (false);
C7489::f7489(($l4 + 16) & 0xFFFFFFFF, $l1, $l2);
do {
$t180 = $l4 + 16; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$l1 = unpack('V', $__astroCompiler_M, $t180)[1];
$t181 = ($l1 === 4294967294);
if ($t181) { break 1; }
$t182 = $l4 + 44; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$t183 = $l0 + 28; $t184 = unpack('V', $__astroCompiler_M, $t182)[1]; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255); $__astroCompiler_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroCompiler_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroCompiler_M[$t183 + 3] = chr(($t184 >> 24) & 255);
$t185 = $l4 + 36; if ($t185 < 0 || $t185 + 8 > $__astroCompiler_N) __oob($t185);
$t186 = $l0 + 20; $t187 = unpack('P', $__astroCompiler_M, $t185)[1]; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
__st64($__astroCompiler_M, $t186, $t187);
$t188 = $l4 + 28; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
$t189 = $l0 + 12; $t190 = unpack('P', $__astroCompiler_M, $t188)[1]; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
__st64($__astroCompiler_M, $t189, $t190);
$t191 = $l4 + 20; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
$t192 = $l0 + 4; $t193 = unpack('P', $__astroCompiler_M, $t191)[1]; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
__st64($__astroCompiler_M, $t192, $t193);
$t194 = $l0; $t195 = $l1; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$__astroCompiler_M[$t194] = chr($t195 & 255); $__astroCompiler_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroCompiler_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroCompiler_M[$t194 + 3] = chr(($t195 >> 24) & 255);
break 4;
} while (false);
C7476::f7476(($l4 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t196 = $l4 + 16; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$l1 = unpack('V', $__astroCompiler_M, $t196)[1];
$t197 = ($l1 === 4294967294);
if ($t197) { break 1; }
$t198 = $l4 + 44; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$t199 = $l0 + 28; $t200 = unpack('V', $__astroCompiler_M, $t198)[1]; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$__astroCompiler_M[$t199] = chr($t200 & 255); $__astroCompiler_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroCompiler_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroCompiler_M[$t199 + 3] = chr(($t200 >> 24) & 255);
$t201 = $l4 + 36; if ($t201 < 0 || $t201 + 8 > $__astroCompiler_N) __oob($t201);
$t202 = $l0 + 20; $t203 = unpack('P', $__astroCompiler_M, $t201)[1]; if ($t202 < 0 || $t202 + 8 > $__astroCompiler_N) __oob($t202);
__st64($__astroCompiler_M, $t202, $t203);
$t204 = $l4 + 28; if ($t204 < 0 || $t204 + 8 > $__astroCompiler_N) __oob($t204);
$t205 = $l0 + 12; $t206 = unpack('P', $__astroCompiler_M, $t204)[1]; if ($t205 < 0 || $t205 + 8 > $__astroCompiler_N) __oob($t205);
__st64($__astroCompiler_M, $t205, $t206);
$t207 = $l4 + 20; if ($t207 < 0 || $t207 + 8 > $__astroCompiler_N) __oob($t207);
$t208 = $l0 + 4; $t209 = unpack('P', $__astroCompiler_M, $t207)[1]; if ($t208 < 0 || $t208 + 8 > $__astroCompiler_N) __oob($t208);
__st64($__astroCompiler_M, $t208, $t209);
$t210 = $l0; $t211 = $l1; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$__astroCompiler_M[$t210] = chr($t211 & 255); $__astroCompiler_M[$t210 + 1] = chr(($t211 >> 8) & 255); $__astroCompiler_M[$t210 + 2] = chr(($t211 >> 16) & 255); $__astroCompiler_M[$t210 + 3] = chr(($t211 >> 24) & 255);
break 4;
} while (false);
C7489::f7489(($l4 + 16) & 0xFFFFFFFF, $l7, $l2);
do {
$t212 = $l4 + 16; if ($t212 < 0 || $t212 + 4 > $__astroCompiler_N) __oob($t212);
$l1 = unpack('V', $__astroCompiler_M, $t212)[1];
$t213 = ($l1 === 4294967294);
if ($t213) { break 1; }
$t214 = $l4 + 44; if ($t214 < 0 || $t214 + 4 > $__astroCompiler_N) __oob($t214);
$t215 = $l0 + 28; $t216 = unpack('V', $__astroCompiler_M, $t214)[1]; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$__astroCompiler_M[$t215] = chr($t216 & 255); $__astroCompiler_M[$t215 + 1] = chr(($t216 >> 8) & 255); $__astroCompiler_M[$t215 + 2] = chr(($t216 >> 16) & 255); $__astroCompiler_M[$t215 + 3] = chr(($t216 >> 24) & 255);
$t217 = $l4 + 36; if ($t217 < 0 || $t217 + 8 > $__astroCompiler_N) __oob($t217);
$t218 = $l0 + 20; $t219 = unpack('P', $__astroCompiler_M, $t217)[1]; if ($t218 < 0 || $t218 + 8 > $__astroCompiler_N) __oob($t218);
__st64($__astroCompiler_M, $t218, $t219);
$t220 = $l4 + 28; if ($t220 < 0 || $t220 + 8 > $__astroCompiler_N) __oob($t220);
$t221 = $l0 + 12; $t222 = unpack('P', $__astroCompiler_M, $t220)[1]; if ($t221 < 0 || $t221 + 8 > $__astroCompiler_N) __oob($t221);
__st64($__astroCompiler_M, $t221, $t222);
$t223 = $l4 + 20; if ($t223 < 0 || $t223 + 8 > $__astroCompiler_N) __oob($t223);
$t224 = $l0 + 4; $t225 = unpack('P', $__astroCompiler_M, $t223)[1]; if ($t224 < 0 || $t224 + 8 > $__astroCompiler_N) __oob($t224);
__st64($__astroCompiler_M, $t224, $t225);
$t226 = $l0; $t227 = $l1; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$__astroCompiler_M[$t226] = chr($t227 & 255); $__astroCompiler_M[$t226 + 1] = chr(($t227 >> 8) & 255); $__astroCompiler_M[$t226 + 2] = chr(($t227 >> 16) & 255); $__astroCompiler_M[$t226 + 3] = chr(($t227 >> 24) & 255);
break 4;
} while (false);
C7476::f7476(($l4 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t228 = $l4 + 16; if ($t228 < 0 || $t228 + 4 > $__astroCompiler_N) __oob($t228);
$l1 = unpack('V', $__astroCompiler_M, $t228)[1];
$t229 = ($l1 === 4294967294);
if ($t229) { break 1; }
$t230 = $l4 + 44; if ($t230 < 0 || $t230 + 4 > $__astroCompiler_N) __oob($t230);
$t231 = $l0 + 28; $t232 = unpack('V', $__astroCompiler_M, $t230)[1]; if ($t231 < 0 || $t231 + 4 > $__astroCompiler_N) __oob($t231);
$__astroCompiler_M[$t231] = chr($t232 & 255); $__astroCompiler_M[$t231 + 1] = chr(($t232 >> 8) & 255); $__astroCompiler_M[$t231 + 2] = chr(($t232 >> 16) & 255); $__astroCompiler_M[$t231 + 3] = chr(($t232 >> 24) & 255);
$t233 = $l4 + 36; if ($t233 < 0 || $t233 + 8 > $__astroCompiler_N) __oob($t233);
$t234 = $l0 + 20; $t235 = unpack('P', $__astroCompiler_M, $t233)[1]; if ($t234 < 0 || $t234 + 8 > $__astroCompiler_N) __oob($t234);
__st64($__astroCompiler_M, $t234, $t235);
$t236 = $l4 + 28; if ($t236 < 0 || $t236 + 8 > $__astroCompiler_N) __oob($t236);
$t237 = $l0 + 12; $t238 = unpack('P', $__astroCompiler_M, $t236)[1]; if ($t237 < 0 || $t237 + 8 > $__astroCompiler_N) __oob($t237);
__st64($__astroCompiler_M, $t237, $t238);
$t239 = $l4 + 20; if ($t239 < 0 || $t239 + 8 > $__astroCompiler_N) __oob($t239);
$t240 = $l0 + 4; $t241 = unpack('P', $__astroCompiler_M, $t239)[1]; if ($t240 < 0 || $t240 + 8 > $__astroCompiler_N) __oob($t240);
__st64($__astroCompiler_M, $t240, $t241);
$t242 = $l0; $t243 = $l1; if ($t242 < 0 || $t242 + 4 > $__astroCompiler_N) __oob($t242);
$__astroCompiler_M[$t242] = chr($t243 & 255); $__astroCompiler_M[$t242 + 1] = chr(($t243 >> 8) & 255); $__astroCompiler_M[$t242 + 2] = chr(($t243 >> 16) & 255); $__astroCompiler_M[$t242 + 3] = chr(($t243 >> 24) & 255);
break 4;
} while (false);
C8868::f8868(($l4 + 16) & 0xFFFFFFFF, $l6, $l2, $l3);
do {
$t244 = $l4 + 16; if ($t244 < 0 || $t244 + 4 > $__astroCompiler_N) __oob($t244);
$l1 = unpack('V', $__astroCompiler_M, $t244)[1];
$t245 = ($l1 === 4294967294);
if ($t245) { break 1; }
$t246 = $l4 + 44; if ($t246 < 0 || $t246 + 4 > $__astroCompiler_N) __oob($t246);
$t247 = $l0 + 28; $t248 = unpack('V', $__astroCompiler_M, $t246)[1]; if ($t247 < 0 || $t247 + 4 > $__astroCompiler_N) __oob($t247);
$__astroCompiler_M[$t247] = chr($t248 & 255); $__astroCompiler_M[$t247 + 1] = chr(($t248 >> 8) & 255); $__astroCompiler_M[$t247 + 2] = chr(($t248 >> 16) & 255); $__astroCompiler_M[$t247 + 3] = chr(($t248 >> 24) & 255);
$t249 = $l4 + 36; if ($t249 < 0 || $t249 + 8 > $__astroCompiler_N) __oob($t249);
$t250 = $l0 + 20; $t251 = unpack('P', $__astroCompiler_M, $t249)[1]; if ($t250 < 0 || $t250 + 8 > $__astroCompiler_N) __oob($t250);
__st64($__astroCompiler_M, $t250, $t251);
$t252 = $l4 + 28; if ($t252 < 0 || $t252 + 8 > $__astroCompiler_N) __oob($t252);
$t253 = $l0 + 12; $t254 = unpack('P', $__astroCompiler_M, $t252)[1]; if ($t253 < 0 || $t253 + 8 > $__astroCompiler_N) __oob($t253);
__st64($__astroCompiler_M, $t253, $t254);
$t255 = $l4 + 20; if ($t255 < 0 || $t255 + 8 > $__astroCompiler_N) __oob($t255);
$t256 = $l0 + 4; $t257 = unpack('P', $__astroCompiler_M, $t255)[1]; if ($t256 < 0 || $t256 + 8 > $__astroCompiler_N) __oob($t256);
__st64($__astroCompiler_M, $t256, $t257);
$t258 = $l0; $t259 = $l1; if ($t258 < 0 || $t258 + 4 > $__astroCompiler_N) __oob($t258);
$__astroCompiler_M[$t258] = chr($t259 & 255); $__astroCompiler_M[$t258 + 1] = chr(($t259 >> 8) & 255); $__astroCompiler_M[$t258 + 2] = chr(($t259 >> 16) & 255); $__astroCompiler_M[$t258 + 3] = chr(($t259 >> 24) & 255);
break 4;
} while (false);
C7486::f7486(($l4 + 16) & 0xFFFFFFFF, $l2, 41);
do {
$t260 = $l4 + 16; if ($t260 < 0 || $t260 + 4 > $__astroCompiler_N) __oob($t260);
$l1 = unpack('V', $__astroCompiler_M, $t260)[1];
$t261 = ($l1 === 4294967294);
if ($t261) { break 1; }
$t262 = $l4 + 44; if ($t262 < 0 || $t262 + 4 > $__astroCompiler_N) __oob($t262);
$t263 = $l0 + 28; $t264 = unpack('V', $__astroCompiler_M, $t262)[1]; if ($t263 < 0 || $t263 + 4 > $__astroCompiler_N) __oob($t263);
$__astroCompiler_M[$t263] = chr($t264 & 255); $__astroCompiler_M[$t263 + 1] = chr(($t264 >> 8) & 255); $__astroCompiler_M[$t263 + 2] = chr(($t264 >> 16) & 255); $__astroCompiler_M[$t263 + 3] = chr(($t264 >> 24) & 255);
$t265 = $l4 + 36; if ($t265 < 0 || $t265 + 8 > $__astroCompiler_N) __oob($t265);
$t266 = $l0 + 20; $t267 = unpack('P', $__astroCompiler_M, $t265)[1]; if ($t266 < 0 || $t266 + 8 > $__astroCompiler_N) __oob($t266);
__st64($__astroCompiler_M, $t266, $t267);
$t268 = $l4 + 28; if ($t268 < 0 || $t268 + 8 > $__astroCompiler_N) __oob($t268);
$t269 = $l0 + 12; $t270 = unpack('P', $__astroCompiler_M, $t268)[1]; if ($t269 < 0 || $t269 + 8 > $__astroCompiler_N) __oob($t269);
__st64($__astroCompiler_M, $t269, $t270);
$t271 = $l4 + 20; if ($t271 < 0 || $t271 + 8 > $__astroCompiler_N) __oob($t271);
$t272 = $l0 + 4; $t273 = unpack('P', $__astroCompiler_M, $t271)[1]; if ($t272 < 0 || $t272 + 8 > $__astroCompiler_N) __oob($t272);
__st64($__astroCompiler_M, $t272, $t273);
$t274 = $l0; $t275 = $l1; if ($t274 < 0 || $t274 + 4 > $__astroCompiler_N) __oob($t274);
$__astroCompiler_M[$t274] = chr($t275 & 255); $__astroCompiler_M[$t274 + 1] = chr(($t275 >> 8) & 255); $__astroCompiler_M[$t274 + 2] = chr(($t275 >> 16) & 255); $__astroCompiler_M[$t274 + 3] = chr(($t275 >> 24) & 255);
break 4;
} while (false);
$t276 = $l0; $t277 = 4294967294; if ($t276 < 0 || $t276 + 4 > $__astroCompiler_N) __oob($t276);
$__astroCompiler_M[$t276] = chr($t277 & 255); $__astroCompiler_M[$t276 + 1] = chr(($t277 >> 8) & 255); $__astroCompiler_M[$t276 + 2] = chr(($t277 >> 16) & 255); $__astroCompiler_M[$t276 + 3] = chr(($t277 >> 24) & 255);
break 3;
} while (false);
$l7 = ($l1 + 16) & 0xFFFFFFFF;
do {
$t278 = C9150::f9150(($l2 + 44) & 0xFFFFFFFF, 185, 32768);
$t279 = $t278;
if ($t279) { break 1; }
C8874::f8874(($l4 + 16) & 0xFFFFFFFF, $l2, 1204534, 4);
do {
$t280 = $l4 + 16; if ($t280 < 0 || $t280 + 4 > $__astroCompiler_N) __oob($t280);
$l6 = unpack('V', $__astroCompiler_M, $t280)[1];
$t281 = ($l6 === 4294967294);
if ($t281) { break 1; }
$t282 = $l4 + 44; if ($t282 < 0 || $t282 + 4 > $__astroCompiler_N) __oob($t282);
$t283 = $l0 + 28; $t284 = unpack('V', $__astroCompiler_M, $t282)[1]; if ($t283 < 0 || $t283 + 4 > $__astroCompiler_N) __oob($t283);
$__astroCompiler_M[$t283] = chr($t284 & 255); $__astroCompiler_M[$t283 + 1] = chr(($t284 >> 8) & 255); $__astroCompiler_M[$t283 + 2] = chr(($t284 >> 16) & 255); $__astroCompiler_M[$t283 + 3] = chr(($t284 >> 24) & 255);
$t285 = $l4 + 36; if ($t285 < 0 || $t285 + 8 > $__astroCompiler_N) __oob($t285);
$t286 = $l0 + 20; $t287 = unpack('P', $__astroCompiler_M, $t285)[1]; if ($t286 < 0 || $t286 + 8 > $__astroCompiler_N) __oob($t286);
__st64($__astroCompiler_M, $t286, $t287);
$t288 = $l4 + 28; if ($t288 < 0 || $t288 + 8 > $__astroCompiler_N) __oob($t288);
$t289 = $l0 + 12; $t290 = unpack('P', $__astroCompiler_M, $t288)[1]; if ($t289 < 0 || $t289 + 8 > $__astroCompiler_N) __oob($t289);
__st64($__astroCompiler_M, $t289, $t290);
$t291 = $l4 + 20; if ($t291 < 0 || $t291 + 8 > $__astroCompiler_N) __oob($t291);
$t292 = $l0 + 4; $t293 = unpack('P', $__astroCompiler_M, $t291)[1]; if ($t292 < 0 || $t292 + 8 > $__astroCompiler_N) __oob($t292);
__st64($__astroCompiler_M, $t292, $t293);
$t294 = $l0; $t295 = $l6; if ($t294 < 0 || $t294 + 4 > $__astroCompiler_N) __oob($t294);
$__astroCompiler_M[$t294] = chr($t295 & 255); $__astroCompiler_M[$t294 + 1] = chr(($t295 >> 8) & 255); $__astroCompiler_M[$t294 + 2] = chr(($t295 >> 16) & 255); $__astroCompiler_M[$t294 + 3] = chr(($t295 >> 24) & 255);
break 4;
} while (false);
C7489::f7489(($l4 + 16) & 0xFFFFFFFF, $l5, $l2);
do {
$t296 = $l4 + 16; if ($t296 < 0 || $t296 + 4 > $__astroCompiler_N) __oob($t296);
$l5 = unpack('V', $__astroCompiler_M, $t296)[1];
$t297 = ($l5 === 4294967294);
if ($t297) { break 1; }
$t298 = $l4 + 44; if ($t298 < 0 || $t298 + 4 > $__astroCompiler_N) __oob($t298);
$t299 = $l0 + 28; $t300 = unpack('V', $__astroCompiler_M, $t298)[1]; if ($t299 < 0 || $t299 + 4 > $__astroCompiler_N) __oob($t299);
$__astroCompiler_M[$t299] = chr($t300 & 255); $__astroCompiler_M[$t299 + 1] = chr(($t300 >> 8) & 255); $__astroCompiler_M[$t299 + 2] = chr(($t300 >> 16) & 255); $__astroCompiler_M[$t299 + 3] = chr(($t300 >> 24) & 255);
$t301 = $l4 + 36; if ($t301 < 0 || $t301 + 8 > $__astroCompiler_N) __oob($t301);
$t302 = $l0 + 20; $t303 = unpack('P', $__astroCompiler_M, $t301)[1]; if ($t302 < 0 || $t302 + 8 > $__astroCompiler_N) __oob($t302);
__st64($__astroCompiler_M, $t302, $t303);
$t304 = $l4 + 28; if ($t304 < 0 || $t304 + 8 > $__astroCompiler_N) __oob($t304);
$t305 = $l0 + 12; $t306 = unpack('P', $__astroCompiler_M, $t304)[1]; if ($t305 < 0 || $t305 + 8 > $__astroCompiler_N) __oob($t305);
__st64($__astroCompiler_M, $t305, $t306);
$t307 = $l4 + 20; if ($t307 < 0 || $t307 + 8 > $__astroCompiler_N) __oob($t307);
$t308 = $l0 + 4; $t309 = unpack('P', $__astroCompiler_M, $t307)[1]; if ($t308 < 0 || $t308 + 8 > $__astroCompiler_N) __oob($t308);
__st64($__astroCompiler_M, $t308, $t309);
$t310 = $l0; $t311 = $l5; if ($t310 < 0 || $t310 + 4 > $__astroCompiler_N) __oob($t310);
$__astroCompiler_M[$t310] = chr($t311 & 255); $__astroCompiler_M[$t310 + 1] = chr(($t311 >> 8) & 255); $__astroCompiler_M[$t310 + 2] = chr(($t311 >> 16) & 255); $__astroCompiler_M[$t310 + 3] = chr(($t311 >> 24) & 255);
break 4;
} while (false);
C7486::f7486(($l4 + 16) & 0xFFFFFFFF, $l2, 32);
do {
$t312 = $l4 + 16; if ($t312 < 0 || $t312 + 4 > $__astroCompiler_N) __oob($t312);
$l5 = unpack('V', $__astroCompiler_M, $t312)[1];
$t313 = ($l5 === 4294967294);
if ($t313) { break 1; }
$t314 = $l4 + 44; if ($t314 < 0 || $t314 + 4 > $__astroCompiler_N) __oob($t314);
$t315 = $l0 + 28; $t316 = unpack('V', $__astroCompiler_M, $t314)[1]; if ($t315 < 0 || $t315 + 4 > $__astroCompiler_N) __oob($t315);
$__astroCompiler_M[$t315] = chr($t316 & 255); $__astroCompiler_M[$t315 + 1] = chr(($t316 >> 8) & 255); $__astroCompiler_M[$t315 + 2] = chr(($t316 >> 16) & 255); $__astroCompiler_M[$t315 + 3] = chr(($t316 >> 24) & 255);
$t317 = $l4 + 36; if ($t317 < 0 || $t317 + 8 > $__astroCompiler_N) __oob($t317);
$t318 = $l0 + 20; $t319 = unpack('P', $__astroCompiler_M, $t317)[1]; if ($t318 < 0 || $t318 + 8 > $__astroCompiler_N) __oob($t318);
__st64($__astroCompiler_M, $t318, $t319);
$t320 = $l4 + 28; if ($t320 < 0 || $t320 + 8 > $__astroCompiler_N) __oob($t320);
$t321 = $l0 + 12; $t322 = unpack('P', $__astroCompiler_M, $t320)[1]; if ($t321 < 0 || $t321 + 8 > $__astroCompiler_N) __oob($t321);
__st64($__astroCompiler_M, $t321, $t322);
$t323 = $l4 + 20; if ($t323 < 0 || $t323 + 8 > $__astroCompiler_N) __oob($t323);
$t324 = $l0 + 4; $t325 = unpack('P', $__astroCompiler_M, $t323)[1]; if ($t324 < 0 || $t324 + 8 > $__astroCompiler_N) __oob($t324);
__st64($__astroCompiler_M, $t324, $t325);
$t326 = $l0; $t327 = $l5; if ($t326 < 0 || $t326 + 4 > $__astroCompiler_N) __oob($t326);
$__astroCompiler_M[$t326] = chr($t327 & 255); $__astroCompiler_M[$t326 + 1] = chr(($t327 >> 8) & 255); $__astroCompiler_M[$t326 + 2] = chr(($t327 >> 16) & 255); $__astroCompiler_M[$t326 + 3] = chr(($t327 >> 24) & 255);
break 4;
} while (false);
$t328 = $l1 + 8; if ($t328 < 0 || $t328 + 4 > $__astroCompiler_N) __oob($t328);
$t329 = $l4 + 12; $t330 = __f32(__fdiv((unpack('g', $__astroCompiler_M, $t328)[1]), (100.0))); if ($t329 < 0 || $t329 + 4 > $__astroCompiler_N) __oob($t329);
__stb($__astroCompiler_M, $t329, pack('g', $t330));
C9151::f9151(($l4 + 16) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF, $l2);
do {
$t331 = $l4 + 16; if ($t331 < 0 || $t331 + 4 > $__astroCompiler_N) __oob($t331);
$l5 = unpack('V', $__astroCompiler_M, $t331)[1];
$t332 = ($l5 === 4294967294);
if ($t332) { break 1; }
$t333 = $l4 + 44; if ($t333 < 0 || $t333 + 4 > $__astroCompiler_N) __oob($t333);
$t334 = $l0 + 28; $t335 = unpack('V', $__astroCompiler_M, $t333)[1]; if ($t334 < 0 || $t334 + 4 > $__astroCompiler_N) __oob($t334);
$__astroCompiler_M[$t334] = chr($t335 & 255); $__astroCompiler_M[$t334 + 1] = chr(($t335 >> 8) & 255); $__astroCompiler_M[$t334 + 2] = chr(($t335 >> 16) & 255); $__astroCompiler_M[$t334 + 3] = chr(($t335 >> 24) & 255);
$t336 = $l4 + 36; if ($t336 < 0 || $t336 + 8 > $__astroCompiler_N) __oob($t336);
$t337 = $l0 + 20; $t338 = unpack('P', $__astroCompiler_M, $t336)[1]; if ($t337 < 0 || $t337 + 8 > $__astroCompiler_N) __oob($t337);
__st64($__astroCompiler_M, $t337, $t338);
$t339 = $l4 + 28; if ($t339 < 0 || $t339 + 8 > $__astroCompiler_N) __oob($t339);
$t340 = $l0 + 12; $t341 = unpack('P', $__astroCompiler_M, $t339)[1]; if ($t340 < 0 || $t340 + 8 > $__astroCompiler_N) __oob($t340);
__st64($__astroCompiler_M, $t340, $t341);
$t342 = $l4 + 20; if ($t342 < 0 || $t342 + 8 > $__astroCompiler_N) __oob($t342);
$t343 = $l0 + 4; $t344 = unpack('P', $__astroCompiler_M, $t342)[1]; if ($t343 < 0 || $t343 + 8 > $__astroCompiler_N) __oob($t343);
__st64($__astroCompiler_M, $t343, $t344);
$t345 = $l0; $t346 = $l5; if ($t345 < 0 || $t345 + 4 > $__astroCompiler_N) __oob($t345);
$__astroCompiler_M[$t345] = chr($t346 & 255); $__astroCompiler_M[$t345 + 1] = chr(($t346 >> 8) & 255); $__astroCompiler_M[$t345 + 2] = chr(($t346 >> 16) & 255); $__astroCompiler_M[$t345 + 3] = chr(($t346 >> 24) & 255);
break 4;
} while (false);
C7486::f7486(($l4 + 16) & 0xFFFFFFFF, $l2, 32);
do {
$t347 = $l4 + 16; if ($t347 < 0 || $t347 + 4 > $__astroCompiler_N) __oob($t347);
$l5 = unpack('V', $__astroCompiler_M, $t347)[1];
$t348 = ($l5 === 4294967294);
if ($t348) { break 1; }
$t349 = $l4 + 44; if ($t349 < 0 || $t349 + 4 > $__astroCompiler_N) __oob($t349);
$t350 = $l0 + 28; $t351 = unpack('V', $__astroCompiler_M, $t349)[1]; if ($t350 < 0 || $t350 + 4 > $__astroCompiler_N) __oob($t350);
$__astroCompiler_M[$t350] = chr($t351 & 255); $__astroCompiler_M[$t350 + 1] = chr(($t351 >> 8) & 255); $__astroCompiler_M[$t350 + 2] = chr(($t351 >> 16) & 255); $__astroCompiler_M[$t350 + 3] = chr(($t351 >> 24) & 255);
$t352 = $l4 + 36; if ($t352 < 0 || $t352 + 8 > $__astroCompiler_N) __oob($t352);
$t353 = $l0 + 20; $t354 = unpack('P', $__astroCompiler_M, $t352)[1]; if ($t353 < 0 || $t353 + 8 > $__astroCompiler_N) __oob($t353);
__st64($__astroCompiler_M, $t353, $t354);
$t355 = $l4 + 28; if ($t355 < 0 || $t355 + 8 > $__astroCompiler_N) __oob($t355);
$t356 = $l0 + 12; $t357 = unpack('P', $__astroCompiler_M, $t355)[1]; if ($t356 < 0 || $t356 + 8 > $__astroCompiler_N) __oob($t356);
__st64($__astroCompiler_M, $t356, $t357);
$t358 = $l4 + 20; if ($t358 < 0 || $t358 + 8 > $__astroCompiler_N) __oob($t358);
$t359 = $l0 + 4; $t360 = unpack('P', $__astroCompiler_M, $t358)[1]; if ($t359 < 0 || $t359 + 8 > $__astroCompiler_N) __oob($t359);
__st64($__astroCompiler_M, $t359, $t360);
$t361 = $l0; $t362 = $l5; if ($t361 < 0 || $t361 + 4 > $__astroCompiler_N) __oob($t361);
$__astroCompiler_M[$t361] = chr($t362 & 255); $__astroCompiler_M[$t361 + 1] = chr(($t362 >> 8) & 255); $__astroCompiler_M[$t361 + 2] = chr(($t362 >> 16) & 255); $__astroCompiler_M[$t361 + 3] = chr(($t362 >> 24) & 255);
break 4;
} while (false);
$t363 = $l1 + 12; if ($t363 < 0 || $t363 + 4 > $__astroCompiler_N) __oob($t363);
$t364 = $l4 + 12; $t365 = __f32(__fdiv((unpack('g', $__astroCompiler_M, $t363)[1]), (100.0))); if ($t364 < 0 || $t364 + 4 > $__astroCompiler_N) __oob($t364);
__stb($__astroCompiler_M, $t364, pack('g', $t365));
C9151::f9151(($l4 + 16) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF, $l2);
do {
$t366 = $l4 + 16; if ($t366 < 0 || $t366 + 4 > $__astroCompiler_N) __oob($t366);
$l1 = unpack('V', $__astroCompiler_M, $t366)[1];
$t367 = ($l1 === 4294967294);
if ($t367) { break 1; }
$t368 = $l4 + 44; if ($t368 < 0 || $t368 + 4 > $__astroCompiler_N) __oob($t368);
$t369 = $l0 + 28; $t370 = unpack('V', $__astroCompiler_M, $t368)[1]; if ($t369 < 0 || $t369 + 4 > $__astroCompiler_N) __oob($t369);
$__astroCompiler_M[$t369] = chr($t370 & 255); $__astroCompiler_M[$t369 + 1] = chr(($t370 >> 8) & 255); $__astroCompiler_M[$t369 + 2] = chr(($t370 >> 16) & 255); $__astroCompiler_M[$t369 + 3] = chr(($t370 >> 24) & 255);
$t371 = $l4 + 36; if ($t371 < 0 || $t371 + 8 > $__astroCompiler_N) __oob($t371);
$t372 = $l0 + 20; $t373 = unpack('P', $__astroCompiler_M, $t371)[1]; if ($t372 < 0 || $t372 + 8 > $__astroCompiler_N) __oob($t372);
__st64($__astroCompiler_M, $t372, $t373);
$t374 = $l4 + 28; if ($t374 < 0 || $t374 + 8 > $__astroCompiler_N) __oob($t374);
$t375 = $l0 + 12; $t376 = unpack('P', $__astroCompiler_M, $t374)[1]; if ($t375 < 0 || $t375 + 8 > $__astroCompiler_N) __oob($t375);
__st64($__astroCompiler_M, $t375, $t376);
$t377 = $l4 + 20; if ($t377 < 0 || $t377 + 8 > $__astroCompiler_N) __oob($t377);
$t378 = $l0 + 4; $t379 = unpack('P', $__astroCompiler_M, $t377)[1]; if ($t378 < 0 || $t378 + 8 > $__astroCompiler_N) __oob($t378);
__st64($__astroCompiler_M, $t378, $t379);
$t380 = $l0; $t381 = $l1; if ($t380 < 0 || $t380 + 4 > $__astroCompiler_N) __oob($t380);
$__astroCompiler_M[$t380] = chr($t381 & 255); $__astroCompiler_M[$t380 + 1] = chr(($t381 >> 8) & 255); $__astroCompiler_M[$t380 + 2] = chr(($t381 >> 16) & 255); $__astroCompiler_M[$t380 + 3] = chr(($t381 >> 24) & 255);
break 4;
} while (false);
C7476::f7476(($l4 + 16) & 0xFFFFFFFF, $l2, 47, 1);
do {
$t382 = $l4 + 16; if ($t382 < 0 || $t382 + 4 > $__astroCompiler_N) __oob($t382);
$l1 = unpack('V', $__astroCompiler_M, $t382)[1];
$t383 = ($l1 === 4294967294);
if ($t383) { break 1; }
$t384 = $l4 + 44; if ($t384 < 0 || $t384 + 4 > $__astroCompiler_N) __oob($t384);
$t385 = $l0 + 28; $t386 = unpack('V', $__astroCompiler_M, $t384)[1]; if ($t385 < 0 || $t385 + 4 > $__astroCompiler_N) __oob($t385);
$__astroCompiler_M[$t385] = chr($t386 & 255); $__astroCompiler_M[$t385 + 1] = chr(($t386 >> 8) & 255); $__astroCompiler_M[$t385 + 2] = chr(($t386 >> 16) & 255); $__astroCompiler_M[$t385 + 3] = chr(($t386 >> 24) & 255);
$t387 = $l4 + 36; if ($t387 < 0 || $t387 + 8 > $__astroCompiler_N) __oob($t387);
$t388 = $l0 + 20; $t389 = unpack('P', $__astroCompiler_M, $t387)[1]; if ($t388 < 0 || $t388 + 8 > $__astroCompiler_N) __oob($t388);
__st64($__astroCompiler_M, $t388, $t389);
$t390 = $l4 + 28; if ($t390 < 0 || $t390 + 8 > $__astroCompiler_N) __oob($t390);
$t391 = $l0 + 12; $t392 = unpack('P', $__astroCompiler_M, $t390)[1]; if ($t391 < 0 || $t391 + 8 > $__astroCompiler_N) __oob($t391);
__st64($__astroCompiler_M, $t391, $t392);
$t393 = $l4 + 20; if ($t393 < 0 || $t393 + 8 > $__astroCompiler_N) __oob($t393);
$t394 = $l0 + 4; $t395 = unpack('P', $__astroCompiler_M, $t393)[1]; if ($t394 < 0 || $t394 + 8 > $__astroCompiler_N) __oob($t394);
__st64($__astroCompiler_M, $t394, $t395);
$t396 = $l0; $t397 = $l1; if ($t396 < 0 || $t396 + 4 > $__astroCompiler_N) __oob($t396);
$__astroCompiler_M[$t396] = chr($t397 & 255); $__astroCompiler_M[$t396 + 1] = chr(($t397 >> 8) & 255); $__astroCompiler_M[$t396 + 2] = chr(($t397 >> 16) & 255); $__astroCompiler_M[$t396 + 3] = chr(($t397 >> 24) & 255);
break 4;
} while (false);
C8868::f8868(($l4 + 16) & 0xFFFFFFFF, $l7, $l2, $l3);
do {
$t398 = $l4 + 16; if ($t398 < 0 || $t398 + 4 > $__astroCompiler_N) __oob($t398);
$l1 = unpack('V', $__astroCompiler_M, $t398)[1];
$t399 = ($l1 === 4294967294);
if ($t399) { break 1; }
$t400 = $l4 + 44; if ($t400 < 0 || $t400 + 4 > $__astroCompiler_N) __oob($t400);
$t401 = $l0 + 28; $t402 = unpack('V', $__astroCompiler_M, $t400)[1]; if ($t401 < 0 || $t401 + 4 > $__astroCompiler_N) __oob($t401);
$__astroCompiler_M[$t401] = chr($t402 & 255); $__astroCompiler_M[$t401 + 1] = chr(($t402 >> 8) & 255); $__astroCompiler_M[$t401 + 2] = chr(($t402 >> 16) & 255); $__astroCompiler_M[$t401 + 3] = chr(($t402 >> 24) & 255);
$t403 = $l4 + 36; if ($t403 < 0 || $t403 + 8 > $__astroCompiler_N) __oob($t403);
$t404 = $l0 + 20; $t405 = unpack('P', $__astroCompiler_M, $t403)[1]; if ($t404 < 0 || $t404 + 8 > $__astroCompiler_N) __oob($t404);
__st64($__astroCompiler_M, $t404, $t405);
$t406 = $l4 + 28; if ($t406 < 0 || $t406 + 8 > $__astroCompiler_N) __oob($t406);
$t407 = $l0 + 12; $t408 = unpack('P', $__astroCompiler_M, $t406)[1]; if ($t407 < 0 || $t407 + 8 > $__astroCompiler_N) __oob($t407);
__st64($__astroCompiler_M, $t407, $t408);
$t409 = $l4 + 20; if ($t409 < 0 || $t409 + 8 > $__astroCompiler_N) __oob($t409);
$t410 = $l0 + 4; $t411 = unpack('P', $__astroCompiler_M, $t409)[1]; if ($t410 < 0 || $t410 + 8 > $__astroCompiler_N) __oob($t410);
__st64($__astroCompiler_M, $t410, $t411);
$t412 = $l0; $t413 = $l1; if ($t412 < 0 || $t412 + 4 > $__astroCompiler_N) __oob($t412);
$__astroCompiler_M[$t412] = chr($t413 & 255); $__astroCompiler_M[$t412 + 1] = chr(($t413 >> 8) & 255); $__astroCompiler_M[$t412 + 2] = chr(($t413 >> 16) & 255); $__astroCompiler_M[$t412 + 3] = chr(($t413 >> 24) & 255);
break 4;
} while (false);
C7486::f7486($l0, $l2, 41);
break 3;
} while (false);
C8874::f8874(($l4 + 16) & 0xFFFFFFFF, $l2, 1204538, 5);
do {
$t414 = $l4 + 16; if ($t414 < 0 || $t414 + 4 > $__astroCompiler_N) __oob($t414);
$l6 = unpack('V', $__astroCompiler_M, $t414)[1];
$t415 = ($l6 === 4294967294);
if ($t415) { break 1; }
$t416 = $l4 + 44; if ($t416 < 0 || $t416 + 4 > $__astroCompiler_N) __oob($t416);
$t417 = $l0 + 28; $t418 = unpack('V', $__astroCompiler_M, $t416)[1]; if ($t417 < 0 || $t417 + 4 > $__astroCompiler_N) __oob($t417);
$__astroCompiler_M[$t417] = chr($t418 & 255); $__astroCompiler_M[$t417 + 1] = chr(($t418 >> 8) & 255); $__astroCompiler_M[$t417 + 2] = chr(($t418 >> 16) & 255); $__astroCompiler_M[$t417 + 3] = chr(($t418 >> 24) & 255);
$t419 = $l4 + 36; if ($t419 < 0 || $t419 + 8 > $__astroCompiler_N) __oob($t419);
$t420 = $l0 + 20; $t421 = unpack('P', $__astroCompiler_M, $t419)[1]; if ($t420 < 0 || $t420 + 8 > $__astroCompiler_N) __oob($t420);
__st64($__astroCompiler_M, $t420, $t421);
$t422 = $l4 + 28; if ($t422 < 0 || $t422 + 8 > $__astroCompiler_N) __oob($t422);
$t423 = $l0 + 12; $t424 = unpack('P', $__astroCompiler_M, $t422)[1]; if ($t423 < 0 || $t423 + 8 > $__astroCompiler_N) __oob($t423);
__st64($__astroCompiler_M, $t423, $t424);
$t425 = $l4 + 20; if ($t425 < 0 || $t425 + 8 > $__astroCompiler_N) __oob($t425);
$t426 = $l0 + 4; $t427 = unpack('P', $__astroCompiler_M, $t425)[1]; if ($t426 < 0 || $t426 + 8 > $__astroCompiler_N) __oob($t426);
__st64($__astroCompiler_M, $t426, $t427);
$t428 = $l0; $t429 = $l6; if ($t428 < 0 || $t428 + 4 > $__astroCompiler_N) __oob($t428);
$__astroCompiler_M[$t428] = chr($t429 & 255); $__astroCompiler_M[$t428 + 1] = chr(($t429 >> 8) & 255); $__astroCompiler_M[$t428 + 2] = chr(($t429 >> 16) & 255); $__astroCompiler_M[$t428 + 3] = chr(($t429 >> 24) & 255);
break 3;
} while (false);
C7489::f7489(($l4 + 16) & 0xFFFFFFFF, $l5, $l2);
do {
$t430 = $l4 + 16; if ($t430 < 0 || $t430 + 4 > $__astroCompiler_N) __oob($t430);
$l5 = unpack('V', $__astroCompiler_M, $t430)[1];
$t431 = ($l5 === 4294967294);
if ($t431) { break 1; }
$t432 = $l4 + 44; if ($t432 < 0 || $t432 + 4 > $__astroCompiler_N) __oob($t432);
$t433 = $l0 + 28; $t434 = unpack('V', $__astroCompiler_M, $t432)[1]; if ($t433 < 0 || $t433 + 4 > $__astroCompiler_N) __oob($t433);
$__astroCompiler_M[$t433] = chr($t434 & 255); $__astroCompiler_M[$t433 + 1] = chr(($t434 >> 8) & 255); $__astroCompiler_M[$t433 + 2] = chr(($t434 >> 16) & 255); $__astroCompiler_M[$t433 + 3] = chr(($t434 >> 24) & 255);
$t435 = $l4 + 36; if ($t435 < 0 || $t435 + 8 > $__astroCompiler_N) __oob($t435);
$t436 = $l0 + 20; $t437 = unpack('P', $__astroCompiler_M, $t435)[1]; if ($t436 < 0 || $t436 + 8 > $__astroCompiler_N) __oob($t436);
__st64($__astroCompiler_M, $t436, $t437);
$t438 = $l4 + 28; if ($t438 < 0 || $t438 + 8 > $__astroCompiler_N) __oob($t438);
$t439 = $l0 + 12; $t440 = unpack('P', $__astroCompiler_M, $t438)[1]; if ($t439 < 0 || $t439 + 8 > $__astroCompiler_N) __oob($t439);
__st64($__astroCompiler_M, $t439, $t440);
$t441 = $l4 + 20; if ($t441 < 0 || $t441 + 8 > $__astroCompiler_N) __oob($t441);
$t442 = $l0 + 4; $t443 = unpack('P', $__astroCompiler_M, $t441)[1]; if ($t442 < 0 || $t442 + 8 > $__astroCompiler_N) __oob($t442);
__st64($__astroCompiler_M, $t442, $t443);
$t444 = $l0; $t445 = $l5; if ($t444 < 0 || $t444 + 4 > $__astroCompiler_N) __oob($t444);
$__astroCompiler_M[$t444] = chr($t445 & 255); $__astroCompiler_M[$t444 + 1] = chr(($t445 >> 8) & 255); $__astroCompiler_M[$t444 + 2] = chr(($t445 >> 16) & 255); $__astroCompiler_M[$t444 + 3] = chr(($t445 >> 24) & 255);
break 3;
} while (false);
C7476::f7476(($l4 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t446 = $l4 + 16; if ($t446 < 0 || $t446 + 4 > $__astroCompiler_N) __oob($t446);
$l5 = unpack('V', $__astroCompiler_M, $t446)[1];
$t447 = ($l5 === 4294967294);
if ($t447) { break 1; }
$t448 = $l4 + 44; if ($t448 < 0 || $t448 + 4 > $__astroCompiler_N) __oob($t448);
$t449 = $l0 + 28; $t450 = unpack('V', $__astroCompiler_M, $t448)[1]; if ($t449 < 0 || $t449 + 4 > $__astroCompiler_N) __oob($t449);
$__astroCompiler_M[$t449] = chr($t450 & 255); $__astroCompiler_M[$t449 + 1] = chr(($t450 >> 8) & 255); $__astroCompiler_M[$t449 + 2] = chr(($t450 >> 16) & 255); $__astroCompiler_M[$t449 + 3] = chr(($t450 >> 24) & 255);
$t451 = $l4 + 36; if ($t451 < 0 || $t451 + 8 > $__astroCompiler_N) __oob($t451);
$t452 = $l0 + 20; $t453 = unpack('P', $__astroCompiler_M, $t451)[1]; if ($t452 < 0 || $t452 + 8 > $__astroCompiler_N) __oob($t452);
__st64($__astroCompiler_M, $t452, $t453);
$t454 = $l4 + 28; if ($t454 < 0 || $t454 + 8 > $__astroCompiler_N) __oob($t454);
$t455 = $l0 + 12; $t456 = unpack('P', $__astroCompiler_M, $t454)[1]; if ($t455 < 0 || $t455 + 8 > $__astroCompiler_N) __oob($t455);
__st64($__astroCompiler_M, $t455, $t456);
$t457 = $l4 + 20; if ($t457 < 0 || $t457 + 8 > $__astroCompiler_N) __oob($t457);
$t458 = $l0 + 4; $t459 = unpack('P', $__astroCompiler_M, $t457)[1]; if ($t458 < 0 || $t458 + 8 > $__astroCompiler_N) __oob($t458);
__st64($__astroCompiler_M, $t458, $t459);
$t460 = $l0; $t461 = $l5; if ($t460 < 0 || $t460 + 4 > $__astroCompiler_N) __oob($t460);
$__astroCompiler_M[$t460] = chr($t461 & 255); $__astroCompiler_M[$t460 + 1] = chr(($t461 >> 8) & 255); $__astroCompiler_M[$t460 + 2] = chr(($t461 >> 16) & 255); $__astroCompiler_M[$t460 + 3] = chr(($t461 >> 24) & 255);
break 3;
} while (false);
$t462 = $l1 + 8; if ($t462 < 0 || $t462 + 4 > $__astroCompiler_N) __oob($t462);
$t463 = $l4 + 12; $t464 = __f32(__fdiv((unpack('g', $__astroCompiler_M, $t462)[1]), (100.0))); if ($t463 < 0 || $t463 + 4 > $__astroCompiler_N) __oob($t463);
__stb($__astroCompiler_M, $t463, pack('g', $t464));
C9151::f9151(($l4 + 16) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF, $l2);
do {
$t465 = $l4 + 16; if ($t465 < 0 || $t465 + 4 > $__astroCompiler_N) __oob($t465);
$l5 = unpack('V', $__astroCompiler_M, $t465)[1];
$t466 = ($l5 === 4294967294);
if ($t466) { break 1; }
$t467 = $l4 + 44; if ($t467 < 0 || $t467 + 4 > $__astroCompiler_N) __oob($t467);
$t468 = $l0 + 28; $t469 = unpack('V', $__astroCompiler_M, $t467)[1]; if ($t468 < 0 || $t468 + 4 > $__astroCompiler_N) __oob($t468);
$__astroCompiler_M[$t468] = chr($t469 & 255); $__astroCompiler_M[$t468 + 1] = chr(($t469 >> 8) & 255); $__astroCompiler_M[$t468 + 2] = chr(($t469 >> 16) & 255); $__astroCompiler_M[$t468 + 3] = chr(($t469 >> 24) & 255);
$t470 = $l4 + 36; if ($t470 < 0 || $t470 + 8 > $__astroCompiler_N) __oob($t470);
$t471 = $l0 + 20; $t472 = unpack('P', $__astroCompiler_M, $t470)[1]; if ($t471 < 0 || $t471 + 8 > $__astroCompiler_N) __oob($t471);
__st64($__astroCompiler_M, $t471, $t472);
$t473 = $l4 + 28; if ($t473 < 0 || $t473 + 8 > $__astroCompiler_N) __oob($t473);
$t474 = $l0 + 12; $t475 = unpack('P', $__astroCompiler_M, $t473)[1]; if ($t474 < 0 || $t474 + 8 > $__astroCompiler_N) __oob($t474);
__st64($__astroCompiler_M, $t474, $t475);
$t476 = $l4 + 20; if ($t476 < 0 || $t476 + 8 > $__astroCompiler_N) __oob($t476);
$t477 = $l0 + 4; $t478 = unpack('P', $__astroCompiler_M, $t476)[1]; if ($t477 < 0 || $t477 + 8 > $__astroCompiler_N) __oob($t477);
__st64($__astroCompiler_M, $t477, $t478);
$t479 = $l0; $t480 = $l5; if ($t479 < 0 || $t479 + 4 > $__astroCompiler_N) __oob($t479);
$__astroCompiler_M[$t479] = chr($t480 & 255); $__astroCompiler_M[$t479 + 1] = chr(($t480 >> 8) & 255); $__astroCompiler_M[$t479 + 2] = chr(($t480 >> 16) & 255); $__astroCompiler_M[$t479 + 3] = chr(($t480 >> 24) & 255);
break 3;
} while (false);
C7476::f7476(($l4 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t481 = $l4 + 16; if ($t481 < 0 || $t481 + 4 > $__astroCompiler_N) __oob($t481);
$l5 = unpack('V', $__astroCompiler_M, $t481)[1];
$t482 = ($l5 === 4294967294);
if ($t482) { break 1; }
$t483 = $l4 + 44; if ($t483 < 0 || $t483 + 4 > $__astroCompiler_N) __oob($t483);
$t484 = $l0 + 28; $t485 = unpack('V', $__astroCompiler_M, $t483)[1]; if ($t484 < 0 || $t484 + 4 > $__astroCompiler_N) __oob($t484);
$__astroCompiler_M[$t484] = chr($t485 & 255); $__astroCompiler_M[$t484 + 1] = chr(($t485 >> 8) & 255); $__astroCompiler_M[$t484 + 2] = chr(($t485 >> 16) & 255); $__astroCompiler_M[$t484 + 3] = chr(($t485 >> 24) & 255);
$t486 = $l4 + 36; if ($t486 < 0 || $t486 + 8 > $__astroCompiler_N) __oob($t486);
$t487 = $l0 + 20; $t488 = unpack('P', $__astroCompiler_M, $t486)[1]; if ($t487 < 0 || $t487 + 8 > $__astroCompiler_N) __oob($t487);
__st64($__astroCompiler_M, $t487, $t488);
$t489 = $l4 + 28; if ($t489 < 0 || $t489 + 8 > $__astroCompiler_N) __oob($t489);
$t490 = $l0 + 12; $t491 = unpack('P', $__astroCompiler_M, $t489)[1]; if ($t490 < 0 || $t490 + 8 > $__astroCompiler_N) __oob($t490);
__st64($__astroCompiler_M, $t490, $t491);
$t492 = $l4 + 20; if ($t492 < 0 || $t492 + 8 > $__astroCompiler_N) __oob($t492);
$t493 = $l0 + 4; $t494 = unpack('P', $__astroCompiler_M, $t492)[1]; if ($t493 < 0 || $t493 + 8 > $__astroCompiler_N) __oob($t493);
__st64($__astroCompiler_M, $t493, $t494);
$t495 = $l0; $t496 = $l5; if ($t495 < 0 || $t495 + 4 > $__astroCompiler_N) __oob($t495);
$__astroCompiler_M[$t495] = chr($t496 & 255); $__astroCompiler_M[$t495 + 1] = chr(($t496 >> 8) & 255); $__astroCompiler_M[$t495 + 2] = chr(($t496 >> 16) & 255); $__astroCompiler_M[$t495 + 3] = chr(($t496 >> 24) & 255);
break 3;
} while (false);
$t497 = $l1 + 12; if ($t497 < 0 || $t497 + 4 > $__astroCompiler_N) __oob($t497);
$t498 = $l4 + 12; $t499 = __f32(__fdiv((unpack('g', $__astroCompiler_M, $t497)[1]), (100.0))); if ($t498 < 0 || $t498 + 4 > $__astroCompiler_N) __oob($t498);
__stb($__astroCompiler_M, $t498, pack('g', $t499));
C9151::f9151(($l4 + 16) & 0xFFFFFFFF, ($l4 + 12) & 0xFFFFFFFF, $l2);
do {
$t500 = $l4 + 16; if ($t500 < 0 || $t500 + 4 > $__astroCompiler_N) __oob($t500);
$l1 = unpack('V', $__astroCompiler_M, $t500)[1];
$t501 = ($l1 === 4294967294);
if ($t501) { break 1; }
$t502 = $l4 + 44; if ($t502 < 0 || $t502 + 4 > $__astroCompiler_N) __oob($t502);
$t503 = $l0 + 28; $t504 = unpack('V', $__astroCompiler_M, $t502)[1]; if ($t503 < 0 || $t503 + 4 > $__astroCompiler_N) __oob($t503);
$__astroCompiler_M[$t503] = chr($t504 & 255); $__astroCompiler_M[$t503 + 1] = chr(($t504 >> 8) & 255); $__astroCompiler_M[$t503 + 2] = chr(($t504 >> 16) & 255); $__astroCompiler_M[$t503 + 3] = chr(($t504 >> 24) & 255);
$t505 = $l4 + 36; if ($t505 < 0 || $t505 + 8 > $__astroCompiler_N) __oob($t505);
$t506 = $l0 + 20; $t507 = unpack('P', $__astroCompiler_M, $t505)[1]; if ($t506 < 0 || $t506 + 8 > $__astroCompiler_N) __oob($t506);
__st64($__astroCompiler_M, $t506, $t507);
$t508 = $l4 + 28; if ($t508 < 0 || $t508 + 8 > $__astroCompiler_N) __oob($t508);
$t509 = $l0 + 12; $t510 = unpack('P', $__astroCompiler_M, $t508)[1]; if ($t509 < 0 || $t509 + 8 > $__astroCompiler_N) __oob($t509);
__st64($__astroCompiler_M, $t509, $t510);
$t511 = $l4 + 20; if ($t511 < 0 || $t511 + 8 > $__astroCompiler_N) __oob($t511);
$t512 = $l0 + 4; $t513 = unpack('P', $__astroCompiler_M, $t511)[1]; if ($t512 < 0 || $t512 + 8 > $__astroCompiler_N) __oob($t512);
__st64($__astroCompiler_M, $t512, $t513);
$t514 = $l0; $t515 = $l1; if ($t514 < 0 || $t514 + 4 > $__astroCompiler_N) __oob($t514);
$__astroCompiler_M[$t514] = chr($t515 & 255); $__astroCompiler_M[$t514 + 1] = chr(($t515 >> 8) & 255); $__astroCompiler_M[$t514 + 2] = chr(($t515 >> 16) & 255); $__astroCompiler_M[$t514 + 3] = chr(($t515 >> 24) & 255);
break 3;
} while (false);
C7476::f7476(($l4 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t516 = $l4 + 16; if ($t516 < 0 || $t516 + 4 > $__astroCompiler_N) __oob($t516);
$l1 = unpack('V', $__astroCompiler_M, $t516)[1];
$t517 = ($l1 === 4294967294);
if ($t517) { break 1; }
$t518 = $l4 + 44; if ($t518 < 0 || $t518 + 4 > $__astroCompiler_N) __oob($t518);
$t519 = $l0 + 28; $t520 = unpack('V', $__astroCompiler_M, $t518)[1]; if ($t519 < 0 || $t519 + 4 > $__astroCompiler_N) __oob($t519);
$__astroCompiler_M[$t519] = chr($t520 & 255); $__astroCompiler_M[$t519 + 1] = chr(($t520 >> 8) & 255); $__astroCompiler_M[$t519 + 2] = chr(($t520 >> 16) & 255); $__astroCompiler_M[$t519 + 3] = chr(($t520 >> 24) & 255);
$t521 = $l4 + 36; if ($t521 < 0 || $t521 + 8 > $__astroCompiler_N) __oob($t521);
$t522 = $l0 + 20; $t523 = unpack('P', $__astroCompiler_M, $t521)[1]; if ($t522 < 0 || $t522 + 8 > $__astroCompiler_N) __oob($t522);
__st64($__astroCompiler_M, $t522, $t523);
$t524 = $l4 + 28; if ($t524 < 0 || $t524 + 8 > $__astroCompiler_N) __oob($t524);
$t525 = $l0 + 12; $t526 = unpack('P', $__astroCompiler_M, $t524)[1]; if ($t525 < 0 || $t525 + 8 > $__astroCompiler_N) __oob($t525);
__st64($__astroCompiler_M, $t525, $t526);
$t527 = $l4 + 20; if ($t527 < 0 || $t527 + 8 > $__astroCompiler_N) __oob($t527);
$t528 = $l0 + 4; $t529 = unpack('P', $__astroCompiler_M, $t527)[1]; if ($t528 < 0 || $t528 + 8 > $__astroCompiler_N) __oob($t528);
__st64($__astroCompiler_M, $t528, $t529);
$t530 = $l0; $t531 = $l1; if ($t530 < 0 || $t530 + 4 > $__astroCompiler_N) __oob($t530);
$__astroCompiler_M[$t530] = chr($t531 & 255); $__astroCompiler_M[$t530 + 1] = chr(($t531 >> 8) & 255); $__astroCompiler_M[$t530 + 2] = chr(($t531 >> 16) & 255); $__astroCompiler_M[$t530 + 3] = chr(($t531 >> 24) & 255);
break 3;
} while (false);
C8868::f8868(($l4 + 16) & 0xFFFFFFFF, $l7, $l2, $l3);
do {
$t532 = $l4 + 16; if ($t532 < 0 || $t532 + 4 > $__astroCompiler_N) __oob($t532);
$l1 = unpack('V', $__astroCompiler_M, $t532)[1];
$t533 = ($l1 === 4294967294);
if ($t533) { break 1; }
$t534 = $l4 + 44; if ($t534 < 0 || $t534 + 4 > $__astroCompiler_N) __oob($t534);
$t535 = $l0 + 28; $t536 = unpack('V', $__astroCompiler_M, $t534)[1]; if ($t535 < 0 || $t535 + 4 > $__astroCompiler_N) __oob($t535);
$__astroCompiler_M[$t535] = chr($t536 & 255); $__astroCompiler_M[$t535 + 1] = chr(($t536 >> 8) & 255); $__astroCompiler_M[$t535 + 2] = chr(($t536 >> 16) & 255); $__astroCompiler_M[$t535 + 3] = chr(($t536 >> 24) & 255);
$t537 = $l4 + 36; if ($t537 < 0 || $t537 + 8 > $__astroCompiler_N) __oob($t537);
$t538 = $l0 + 20; $t539 = unpack('P', $__astroCompiler_M, $t537)[1]; if ($t538 < 0 || $t538 + 8 > $__astroCompiler_N) __oob($t538);
__st64($__astroCompiler_M, $t538, $t539);
$t540 = $l4 + 28; if ($t540 < 0 || $t540 + 8 > $__astroCompiler_N) __oob($t540);
$t541 = $l0 + 12; $t542 = unpack('P', $__astroCompiler_M, $t540)[1]; if ($t541 < 0 || $t541 + 8 > $__astroCompiler_N) __oob($t541);
__st64($__astroCompiler_M, $t541, $t542);
$t543 = $l4 + 20; if ($t543 < 0 || $t543 + 8 > $__astroCompiler_N) __oob($t543);
$t544 = $l0 + 4; $t545 = unpack('P', $__astroCompiler_M, $t543)[1]; if ($t544 < 0 || $t544 + 8 > $__astroCompiler_N) __oob($t544);
__st64($__astroCompiler_M, $t544, $t545);
$t546 = $l0; $t547 = $l1; if ($t546 < 0 || $t546 + 4 > $__astroCompiler_N) __oob($t546);
$__astroCompiler_M[$t546] = chr($t547 & 255); $__astroCompiler_M[$t546 + 1] = chr(($t547 >> 8) & 255); $__astroCompiler_M[$t546 + 2] = chr(($t547 >> 16) & 255); $__astroCompiler_M[$t546 + 3] = chr(($t547 >> 24) & 255);
break 3;
} while (false);
C7486::f7486(($l4 + 16) & 0xFFFFFFFF, $l2, 41);
do {
$t548 = $l4 + 16; if ($t548 < 0 || $t548 + 4 > $__astroCompiler_N) __oob($t548);
$l1 = unpack('V', $__astroCompiler_M, $t548)[1];
$t549 = ($l1 === 4294967294);
if ($t549) { break 1; }
$t550 = $l4 + 44; if ($t550 < 0 || $t550 + 4 > $__astroCompiler_N) __oob($t550);
$t551 = $l0 + 28; $t552 = unpack('V', $__astroCompiler_M, $t550)[1]; if ($t551 < 0 || $t551 + 4 > $__astroCompiler_N) __oob($t551);
$__astroCompiler_M[$t551] = chr($t552 & 255); $__astroCompiler_M[$t551 + 1] = chr(($t552 >> 8) & 255); $__astroCompiler_M[$t551 + 2] = chr(($t552 >> 16) & 255); $__astroCompiler_M[$t551 + 3] = chr(($t552 >> 24) & 255);
$t553 = $l4 + 36; if ($t553 < 0 || $t553 + 8 > $__astroCompiler_N) __oob($t553);
$t554 = $l0 + 20; $t555 = unpack('P', $__astroCompiler_M, $t553)[1]; if ($t554 < 0 || $t554 + 8 > $__astroCompiler_N) __oob($t554);
__st64($__astroCompiler_M, $t554, $t555);
$t556 = $l4 + 28; if ($t556 < 0 || $t556 + 8 > $__astroCompiler_N) __oob($t556);
$t557 = $l0 + 12; $t558 = unpack('P', $__astroCompiler_M, $t556)[1]; if ($t557 < 0 || $t557 + 8 > $__astroCompiler_N) __oob($t557);
__st64($__astroCompiler_M, $t557, $t558);
$t559 = $l4 + 20; if ($t559 < 0 || $t559 + 8 > $__astroCompiler_N) __oob($t559);
$t560 = $l0 + 4; $t561 = unpack('P', $__astroCompiler_M, $t559)[1]; if ($t560 < 0 || $t560 + 8 > $__astroCompiler_N) __oob($t560);
__st64($__astroCompiler_M, $t560, $t561);
$t562 = $l0; $t563 = $l1; if ($t562 < 0 || $t562 + 4 > $__astroCompiler_N) __oob($t562);
$__astroCompiler_M[$t562] = chr($t563 & 255); $__astroCompiler_M[$t562 + 1] = chr(($t563 >> 8) & 255); $__astroCompiler_M[$t562 + 2] = chr(($t563 >> 16) & 255); $__astroCompiler_M[$t562 + 3] = chr(($t563 >> 24) & 255);
break 3;
} while (false);
$t564 = $l0; $t565 = 4294967294; if ($t564 < 0 || $t564 + 4 > $__astroCompiler_N) __oob($t564);
$__astroCompiler_M[$t564] = chr($t565 & 255); $__astroCompiler_M[$t564 + 1] = chr(($t565 >> 8) & 255); $__astroCompiler_M[$t564 + 2] = chr(($t565 >> 16) & 255); $__astroCompiler_M[$t564 + 3] = chr(($t565 >> 24) & 255);
break 2;
} while (false);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
do {
$t566 = C9150::f9150(($l2 + 44) & 0xFFFFFFFF, 110, 1048576);
$t567 = $t566;
if ($t567) { break 1; }
C8874::f8874(($l4 + 16) & 0xFFFFFFFF, $l2, 1204543, 11);
do {
$t568 = $l4 + 16; if ($t568 < 0 || $t568 + 4 > $__astroCompiler_N) __oob($t568);
$l7 = unpack('V', $__astroCompiler_M, $t568)[1];
$t569 = ($l7 === 4294967294);
if ($t569) { break 1; }
$t570 = $l4 + 44; if ($t570 < 0 || $t570 + 4 > $__astroCompiler_N) __oob($t570);
$t571 = $l0 + 28; $t572 = unpack('V', $__astroCompiler_M, $t570)[1]; if ($t571 < 0 || $t571 + 4 > $__astroCompiler_N) __oob($t571);
$__astroCompiler_M[$t571] = chr($t572 & 255); $__astroCompiler_M[$t571 + 1] = chr(($t572 >> 8) & 255); $__astroCompiler_M[$t571 + 2] = chr(($t572 >> 16) & 255); $__astroCompiler_M[$t571 + 3] = chr(($t572 >> 24) & 255);
$t573 = $l4 + 36; if ($t573 < 0 || $t573 + 8 > $__astroCompiler_N) __oob($t573);
$t574 = $l0 + 20; $t575 = unpack('P', $__astroCompiler_M, $t573)[1]; if ($t574 < 0 || $t574 + 8 > $__astroCompiler_N) __oob($t574);
__st64($__astroCompiler_M, $t574, $t575);
$t576 = $l4 + 28; if ($t576 < 0 || $t576 + 8 > $__astroCompiler_N) __oob($t576);
$t577 = $l0 + 12; $t578 = unpack('P', $__astroCompiler_M, $t576)[1]; if ($t577 < 0 || $t577 + 8 > $__astroCompiler_N) __oob($t577);
__st64($__astroCompiler_M, $t577, $t578);
$t579 = $l4 + 20; if ($t579 < 0 || $t579 + 8 > $__astroCompiler_N) __oob($t579);
$t580 = $l0 + 4; $t581 = unpack('P', $__astroCompiler_M, $t579)[1]; if ($t580 < 0 || $t580 + 8 > $__astroCompiler_N) __oob($t580);
__st64($__astroCompiler_M, $t580, $t581);
$t582 = $l0; $t583 = $l7; if ($t582 < 0 || $t582 + 4 > $__astroCompiler_N) __oob($t582);
$__astroCompiler_M[$t582] = chr($t583 & 255); $__astroCompiler_M[$t582 + 1] = chr(($t583 >> 8) & 255); $__astroCompiler_M[$t582 + 2] = chr(($t583 >> 16) & 255); $__astroCompiler_M[$t582 + 3] = chr(($t583 >> 24) & 255);
break 3;
} while (false);
C8868::f8868(($l4 + 16) & 0xFFFFFFFF, $l5, $l2, $l3);
do {
$t584 = $l4 + 16; if ($t584 < 0 || $t584 + 4 > $__astroCompiler_N) __oob($t584);
$l5 = unpack('V', $__astroCompiler_M, $t584)[1];
$t585 = ($l5 === 4294967294);
if ($t585) { break 1; }
$t586 = $l4 + 44; if ($t586 < 0 || $t586 + 4 > $__astroCompiler_N) __oob($t586);
$t587 = $l0 + 28; $t588 = unpack('V', $__astroCompiler_M, $t586)[1]; if ($t587 < 0 || $t587 + 4 > $__astroCompiler_N) __oob($t587);
$__astroCompiler_M[$t587] = chr($t588 & 255); $__astroCompiler_M[$t587 + 1] = chr(($t588 >> 8) & 255); $__astroCompiler_M[$t587 + 2] = chr(($t588 >> 16) & 255); $__astroCompiler_M[$t587 + 3] = chr(($t588 >> 24) & 255);
$t589 = $l4 + 36; if ($t589 < 0 || $t589 + 8 > $__astroCompiler_N) __oob($t589);
$t590 = $l0 + 20; $t591 = unpack('P', $__astroCompiler_M, $t589)[1]; if ($t590 < 0 || $t590 + 8 > $__astroCompiler_N) __oob($t590);
__st64($__astroCompiler_M, $t590, $t591);
$t592 = $l4 + 28; if ($t592 < 0 || $t592 + 8 > $__astroCompiler_N) __oob($t592);
$t593 = $l0 + 12; $t594 = unpack('P', $__astroCompiler_M, $t592)[1]; if ($t593 < 0 || $t593 + 8 > $__astroCompiler_N) __oob($t593);
__st64($__astroCompiler_M, $t593, $t594);
$t595 = $l4 + 20; if ($t595 < 0 || $t595 + 8 > $__astroCompiler_N) __oob($t595);
$t596 = $l0 + 4; $t597 = unpack('P', $__astroCompiler_M, $t595)[1]; if ($t596 < 0 || $t596 + 8 > $__astroCompiler_N) __oob($t596);
__st64($__astroCompiler_M, $t596, $t597);
$t598 = $l0; $t599 = $l5; if ($t598 < 0 || $t598 + 4 > $__astroCompiler_N) __oob($t598);
$__astroCompiler_M[$t598] = chr($t599 & 255); $__astroCompiler_M[$t598 + 1] = chr(($t599 >> 8) & 255); $__astroCompiler_M[$t598 + 2] = chr(($t599 >> 16) & 255); $__astroCompiler_M[$t598 + 3] = chr(($t599 >> 24) & 255);
break 3;
} while (false);
C7476::f7476(($l4 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t600 = $l4 + 16; if ($t600 < 0 || $t600 + 4 > $__astroCompiler_N) __oob($t600);
$l5 = unpack('V', $__astroCompiler_M, $t600)[1];
$t601 = ($l5 === 4294967294);
if ($t601) { break 1; }
$t602 = $l4 + 44; if ($t602 < 0 || $t602 + 4 > $__astroCompiler_N) __oob($t602);
$t603 = $l0 + 28; $t604 = unpack('V', $__astroCompiler_M, $t602)[1]; if ($t603 < 0 || $t603 + 4 > $__astroCompiler_N) __oob($t603);
$__astroCompiler_M[$t603] = chr($t604 & 255); $__astroCompiler_M[$t603 + 1] = chr(($t604 >> 8) & 255); $__astroCompiler_M[$t603 + 2] = chr(($t604 >> 16) & 255); $__astroCompiler_M[$t603 + 3] = chr(($t604 >> 24) & 255);
$t605 = $l4 + 36; if ($t605 < 0 || $t605 + 8 > $__astroCompiler_N) __oob($t605);
$t606 = $l0 + 20; $t607 = unpack('P', $__astroCompiler_M, $t605)[1]; if ($t606 < 0 || $t606 + 8 > $__astroCompiler_N) __oob($t606);
__st64($__astroCompiler_M, $t606, $t607);
$t608 = $l4 + 28; if ($t608 < 0 || $t608 + 8 > $__astroCompiler_N) __oob($t608);
$t609 = $l0 + 12; $t610 = unpack('P', $__astroCompiler_M, $t608)[1]; if ($t609 < 0 || $t609 + 8 > $__astroCompiler_N) __oob($t609);
__st64($__astroCompiler_M, $t609, $t610);
$t611 = $l4 + 20; if ($t611 < 0 || $t611 + 8 > $__astroCompiler_N) __oob($t611);
$t612 = $l0 + 4; $t613 = unpack('P', $__astroCompiler_M, $t611)[1]; if ($t612 < 0 || $t612 + 8 > $__astroCompiler_N) __oob($t612);
__st64($__astroCompiler_M, $t612, $t613);
$t614 = $l0; $t615 = $l5; if ($t614 < 0 || $t614 + 4 > $__astroCompiler_N) __oob($t614);
$__astroCompiler_M[$t614] = chr($t615 & 255); $__astroCompiler_M[$t614 + 1] = chr(($t615 >> 8) & 255); $__astroCompiler_M[$t614 + 2] = chr(($t615 >> 16) & 255); $__astroCompiler_M[$t614 + 3] = chr(($t615 >> 24) & 255);
break 3;
} while (false);
C8868::f8868(($l4 + 16) & 0xFFFFFFFF, $l1, $l2, $l3);
do {
$t616 = $l4 + 16; if ($t616 < 0 || $t616 + 4 > $__astroCompiler_N) __oob($t616);
$l1 = unpack('V', $__astroCompiler_M, $t616)[1];
$t617 = ($l1 === 4294967294);
if ($t617) { break 1; }
$t618 = $l4 + 44; if ($t618 < 0 || $t618 + 4 > $__astroCompiler_N) __oob($t618);
$t619 = $l0 + 28; $t620 = unpack('V', $__astroCompiler_M, $t618)[1]; if ($t619 < 0 || $t619 + 4 > $__astroCompiler_N) __oob($t619);
$__astroCompiler_M[$t619] = chr($t620 & 255); $__astroCompiler_M[$t619 + 1] = chr(($t620 >> 8) & 255); $__astroCompiler_M[$t619 + 2] = chr(($t620 >> 16) & 255); $__astroCompiler_M[$t619 + 3] = chr(($t620 >> 24) & 255);
$t621 = $l4 + 36; if ($t621 < 0 || $t621 + 8 > $__astroCompiler_N) __oob($t621);
$t622 = $l0 + 20; $t623 = unpack('P', $__astroCompiler_M, $t621)[1]; if ($t622 < 0 || $t622 + 8 > $__astroCompiler_N) __oob($t622);
__st64($__astroCompiler_M, $t622, $t623);
$t624 = $l4 + 28; if ($t624 < 0 || $t624 + 8 > $__astroCompiler_N) __oob($t624);
$t625 = $l0 + 12; $t626 = unpack('P', $__astroCompiler_M, $t624)[1]; if ($t625 < 0 || $t625 + 8 > $__astroCompiler_N) __oob($t625);
__st64($__astroCompiler_M, $t625, $t626);
$t627 = $l4 + 20; if ($t627 < 0 || $t627 + 8 > $__astroCompiler_N) __oob($t627);
$t628 = $l0 + 4; $t629 = unpack('P', $__astroCompiler_M, $t627)[1]; if ($t628 < 0 || $t628 + 8 > $__astroCompiler_N) __oob($t628);
__st64($__astroCompiler_M, $t628, $t629);
$t630 = $l0; $t631 = $l1; if ($t630 < 0 || $t630 + 4 > $__astroCompiler_N) __oob($t630);
$__astroCompiler_M[$t630] = chr($t631 & 255); $__astroCompiler_M[$t630 + 1] = chr(($t631 >> 8) & 255); $__astroCompiler_M[$t630 + 2] = chr(($t631 >> 16) & 255); $__astroCompiler_M[$t630 + 3] = chr(($t631 >> 24) & 255);
break 3;
} while (false);
C7486::f7486($l0, $l2, 41);
break 2;
} while (false);
C8874::f8874(($l4 + 16) & 0xFFFFFFFF, $l2, 1204554, 24);
do {
$t632 = $l4 + 16; if ($t632 < 0 || $t632 + 4 > $__astroCompiler_N) __oob($t632);
$l7 = unpack('V', $__astroCompiler_M, $t632)[1];
$t633 = ($l7 === 4294967294);
if ($t633) { break 1; }
$t634 = $l4 + 44; if ($t634 < 0 || $t634 + 4 > $__astroCompiler_N) __oob($t634);
$t635 = $l0 + 28; $t636 = unpack('V', $__astroCompiler_M, $t634)[1]; if ($t635 < 0 || $t635 + 4 > $__astroCompiler_N) __oob($t635);
$__astroCompiler_M[$t635] = chr($t636 & 255); $__astroCompiler_M[$t635 + 1] = chr(($t636 >> 8) & 255); $__astroCompiler_M[$t635 + 2] = chr(($t636 >> 16) & 255); $__astroCompiler_M[$t635 + 3] = chr(($t636 >> 24) & 255);
$t637 = $l4 + 36; if ($t637 < 0 || $t637 + 8 > $__astroCompiler_N) __oob($t637);
$t638 = $l0 + 20; $t639 = unpack('P', $__astroCompiler_M, $t637)[1]; if ($t638 < 0 || $t638 + 8 > $__astroCompiler_N) __oob($t638);
__st64($__astroCompiler_M, $t638, $t639);
$t640 = $l4 + 28; if ($t640 < 0 || $t640 + 8 > $__astroCompiler_N) __oob($t640);
$t641 = $l0 + 12; $t642 = unpack('P', $__astroCompiler_M, $t640)[1]; if ($t641 < 0 || $t641 + 8 > $__astroCompiler_N) __oob($t641);
__st64($__astroCompiler_M, $t641, $t642);
$t643 = $l4 + 20; if ($t643 < 0 || $t643 + 8 > $__astroCompiler_N) __oob($t643);
$t644 = $l0 + 4; $t645 = unpack('P', $__astroCompiler_M, $t643)[1]; if ($t644 < 0 || $t644 + 8 > $__astroCompiler_N) __oob($t644);
__st64($__astroCompiler_M, $t644, $t645);
$t646 = $l0; $t647 = $l7; if ($t646 < 0 || $t646 + 4 > $__astroCompiler_N) __oob($t646);
$__astroCompiler_M[$t646] = chr($t647 & 255); $__astroCompiler_M[$t646 + 1] = chr(($t647 >> 8) & 255); $__astroCompiler_M[$t646 + 2] = chr(($t647 >> 16) & 255); $__astroCompiler_M[$t646 + 3] = chr(($t647 >> 24) & 255);
break 2;
} while (false);
C7476::f7476(($l4 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t648 = $l4 + 16; if ($t648 < 0 || $t648 + 4 > $__astroCompiler_N) __oob($t648);
$l7 = unpack('V', $__astroCompiler_M, $t648)[1];
$t649 = ($l7 === 4294967294);
if ($t649) { break 1; }
$t650 = $l4 + 44; if ($t650 < 0 || $t650 + 4 > $__astroCompiler_N) __oob($t650);
$t651 = $l0 + 28; $t652 = unpack('V', $__astroCompiler_M, $t650)[1]; if ($t651 < 0 || $t651 + 4 > $__astroCompiler_N) __oob($t651);
$__astroCompiler_M[$t651] = chr($t652 & 255); $__astroCompiler_M[$t651 + 1] = chr(($t652 >> 8) & 255); $__astroCompiler_M[$t651 + 2] = chr(($t652 >> 16) & 255); $__astroCompiler_M[$t651 + 3] = chr(($t652 >> 24) & 255);
$t653 = $l4 + 36; if ($t653 < 0 || $t653 + 8 > $__astroCompiler_N) __oob($t653);
$t654 = $l0 + 20; $t655 = unpack('P', $__astroCompiler_M, $t653)[1]; if ($t654 < 0 || $t654 + 8 > $__astroCompiler_N) __oob($t654);
__st64($__astroCompiler_M, $t654, $t655);
$t656 = $l4 + 28; if ($t656 < 0 || $t656 + 8 > $__astroCompiler_N) __oob($t656);
$t657 = $l0 + 12; $t658 = unpack('P', $__astroCompiler_M, $t656)[1]; if ($t657 < 0 || $t657 + 8 > $__astroCompiler_N) __oob($t657);
__st64($__astroCompiler_M, $t657, $t658);
$t659 = $l4 + 20; if ($t659 < 0 || $t659 + 8 > $__astroCompiler_N) __oob($t659);
$t660 = $l0 + 4; $t661 = unpack('P', $__astroCompiler_M, $t659)[1]; if ($t660 < 0 || $t660 + 8 > $__astroCompiler_N) __oob($t660);
__st64($__astroCompiler_M, $t660, $t661);
$t662 = $l0; $t663 = $l7; if ($t662 < 0 || $t662 + 4 > $__astroCompiler_N) __oob($t662);
$__astroCompiler_M[$t662] = chr($t663 & 255); $__astroCompiler_M[$t662 + 1] = chr(($t663 >> 8) & 255); $__astroCompiler_M[$t662 + 2] = chr(($t663 >> 16) & 255); $__astroCompiler_M[$t662 + 3] = chr(($t663 >> 24) & 255);
break 2;
} while (false);
C8868::f8868(($l4 + 16) & 0xFFFFFFFF, $l5, $l2, $l3);
do {
$t664 = $l4 + 16; if ($t664 < 0 || $t664 + 4 > $__astroCompiler_N) __oob($t664);
$l5 = unpack('V', $__astroCompiler_M, $t664)[1];
$t665 = ($l5 === 4294967294);
if ($t665) { break 1; }
$t666 = $l4 + 44; if ($t666 < 0 || $t666 + 4 > $__astroCompiler_N) __oob($t666);
$t667 = $l0 + 28; $t668 = unpack('V', $__astroCompiler_M, $t666)[1]; if ($t667 < 0 || $t667 + 4 > $__astroCompiler_N) __oob($t667);
$__astroCompiler_M[$t667] = chr($t668 & 255); $__astroCompiler_M[$t667 + 1] = chr(($t668 >> 8) & 255); $__astroCompiler_M[$t667 + 2] = chr(($t668 >> 16) & 255); $__astroCompiler_M[$t667 + 3] = chr(($t668 >> 24) & 255);
$t669 = $l4 + 36; if ($t669 < 0 || $t669 + 8 > $__astroCompiler_N) __oob($t669);
$t670 = $l0 + 20; $t671 = unpack('P', $__astroCompiler_M, $t669)[1]; if ($t670 < 0 || $t670 + 8 > $__astroCompiler_N) __oob($t670);
__st64($__astroCompiler_M, $t670, $t671);
$t672 = $l4 + 28; if ($t672 < 0 || $t672 + 8 > $__astroCompiler_N) __oob($t672);
$t673 = $l0 + 12; $t674 = unpack('P', $__astroCompiler_M, $t672)[1]; if ($t673 < 0 || $t673 + 8 > $__astroCompiler_N) __oob($t673);
__st64($__astroCompiler_M, $t673, $t674);
$t675 = $l4 + 20; if ($t675 < 0 || $t675 + 8 > $__astroCompiler_N) __oob($t675);
$t676 = $l0 + 4; $t677 = unpack('P', $__astroCompiler_M, $t675)[1]; if ($t676 < 0 || $t676 + 8 > $__astroCompiler_N) __oob($t676);
__st64($__astroCompiler_M, $t676, $t677);
$t678 = $l0; $t679 = $l5; if ($t678 < 0 || $t678 + 4 > $__astroCompiler_N) __oob($t678);
$__astroCompiler_M[$t678] = chr($t679 & 255); $__astroCompiler_M[$t678 + 1] = chr(($t679 >> 8) & 255); $__astroCompiler_M[$t678 + 2] = chr(($t679 >> 16) & 255); $__astroCompiler_M[$t678 + 3] = chr(($t679 >> 24) & 255);
break 2;
} while (false);
C7486::f7486(($l4 + 16) & 0xFFFFFFFF, $l2, 41);
do {
$t680 = $l4 + 16; if ($t680 < 0 || $t680 + 4 > $__astroCompiler_N) __oob($t680);
$l5 = unpack('V', $__astroCompiler_M, $t680)[1];
$t681 = ($l5 === 4294967294);
if ($t681) { break 1; }
$t682 = $l4 + 44; if ($t682 < 0 || $t682 + 4 > $__astroCompiler_N) __oob($t682);
$t683 = $l0 + 28; $t684 = unpack('V', $__astroCompiler_M, $t682)[1]; if ($t683 < 0 || $t683 + 4 > $__astroCompiler_N) __oob($t683);
$__astroCompiler_M[$t683] = chr($t684 & 255); $__astroCompiler_M[$t683 + 1] = chr(($t684 >> 8) & 255); $__astroCompiler_M[$t683 + 2] = chr(($t684 >> 16) & 255); $__astroCompiler_M[$t683 + 3] = chr(($t684 >> 24) & 255);
$t685 = $l4 + 36; if ($t685 < 0 || $t685 + 8 > $__astroCompiler_N) __oob($t685);
$t686 = $l0 + 20; $t687 = unpack('P', $__astroCompiler_M, $t685)[1]; if ($t686 < 0 || $t686 + 8 > $__astroCompiler_N) __oob($t686);
__st64($__astroCompiler_M, $t686, $t687);
$t688 = $l4 + 28; if ($t688 < 0 || $t688 + 8 > $__astroCompiler_N) __oob($t688);
$t689 = $l0 + 12; $t690 = unpack('P', $__astroCompiler_M, $t688)[1]; if ($t689 < 0 || $t689 + 8 > $__astroCompiler_N) __oob($t689);
__st64($__astroCompiler_M, $t689, $t690);
$t691 = $l4 + 20; if ($t691 < 0 || $t691 + 8 > $__astroCompiler_N) __oob($t691);
$t692 = $l0 + 4; $t693 = unpack('P', $__astroCompiler_M, $t691)[1]; if ($t692 < 0 || $t692 + 8 > $__astroCompiler_N) __oob($t692);
__st64($__astroCompiler_M, $t692, $t693);
$t694 = $l0; $t695 = $l5; if ($t694 < 0 || $t694 + 4 > $__astroCompiler_N) __oob($t694);
$__astroCompiler_M[$t694] = chr($t695 & 255); $__astroCompiler_M[$t694 + 1] = chr(($t695 >> 8) & 255); $__astroCompiler_M[$t694 + 2] = chr(($t695 >> 16) & 255); $__astroCompiler_M[$t694 + 3] = chr(($t695 >> 24) & 255);
break 2;
} while (false);
C7427::f7427(($l4 + 16) & 0xFFFFFFFF, $l2);
do {
$t696 = $l4 + 16; if ($t696 < 0 || $t696 + 4 > $__astroCompiler_N) __oob($t696);
$l5 = unpack('V', $__astroCompiler_M, $t696)[1];
$t697 = ($l5 === 4294967294);
if ($t697) { break 1; }
$t698 = $l4 + 44; if ($t698 < 0 || $t698 + 4 > $__astroCompiler_N) __oob($t698);
$t699 = $l0 + 28; $t700 = unpack('V', $__astroCompiler_M, $t698)[1]; if ($t699 < 0 || $t699 + 4 > $__astroCompiler_N) __oob($t699);
$__astroCompiler_M[$t699] = chr($t700 & 255); $__astroCompiler_M[$t699 + 1] = chr(($t700 >> 8) & 255); $__astroCompiler_M[$t699 + 2] = chr(($t700 >> 16) & 255); $__astroCompiler_M[$t699 + 3] = chr(($t700 >> 24) & 255);
$t701 = $l4 + 36; if ($t701 < 0 || $t701 + 8 > $__astroCompiler_N) __oob($t701);
$t702 = $l0 + 20; $t703 = unpack('P', $__astroCompiler_M, $t701)[1]; if ($t702 < 0 || $t702 + 8 > $__astroCompiler_N) __oob($t702);
__st64($__astroCompiler_M, $t702, $t703);
$t704 = $l4 + 28; if ($t704 < 0 || $t704 + 8 > $__astroCompiler_N) __oob($t704);
$t705 = $l0 + 12; $t706 = unpack('P', $__astroCompiler_M, $t704)[1]; if ($t705 < 0 || $t705 + 8 > $__astroCompiler_N) __oob($t705);
__st64($__astroCompiler_M, $t705, $t706);
$t707 = $l4 + 20; if ($t707 < 0 || $t707 + 8 > $__astroCompiler_N) __oob($t707);
$t708 = $l0 + 4; $t709 = unpack('P', $__astroCompiler_M, $t707)[1]; if ($t708 < 0 || $t708 + 8 > $__astroCompiler_N) __oob($t708);
__st64($__astroCompiler_M, $t708, $t709);
$t710 = $l0; $t711 = $l5; if ($t710 < 0 || $t710 + 4 > $__astroCompiler_N) __oob($t710);
$__astroCompiler_M[$t710] = chr($t711 & 255); $__astroCompiler_M[$t710 + 1] = chr(($t711 >> 8) & 255); $__astroCompiler_M[$t710 + 2] = chr(($t711 >> 16) & 255); $__astroCompiler_M[$t710 + 3] = chr(($t711 >> 24) & 255);
break 2;
} while (false);
C8874::f8874(($l4 + 16) & 0xFFFFFFFF, $l2, 1204578, 23);
do {
$t712 = $l4 + 16; if ($t712 < 0 || $t712 + 4 > $__astroCompiler_N) __oob($t712);
$l5 = unpack('V', $__astroCompiler_M, $t712)[1];
$t713 = ($l5 === 4294967294);
if ($t713) { break 1; }
$t714 = $l4 + 44; if ($t714 < 0 || $t714 + 4 > $__astroCompiler_N) __oob($t714);
$t715 = $l0 + 28; $t716 = unpack('V', $__astroCompiler_M, $t714)[1]; if ($t715 < 0 || $t715 + 4 > $__astroCompiler_N) __oob($t715);
$__astroCompiler_M[$t715] = chr($t716 & 255); $__astroCompiler_M[$t715 + 1] = chr(($t716 >> 8) & 255); $__astroCompiler_M[$t715 + 2] = chr(($t716 >> 16) & 255); $__astroCompiler_M[$t715 + 3] = chr(($t716 >> 24) & 255);
$t717 = $l4 + 36; if ($t717 < 0 || $t717 + 8 > $__astroCompiler_N) __oob($t717);
$t718 = $l0 + 20; $t719 = unpack('P', $__astroCompiler_M, $t717)[1]; if ($t718 < 0 || $t718 + 8 > $__astroCompiler_N) __oob($t718);
__st64($__astroCompiler_M, $t718, $t719);
$t720 = $l4 + 28; if ($t720 < 0 || $t720 + 8 > $__astroCompiler_N) __oob($t720);
$t721 = $l0 + 12; $t722 = unpack('P', $__astroCompiler_M, $t720)[1]; if ($t721 < 0 || $t721 + 8 > $__astroCompiler_N) __oob($t721);
__st64($__astroCompiler_M, $t721, $t722);
$t723 = $l4 + 20; if ($t723 < 0 || $t723 + 8 > $__astroCompiler_N) __oob($t723);
$t724 = $l0 + 4; $t725 = unpack('P', $__astroCompiler_M, $t723)[1]; if ($t724 < 0 || $t724 + 8 > $__astroCompiler_N) __oob($t724);
__st64($__astroCompiler_M, $t724, $t725);
$t726 = $l0; $t727 = $l5; if ($t726 < 0 || $t726 + 4 > $__astroCompiler_N) __oob($t726);
$__astroCompiler_M[$t726] = chr($t727 & 255); $__astroCompiler_M[$t726 + 1] = chr(($t727 >> 8) & 255); $__astroCompiler_M[$t726 + 2] = chr(($t727 >> 16) & 255); $__astroCompiler_M[$t726 + 3] = chr(($t727 >> 24) & 255);
break 2;
} while (false);
C7476::f7476(($l4 + 16) & 0xFFFFFFFF, $l2, 44, 0);
do {
$t728 = $l4 + 16; if ($t728 < 0 || $t728 + 4 > $__astroCompiler_N) __oob($t728);
$l5 = unpack('V', $__astroCompiler_M, $t728)[1];
$t729 = ($l5 === 4294967294);
if ($t729) { break 1; }
$t730 = $l4 + 44; if ($t730 < 0 || $t730 + 4 > $__astroCompiler_N) __oob($t730);
$t731 = $l0 + 28; $t732 = unpack('V', $__astroCompiler_M, $t730)[1]; if ($t731 < 0 || $t731 + 4 > $__astroCompiler_N) __oob($t731);
$__astroCompiler_M[$t731] = chr($t732 & 255); $__astroCompiler_M[$t731 + 1] = chr(($t732 >> 8) & 255); $__astroCompiler_M[$t731 + 2] = chr(($t732 >> 16) & 255); $__astroCompiler_M[$t731 + 3] = chr(($t732 >> 24) & 255);
$t733 = $l4 + 36; if ($t733 < 0 || $t733 + 8 > $__astroCompiler_N) __oob($t733);
$t734 = $l0 + 20; $t735 = unpack('P', $__astroCompiler_M, $t733)[1]; if ($t734 < 0 || $t734 + 8 > $__astroCompiler_N) __oob($t734);
__st64($__astroCompiler_M, $t734, $t735);
$t736 = $l4 + 28; if ($t736 < 0 || $t736 + 8 > $__astroCompiler_N) __oob($t736);
$t737 = $l0 + 12; $t738 = unpack('P', $__astroCompiler_M, $t736)[1]; if ($t737 < 0 || $t737 + 8 > $__astroCompiler_N) __oob($t737);
__st64($__astroCompiler_M, $t737, $t738);
$t739 = $l4 + 20; if ($t739 < 0 || $t739 + 8 > $__astroCompiler_N) __oob($t739);
$t740 = $l0 + 4; $t741 = unpack('P', $__astroCompiler_M, $t739)[1]; if ($t740 < 0 || $t740 + 8 > $__astroCompiler_N) __oob($t740);
__st64($__astroCompiler_M, $t740, $t741);
$t742 = $l0; $t743 = $l5; if ($t742 < 0 || $t742 + 4 > $__astroCompiler_N) __oob($t742);
$__astroCompiler_M[$t742] = chr($t743 & 255); $__astroCompiler_M[$t742 + 1] = chr(($t743 >> 8) & 255); $__astroCompiler_M[$t742 + 2] = chr(($t743 >> 16) & 255); $__astroCompiler_M[$t742 + 3] = chr(($t743 >> 24) & 255);
break 2;
} while (false);
C8868::f8868(($l4 + 16) & 0xFFFFFFFF, $l1, $l2, $l3);
do {
$t744 = $l4 + 16; if ($t744 < 0 || $t744 + 4 > $__astroCompiler_N) __oob($t744);
$l1 = unpack('V', $__astroCompiler_M, $t744)[1];
$t745 = ($l1 === 4294967294);
if ($t745) { break 1; }
$t746 = $l4 + 44; if ($t746 < 0 || $t746 + 4 > $__astroCompiler_N) __oob($t746);
$t747 = $l0 + 28; $t748 = unpack('V', $__astroCompiler_M, $t746)[1]; if ($t747 < 0 || $t747 + 4 > $__astroCompiler_N) __oob($t747);
$__astroCompiler_M[$t747] = chr($t748 & 255); $__astroCompiler_M[$t747 + 1] = chr(($t748 >> 8) & 255); $__astroCompiler_M[$t747 + 2] = chr(($t748 >> 16) & 255); $__astroCompiler_M[$t747 + 3] = chr(($t748 >> 24) & 255);
$t749 = $l4 + 36; if ($t749 < 0 || $t749 + 8 > $__astroCompiler_N) __oob($t749);
$t750 = $l0 + 20; $t751 = unpack('P', $__astroCompiler_M, $t749)[1]; if ($t750 < 0 || $t750 + 8 > $__astroCompiler_N) __oob($t750);
__st64($__astroCompiler_M, $t750, $t751);
$t752 = $l4 + 28; if ($t752 < 0 || $t752 + 8 > $__astroCompiler_N) __oob($t752);
$t753 = $l0 + 12; $t754 = unpack('P', $__astroCompiler_M, $t752)[1]; if ($t753 < 0 || $t753 + 8 > $__astroCompiler_N) __oob($t753);
__st64($__astroCompiler_M, $t753, $t754);
$t755 = $l4 + 20; if ($t755 < 0 || $t755 + 8 > $__astroCompiler_N) __oob($t755);
$t756 = $l0 + 4; $t757 = unpack('P', $__astroCompiler_M, $t755)[1]; if ($t756 < 0 || $t756 + 8 > $__astroCompiler_N) __oob($t756);
__st64($__astroCompiler_M, $t756, $t757);
$t758 = $l0; $t759 = $l1; if ($t758 < 0 || $t758 + 4 > $__astroCompiler_N) __oob($t758);
$__astroCompiler_M[$t758] = chr($t759 & 255); $__astroCompiler_M[$t758 + 1] = chr(($t759 >> 8) & 255); $__astroCompiler_M[$t758 + 2] = chr(($t759 >> 16) & 255); $__astroCompiler_M[$t758 + 3] = chr(($t759 >> 24) & 255);
break 2;
} while (false);
C7486::f7486($l0, $l2, 41);
} while (false);
$__astroCompiler_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
