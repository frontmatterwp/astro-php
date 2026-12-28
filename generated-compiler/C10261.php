<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10261 {
public static function f10261($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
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
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ((__s32($l4) > __s32(48))) ? (($l4 + 4294967247) & 0xFFFFFFFF) : 9;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 5; } elseif ($t1 === 4) { break 6; } elseif ($t1 === 5) { break 7; } elseif ($t1 === 6) { break 8; } elseif ($t1 === 7) { break 9; } elseif ($t1 === 8) { break 10; } elseif ($t1 === 9) { break 11; } elseif ($t1 === 10) { break 2; } else { break 1; }
} while (false);
C8874::f8874($l3, $l2, 1209205, 5);
do {
$t2 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l4 === 4294967294);
if ($t3) { break 1; }
$t4 = $l3 + 28; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 28; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l3 + 20; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 20; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l3 + 12; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 12; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l3 + 4; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 4; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l0; $t17 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 19;
} while (false);
$t18 = $l3; $t19 = 0; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$l4 = ($l1 + 4) & 0xFFFFFFFF;
$t20 = C10230::f10230($l4, $l3);
$l1 = $t20;
C9478::f9478($l3);
do {
$t21 = ($l1 === 0);
if ($t21) { break 1; }
C10136::f10136($l3, $l4, $l2);
$t22 = $l3; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l1 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = ($l1 === 4294967294);
if ($t23) { break 1; }
$t24 = $l3 + 28; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l0 + 28; $t26 = unpack('V', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l3 + 20; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l0 + 20; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l3 + 12; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l0 + 12; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$t33 = $l3 + 4; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l0 + 4; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
$t36 = $l0; $t37 = $l1; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
break 19;
} while (false);
C7486::f7486($l0, $l2, 41);
break 18;
} while (false);
C9018::f9018($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 17;
} while (false);
C8874::f8874($l3, $l2, 1209210, 11);
do {
$t38 = $l3; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l4 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = ($l4 === 4294967294);
if ($t39) { break 1; }
$t40 = $l3 + 28; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 28; $t42 = unpack('V', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l3 + 20; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l0 + 20; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l3 + 12; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 12; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l3 + 4; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l0 + 4; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l0; $t53 = $l4; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
break 17;
} while (false);
$t54 = $l1 + 8; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = ((unpack('g', $__astroCompiler_M, $t54)[1]) == (1.0));
if ($t55) { break 15; }
C10215::f10215($l3, ($l1 + 4) & 0xFFFFFFFF, $l2);
$t56 = $l3; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l1 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = ($l1 === 4294967294);
if ($t57) { break 15; }
$t58 = $l3 + 28; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = $l0 + 28; $t60 = unpack('V', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l3 + 20; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$t62 = $l0 + 20; $t63 = unpack('P', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__st64($__astroCompiler_M, $t62, $t63);
$t64 = $l3 + 12; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l0 + 12; $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l3 + 4; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l0 + 4; $t69 = unpack('P', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l0; $t71 = $l1; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
break 16;
} while (false);
C8874::f8874($l3, $l2, 1209221, 9);
do {
$t72 = $l3; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l4 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = ($l4 === 4294967294);
if ($t73) { break 1; }
$t74 = $l3 + 28; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 28; $t76 = unpack('V', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l3 + 20; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 20; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l3 + 12; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l0 + 12; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l3 + 4; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$t84 = $l0 + 4; $t85 = unpack('P', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
$t86 = $l0; $t87 = $l4; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
break 16;
} while (false);
$t88 = $l1 + 8; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = ((unpack('g', $__astroCompiler_M, $t88)[1]) == (1.0));
if ($t89) { break 13; }
C10215::f10215($l3, ($l1 + 4) & 0xFFFFFFFF, $l2);
$t90 = $l3; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$l1 = unpack('V', $__astroCompiler_M, $t90)[1];
$t91 = ($l1 === 4294967294);
if ($t91) { break 13; }
$t92 = $l3 + 28; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$t93 = $l0 + 28; $t94 = unpack('V', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l3 + 20; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l0 + 20; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l3 + 12; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
$t99 = $l0 + 12; $t100 = unpack('P', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
$t101 = $l3 + 4; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
$t102 = $l0 + 4; $t103 = unpack('P', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
__st64($__astroCompiler_M, $t102, $t103);
$t104 = $l0; $t105 = $l1; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
break 15;
} while (false);
C8874::f8874($l3, $l2, 1209230, 10);
do {
$t106 = $l3; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l4 = unpack('V', $__astroCompiler_M, $t106)[1];
$t107 = ($l4 === 4294967294);
if ($t107) { break 1; }
$t108 = $l3 + 28; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$t109 = $l0 + 28; $t110 = unpack('V', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l3 + 20; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l0 + 20; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = $l3 + 12; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
$t115 = $l0 + 12; $t116 = unpack('P', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
$t117 = $l3 + 4; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
$t118 = $l0 + 4; $t119 = unpack('P', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
$t120 = $l0; $t121 = $l4; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
break 15;
} while (false);
$t122 = $l1 + 8; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$t123 = ((unpack('g', $__astroCompiler_M, $t122)[1]) == (1.0));
if ($t123) { break 11; }
C10215::f10215($l3, ($l1 + 4) & 0xFFFFFFFF, $l2);
$t124 = $l3; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l1 = unpack('V', $__astroCompiler_M, $t124)[1];
$t125 = ($l1 === 4294967294);
if ($t125) { break 11; }
$t126 = $l3 + 28; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$t127 = $l0 + 28; $t128 = unpack('V', $__astroCompiler_M, $t126)[1]; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l3 + 20; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
$t130 = $l0 + 20; $t131 = unpack('P', $__astroCompiler_M, $t129)[1]; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
__st64($__astroCompiler_M, $t130, $t131);
$t132 = $l3 + 12; if ($t132 < 0 || $t132 + 8 > $__astroCompiler_N) __oob($t132);
$t133 = $l0 + 12; $t134 = unpack('P', $__astroCompiler_M, $t132)[1]; if ($t133 < 0 || $t133 + 8 > $__astroCompiler_N) __oob($t133);
__st64($__astroCompiler_M, $t133, $t134);
$t135 = $l3 + 4; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
$t136 = $l0 + 4; $t137 = unpack('P', $__astroCompiler_M, $t135)[1]; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
__st64($__astroCompiler_M, $t136, $t137);
$t138 = $l0; $t139 = $l1; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
break 14;
} while (false);
C8874::f8874($l3, $l2, 1209240, 11);
do {
$t140 = $l3; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l4 = unpack('V', $__astroCompiler_M, $t140)[1];
$t141 = ($l4 === 4294967294);
if ($t141) { break 1; }
$t142 = $l3 + 28; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$t143 = $l0 + 28; $t144 = unpack('V', $__astroCompiler_M, $t142)[1]; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l3 + 20; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
$t146 = $l0 + 20; $t147 = unpack('P', $__astroCompiler_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
__st64($__astroCompiler_M, $t146, $t147);
$t148 = $l3 + 12; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
$t149 = $l0 + 12; $t150 = unpack('P', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__st64($__astroCompiler_M, $t149, $t150);
$t151 = $l3 + 4; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
$t152 = $l0 + 4; $t153 = unpack('P', $__astroCompiler_M, $t151)[1]; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
__st64($__astroCompiler_M, $t152, $t153);
$t154 = $l0; $t155 = $l4; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255); $__astroCompiler_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroCompiler_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroCompiler_M[$t154 + 3] = chr(($t155 >> 24) & 255);
break 14;
} while (false);
do {
$t156 = $l1 + 8; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$t157 = ((unpack('g', $__astroCompiler_M, $t156)[1]) == (0.0));
if ($t157) { break 1; }
C7488::f7488($l3, ($l1 + 4) & 0xFFFFFFFF, $l2);
$t158 = $l3; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$l1 = unpack('V', $__astroCompiler_M, $t158)[1];
$t159 = ($l1 === 4294967294);
if ($t159) { break 1; }
$t160 = $l3 + 28; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$t161 = $l0 + 28; $t162 = unpack('V', $__astroCompiler_M, $t160)[1]; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l3 + 20; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
$t164 = $l0 + 20; $t165 = unpack('P', $__astroCompiler_M, $t163)[1]; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
__st64($__astroCompiler_M, $t164, $t165);
$t166 = $l3 + 12; if ($t166 < 0 || $t166 + 8 > $__astroCompiler_N) __oob($t166);
$t167 = $l0 + 12; $t168 = unpack('P', $__astroCompiler_M, $t166)[1]; if ($t167 < 0 || $t167 + 8 > $__astroCompiler_N) __oob($t167);
__st64($__astroCompiler_M, $t167, $t168);
$t169 = $l3 + 4; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
$t170 = $l0 + 4; $t171 = unpack('P', $__astroCompiler_M, $t169)[1]; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
__st64($__astroCompiler_M, $t170, $t171);
$t172 = $l0; $t173 = $l1; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$__astroCompiler_M[$t172] = chr($t173 & 255); $__astroCompiler_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroCompiler_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroCompiler_M[$t172 + 3] = chr(($t173 >> 24) & 255);
break 14;
} while (false);
C7486::f7486($l0, $l2, 41);
break 13;
} while (false);
C8874::f8874($l3, $l2, 1209251, 7);
do {
$t174 = $l3; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$l4 = unpack('V', $__astroCompiler_M, $t174)[1];
$t175 = ($l4 === 4294967294);
if ($t175) { break 1; }
$t176 = $l3 + 28; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$t177 = $l0 + 28; $t178 = unpack('V', $__astroCompiler_M, $t176)[1]; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$__astroCompiler_M[$t177] = chr($t178 & 255); $__astroCompiler_M[$t177 + 1] = chr(($t178 >> 8) & 255); $__astroCompiler_M[$t177 + 2] = chr(($t178 >> 16) & 255); $__astroCompiler_M[$t177 + 3] = chr(($t178 >> 24) & 255);
$t179 = $l3 + 20; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
$t180 = $l0 + 20; $t181 = unpack('P', $__astroCompiler_M, $t179)[1]; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
__st64($__astroCompiler_M, $t180, $t181);
$t182 = $l3 + 12; if ($t182 < 0 || $t182 + 8 > $__astroCompiler_N) __oob($t182);
$t183 = $l0 + 12; $t184 = unpack('P', $__astroCompiler_M, $t182)[1]; if ($t183 < 0 || $t183 + 8 > $__astroCompiler_N) __oob($t183);
__st64($__astroCompiler_M, $t183, $t184);
$t185 = $l3 + 4; if ($t185 < 0 || $t185 + 8 > $__astroCompiler_N) __oob($t185);
$t186 = $l0 + 4; $t187 = unpack('P', $__astroCompiler_M, $t185)[1]; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
__st64($__astroCompiler_M, $t186, $t187);
$t188 = $l0; $t189 = $l4; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$__astroCompiler_M[$t188] = chr($t189 & 255); $__astroCompiler_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroCompiler_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroCompiler_M[$t188 + 3] = chr(($t189 >> 24) & 255);
break 13;
} while (false);
$t190 = $l1 + 8; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
$t191 = ((unpack('g', $__astroCompiler_M, $t190)[1]) == (1.0));
if ($t191) { break 8; }
C10215::f10215($l3, ($l1 + 4) & 0xFFFFFFFF, $l2);
$t192 = $l3; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$l1 = unpack('V', $__astroCompiler_M, $t192)[1];
$t193 = ($l1 === 4294967294);
if ($t193) { break 8; }
$t194 = $l3 + 28; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$t195 = $l0 + 28; $t196 = unpack('V', $__astroCompiler_M, $t194)[1]; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$__astroCompiler_M[$t195] = chr($t196 & 255); $__astroCompiler_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroCompiler_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroCompiler_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l3 + 20; if ($t197 < 0 || $t197 + 8 > $__astroCompiler_N) __oob($t197);
$t198 = $l0 + 20; $t199 = unpack('P', $__astroCompiler_M, $t197)[1]; if ($t198 < 0 || $t198 + 8 > $__astroCompiler_N) __oob($t198);
__st64($__astroCompiler_M, $t198, $t199);
$t200 = $l3 + 12; if ($t200 < 0 || $t200 + 8 > $__astroCompiler_N) __oob($t200);
$t201 = $l0 + 12; $t202 = unpack('P', $__astroCompiler_M, $t200)[1]; if ($t201 < 0 || $t201 + 8 > $__astroCompiler_N) __oob($t201);
__st64($__astroCompiler_M, $t201, $t202);
$t203 = $l3 + 4; if ($t203 < 0 || $t203 + 8 > $__astroCompiler_N) __oob($t203);
$t204 = $l0 + 4; $t205 = unpack('P', $__astroCompiler_M, $t203)[1]; if ($t204 < 0 || $t204 + 8 > $__astroCompiler_N) __oob($t204);
__st64($__astroCompiler_M, $t204, $t205);
$t206 = $l0; $t207 = $l1; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$__astroCompiler_M[$t206] = chr($t207 & 255); $__astroCompiler_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroCompiler_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroCompiler_M[$t206 + 3] = chr(($t207 >> 24) & 255);
break 12;
} while (false);
C8874::f8874($l3, $l2, 1209258, 8);
do {
$t208 = $l3; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$l4 = unpack('V', $__astroCompiler_M, $t208)[1];
$t209 = ($l4 === 4294967294);
if ($t209) { break 1; }
$t210 = $l3 + 28; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$t211 = $l0 + 28; $t212 = unpack('V', $__astroCompiler_M, $t210)[1]; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$__astroCompiler_M[$t211] = chr($t212 & 255); $__astroCompiler_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroCompiler_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroCompiler_M[$t211 + 3] = chr(($t212 >> 24) & 255);
$t213 = $l3 + 20; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
$t214 = $l0 + 20; $t215 = unpack('P', $__astroCompiler_M, $t213)[1]; if ($t214 < 0 || $t214 + 8 > $__astroCompiler_N) __oob($t214);
__st64($__astroCompiler_M, $t214, $t215);
$t216 = $l3 + 12; if ($t216 < 0 || $t216 + 8 > $__astroCompiler_N) __oob($t216);
$t217 = $l0 + 12; $t218 = unpack('P', $__astroCompiler_M, $t216)[1]; if ($t217 < 0 || $t217 + 8 > $__astroCompiler_N) __oob($t217);
__st64($__astroCompiler_M, $t217, $t218);
$t219 = $l3 + 4; if ($t219 < 0 || $t219 + 8 > $__astroCompiler_N) __oob($t219);
$t220 = $l0 + 4; $t221 = unpack('P', $__astroCompiler_M, $t219)[1]; if ($t220 < 0 || $t220 + 8 > $__astroCompiler_N) __oob($t220);
__st64($__astroCompiler_M, $t220, $t221);
$t222 = $l0; $t223 = $l4; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$__astroCompiler_M[$t222] = chr($t223 & 255); $__astroCompiler_M[$t222 + 1] = chr(($t223 >> 8) & 255); $__astroCompiler_M[$t222 + 2] = chr(($t223 >> 16) & 255); $__astroCompiler_M[$t222 + 3] = chr(($t223 >> 24) & 255);
break 12;
} while (false);
$t224 = $l1 + 8; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$t225 = ((unpack('g', $__astroCompiler_M, $t224)[1]) == (1.0));
if ($t225) { break 6; }
C10215::f10215($l3, ($l1 + 4) & 0xFFFFFFFF, $l2);
$t226 = $l3; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$l1 = unpack('V', $__astroCompiler_M, $t226)[1];
$t227 = ($l1 === 4294967294);
if ($t227) { break 6; }
$t228 = $l3 + 28; if ($t228 < 0 || $t228 + 4 > $__astroCompiler_N) __oob($t228);
$t229 = $l0 + 28; $t230 = unpack('V', $__astroCompiler_M, $t228)[1]; if ($t229 < 0 || $t229 + 4 > $__astroCompiler_N) __oob($t229);
$__astroCompiler_M[$t229] = chr($t230 & 255); $__astroCompiler_M[$t229 + 1] = chr(($t230 >> 8) & 255); $__astroCompiler_M[$t229 + 2] = chr(($t230 >> 16) & 255); $__astroCompiler_M[$t229 + 3] = chr(($t230 >> 24) & 255);
$t231 = $l3 + 20; if ($t231 < 0 || $t231 + 8 > $__astroCompiler_N) __oob($t231);
$t232 = $l0 + 20; $t233 = unpack('P', $__astroCompiler_M, $t231)[1]; if ($t232 < 0 || $t232 + 8 > $__astroCompiler_N) __oob($t232);
__st64($__astroCompiler_M, $t232, $t233);
$t234 = $l3 + 12; if ($t234 < 0 || $t234 + 8 > $__astroCompiler_N) __oob($t234);
$t235 = $l0 + 12; $t236 = unpack('P', $__astroCompiler_M, $t234)[1]; if ($t235 < 0 || $t235 + 8 > $__astroCompiler_N) __oob($t235);
__st64($__astroCompiler_M, $t235, $t236);
$t237 = $l3 + 4; if ($t237 < 0 || $t237 + 8 > $__astroCompiler_N) __oob($t237);
$t238 = $l0 + 4; $t239 = unpack('P', $__astroCompiler_M, $t237)[1]; if ($t238 < 0 || $t238 + 8 > $__astroCompiler_N) __oob($t238);
__st64($__astroCompiler_M, $t238, $t239);
$t240 = $l0; $t241 = $l1; if ($t240 < 0 || $t240 + 4 > $__astroCompiler_N) __oob($t240);
$__astroCompiler_M[$t240] = chr($t241 & 255); $__astroCompiler_M[$t240 + 1] = chr(($t241 >> 8) & 255); $__astroCompiler_M[$t240 + 2] = chr(($t241 >> 16) & 255); $__astroCompiler_M[$t240 + 3] = chr(($t241 >> 24) & 255);
break 11;
} while (false);
C8874::f8874($l3, $l2, 1209266, 9);
do {
$t242 = $l3; if ($t242 < 0 || $t242 + 4 > $__astroCompiler_N) __oob($t242);
$l4 = unpack('V', $__astroCompiler_M, $t242)[1];
$t243 = ($l4 === 4294967294);
if ($t243) { break 1; }
$t244 = $l3 + 28; if ($t244 < 0 || $t244 + 4 > $__astroCompiler_N) __oob($t244);
$t245 = $l0 + 28; $t246 = unpack('V', $__astroCompiler_M, $t244)[1]; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$__astroCompiler_M[$t245] = chr($t246 & 255); $__astroCompiler_M[$t245 + 1] = chr(($t246 >> 8) & 255); $__astroCompiler_M[$t245 + 2] = chr(($t246 >> 16) & 255); $__astroCompiler_M[$t245 + 3] = chr(($t246 >> 24) & 255);
$t247 = $l3 + 20; if ($t247 < 0 || $t247 + 8 > $__astroCompiler_N) __oob($t247);
$t248 = $l0 + 20; $t249 = unpack('P', $__astroCompiler_M, $t247)[1]; if ($t248 < 0 || $t248 + 8 > $__astroCompiler_N) __oob($t248);
__st64($__astroCompiler_M, $t248, $t249);
$t250 = $l3 + 12; if ($t250 < 0 || $t250 + 8 > $__astroCompiler_N) __oob($t250);
$t251 = $l0 + 12; $t252 = unpack('P', $__astroCompiler_M, $t250)[1]; if ($t251 < 0 || $t251 + 8 > $__astroCompiler_N) __oob($t251);
__st64($__astroCompiler_M, $t251, $t252);
$t253 = $l3 + 4; if ($t253 < 0 || $t253 + 8 > $__astroCompiler_N) __oob($t253);
$t254 = $l0 + 4; $t255 = unpack('P', $__astroCompiler_M, $t253)[1]; if ($t254 < 0 || $t254 + 8 > $__astroCompiler_N) __oob($t254);
__st64($__astroCompiler_M, $t254, $t255);
$t256 = $l0; $t257 = $l4; if ($t256 < 0 || $t256 + 4 > $__astroCompiler_N) __oob($t256);
$__astroCompiler_M[$t256] = chr($t257 & 255); $__astroCompiler_M[$t256 + 1] = chr(($t257 >> 8) & 255); $__astroCompiler_M[$t256 + 2] = chr(($t257 >> 16) & 255); $__astroCompiler_M[$t256 + 3] = chr(($t257 >> 24) & 255);
break 11;
} while (false);
$t258 = $l1 + 8; if ($t258 < 0 || $t258 + 4 > $__astroCompiler_N) __oob($t258);
$t259 = ((unpack('g', $__astroCompiler_M, $t258)[1]) == (1.0));
if ($t259) { break 4; }
C10215::f10215($l3, ($l1 + 4) & 0xFFFFFFFF, $l2);
$t260 = $l3; if ($t260 < 0 || $t260 + 4 > $__astroCompiler_N) __oob($t260);
$l1 = unpack('V', $__astroCompiler_M, $t260)[1];
$t261 = ($l1 === 4294967294);
if ($t261) { break 4; }
$t262 = $l3 + 28; if ($t262 < 0 || $t262 + 4 > $__astroCompiler_N) __oob($t262);
$t263 = $l0 + 28; $t264 = unpack('V', $__astroCompiler_M, $t262)[1]; if ($t263 < 0 || $t263 + 4 > $__astroCompiler_N) __oob($t263);
$__astroCompiler_M[$t263] = chr($t264 & 255); $__astroCompiler_M[$t263 + 1] = chr(($t264 >> 8) & 255); $__astroCompiler_M[$t263 + 2] = chr(($t264 >> 16) & 255); $__astroCompiler_M[$t263 + 3] = chr(($t264 >> 24) & 255);
$t265 = $l3 + 20; if ($t265 < 0 || $t265 + 8 > $__astroCompiler_N) __oob($t265);
$t266 = $l0 + 20; $t267 = unpack('P', $__astroCompiler_M, $t265)[1]; if ($t266 < 0 || $t266 + 8 > $__astroCompiler_N) __oob($t266);
__st64($__astroCompiler_M, $t266, $t267);
$t268 = $l3 + 12; if ($t268 < 0 || $t268 + 8 > $__astroCompiler_N) __oob($t268);
$t269 = $l0 + 12; $t270 = unpack('P', $__astroCompiler_M, $t268)[1]; if ($t269 < 0 || $t269 + 8 > $__astroCompiler_N) __oob($t269);
__st64($__astroCompiler_M, $t269, $t270);
$t271 = $l3 + 4; if ($t271 < 0 || $t271 + 8 > $__astroCompiler_N) __oob($t271);
$t272 = $l0 + 4; $t273 = unpack('P', $__astroCompiler_M, $t271)[1]; if ($t272 < 0 || $t272 + 8 > $__astroCompiler_N) __oob($t272);
__st64($__astroCompiler_M, $t272, $t273);
$t274 = $l0; $t275 = $l1; if ($t274 < 0 || $t274 + 4 > $__astroCompiler_N) __oob($t274);
$__astroCompiler_M[$t274] = chr($t275 & 255); $__astroCompiler_M[$t274 + 1] = chr(($t275 >> 8) & 255); $__astroCompiler_M[$t274 + 2] = chr(($t275 >> 16) & 255); $__astroCompiler_M[$t274 + 3] = chr(($t275 >> 24) & 255);
break 10;
} while (false);
C8874::f8874($l3, $l2, 1209275, 6);
do {
$t276 = $l3; if ($t276 < 0 || $t276 + 4 > $__astroCompiler_N) __oob($t276);
$l4 = unpack('V', $__astroCompiler_M, $t276)[1];
$t277 = ($l4 === 4294967294);
if ($t277) { break 1; }
$t278 = $l3 + 28; if ($t278 < 0 || $t278 + 4 > $__astroCompiler_N) __oob($t278);
$t279 = $l0 + 28; $t280 = unpack('V', $__astroCompiler_M, $t278)[1]; if ($t279 < 0 || $t279 + 4 > $__astroCompiler_N) __oob($t279);
$__astroCompiler_M[$t279] = chr($t280 & 255); $__astroCompiler_M[$t279 + 1] = chr(($t280 >> 8) & 255); $__astroCompiler_M[$t279 + 2] = chr(($t280 >> 16) & 255); $__astroCompiler_M[$t279 + 3] = chr(($t280 >> 24) & 255);
$t281 = $l3 + 20; if ($t281 < 0 || $t281 + 8 > $__astroCompiler_N) __oob($t281);
$t282 = $l0 + 20; $t283 = unpack('P', $__astroCompiler_M, $t281)[1]; if ($t282 < 0 || $t282 + 8 > $__astroCompiler_N) __oob($t282);
__st64($__astroCompiler_M, $t282, $t283);
$t284 = $l3 + 12; if ($t284 < 0 || $t284 + 8 > $__astroCompiler_N) __oob($t284);
$t285 = $l0 + 12; $t286 = unpack('P', $__astroCompiler_M, $t284)[1]; if ($t285 < 0 || $t285 + 8 > $__astroCompiler_N) __oob($t285);
__st64($__astroCompiler_M, $t285, $t286);
$t287 = $l3 + 4; if ($t287 < 0 || $t287 + 8 > $__astroCompiler_N) __oob($t287);
$t288 = $l0 + 4; $t289 = unpack('P', $__astroCompiler_M, $t287)[1]; if ($t288 < 0 || $t288 + 8 > $__astroCompiler_N) __oob($t288);
__st64($__astroCompiler_M, $t288, $t289);
$t290 = $l0; $t291 = $l4; if ($t290 < 0 || $t290 + 4 > $__astroCompiler_N) __oob($t290);
$__astroCompiler_M[$t290] = chr($t291 & 255); $__astroCompiler_M[$t290 + 1] = chr(($t291 >> 8) & 255); $__astroCompiler_M[$t290 + 2] = chr(($t291 >> 16) & 255); $__astroCompiler_M[$t290 + 3] = chr(($t291 >> 24) & 255);
break 10;
} while (false);
$t292 = $l1 + 8; if ($t292 < 0 || $t292 + 4 > $__astroCompiler_N) __oob($t292);
$t293 = ((unpack('g', $__astroCompiler_M, $t292)[1]) == (1.0));
if ($t293) { break 2; }
C10215::f10215($l3, ($l1 + 4) & 0xFFFFFFFF, $l2);
$t294 = $l3; if ($t294 < 0 || $t294 + 4 > $__astroCompiler_N) __oob($t294);
$l1 = unpack('V', $__astroCompiler_M, $t294)[1];
$t295 = ($l1 === 4294967294);
if ($t295) { break 2; }
$t296 = $l3 + 28; if ($t296 < 0 || $t296 + 4 > $__astroCompiler_N) __oob($t296);
$t297 = $l0 + 28; $t298 = unpack('V', $__astroCompiler_M, $t296)[1]; if ($t297 < 0 || $t297 + 4 > $__astroCompiler_N) __oob($t297);
$__astroCompiler_M[$t297] = chr($t298 & 255); $__astroCompiler_M[$t297 + 1] = chr(($t298 >> 8) & 255); $__astroCompiler_M[$t297 + 2] = chr(($t298 >> 16) & 255); $__astroCompiler_M[$t297 + 3] = chr(($t298 >> 24) & 255);
$t299 = $l3 + 20; if ($t299 < 0 || $t299 + 8 > $__astroCompiler_N) __oob($t299);
$t300 = $l0 + 20; $t301 = unpack('P', $__astroCompiler_M, $t299)[1]; if ($t300 < 0 || $t300 + 8 > $__astroCompiler_N) __oob($t300);
__st64($__astroCompiler_M, $t300, $t301);
$t302 = $l3 + 12; if ($t302 < 0 || $t302 + 8 > $__astroCompiler_N) __oob($t302);
$t303 = $l0 + 12; $t304 = unpack('P', $__astroCompiler_M, $t302)[1]; if ($t303 < 0 || $t303 + 8 > $__astroCompiler_N) __oob($t303);
__st64($__astroCompiler_M, $t303, $t304);
$t305 = $l3 + 4; if ($t305 < 0 || $t305 + 8 > $__astroCompiler_N) __oob($t305);
$t306 = $l0 + 4; $t307 = unpack('P', $__astroCompiler_M, $t305)[1]; if ($t306 < 0 || $t306 + 8 > $__astroCompiler_N) __oob($t306);
__st64($__astroCompiler_M, $t306, $t307);
$t308 = $l0; $t309 = $l1; if ($t308 < 0 || $t308 + 4 > $__astroCompiler_N) __oob($t308);
$__astroCompiler_M[$t308] = chr($t309 & 255); $__astroCompiler_M[$t308 + 1] = chr(($t309 >> 8) & 255); $__astroCompiler_M[$t308 + 2] = chr(($t309 >> 16) & 255); $__astroCompiler_M[$t308 + 3] = chr(($t309 >> 24) & 255);
break 9;
} while (false);
C8874::f8874($l3, $l2, 1209281, 12);
do {
$t310 = $l3; if ($t310 < 0 || $t310 + 4 > $__astroCompiler_N) __oob($t310);
$l4 = unpack('V', $__astroCompiler_M, $t310)[1];
$t311 = ($l4 === 4294967294);
if ($t311) { break 1; }
$t312 = $l3 + 28; if ($t312 < 0 || $t312 + 4 > $__astroCompiler_N) __oob($t312);
$t313 = $l0 + 28; $t314 = unpack('V', $__astroCompiler_M, $t312)[1]; if ($t313 < 0 || $t313 + 4 > $__astroCompiler_N) __oob($t313);
$__astroCompiler_M[$t313] = chr($t314 & 255); $__astroCompiler_M[$t313 + 1] = chr(($t314 >> 8) & 255); $__astroCompiler_M[$t313 + 2] = chr(($t314 >> 16) & 255); $__astroCompiler_M[$t313 + 3] = chr(($t314 >> 24) & 255);
$t315 = $l3 + 20; if ($t315 < 0 || $t315 + 8 > $__astroCompiler_N) __oob($t315);
$t316 = $l0 + 20; $t317 = unpack('P', $__astroCompiler_M, $t315)[1]; if ($t316 < 0 || $t316 + 8 > $__astroCompiler_N) __oob($t316);
__st64($__astroCompiler_M, $t316, $t317);
$t318 = $l3 + 12; if ($t318 < 0 || $t318 + 8 > $__astroCompiler_N) __oob($t318);
$t319 = $l0 + 12; $t320 = unpack('P', $__astroCompiler_M, $t318)[1]; if ($t319 < 0 || $t319 + 8 > $__astroCompiler_N) __oob($t319);
__st64($__astroCompiler_M, $t319, $t320);
$t321 = $l3 + 4; if ($t321 < 0 || $t321 + 8 > $__astroCompiler_N) __oob($t321);
$t322 = $l0 + 4; $t323 = unpack('P', $__astroCompiler_M, $t321)[1]; if ($t322 < 0 || $t322 + 8 > $__astroCompiler_N) __oob($t322);
__st64($__astroCompiler_M, $t322, $t323);
$t324 = $l0; $t325 = $l4; if ($t324 < 0 || $t324 + 4 > $__astroCompiler_N) __oob($t324);
$__astroCompiler_M[$t324] = chr($t325 & 255); $__astroCompiler_M[$t324 + 1] = chr(($t325 >> 8) & 255); $__astroCompiler_M[$t324 + 2] = chr(($t325 >> 16) & 255); $__astroCompiler_M[$t324 + 3] = chr(($t325 >> 24) & 255);
break 9;
} while (false);
C10229::f10229($l3, $l1, $l2);
do {
$t326 = $l3; if ($t326 < 0 || $t326 + 4 > $__astroCompiler_N) __oob($t326);
$l1 = unpack('V', $__astroCompiler_M, $t326)[1];
$t327 = ($l1 === 4294967294);
if ($t327) { break 1; }
$t328 = $l3 + 28; if ($t328 < 0 || $t328 + 4 > $__astroCompiler_N) __oob($t328);
$t329 = $l0 + 28; $t330 = unpack('V', $__astroCompiler_M, $t328)[1]; if ($t329 < 0 || $t329 + 4 > $__astroCompiler_N) __oob($t329);
$__astroCompiler_M[$t329] = chr($t330 & 255); $__astroCompiler_M[$t329 + 1] = chr(($t330 >> 8) & 255); $__astroCompiler_M[$t329 + 2] = chr(($t330 >> 16) & 255); $__astroCompiler_M[$t329 + 3] = chr(($t330 >> 24) & 255);
$t331 = $l3 + 20; if ($t331 < 0 || $t331 + 8 > $__astroCompiler_N) __oob($t331);
$t332 = $l0 + 20; $t333 = unpack('P', $__astroCompiler_M, $t331)[1]; if ($t332 < 0 || $t332 + 8 > $__astroCompiler_N) __oob($t332);
__st64($__astroCompiler_M, $t332, $t333);
$t334 = $l3 + 12; if ($t334 < 0 || $t334 + 8 > $__astroCompiler_N) __oob($t334);
$t335 = $l0 + 12; $t336 = unpack('P', $__astroCompiler_M, $t334)[1]; if ($t335 < 0 || $t335 + 8 > $__astroCompiler_N) __oob($t335);
__st64($__astroCompiler_M, $t335, $t336);
$t337 = $l3 + 4; if ($t337 < 0 || $t337 + 8 > $__astroCompiler_N) __oob($t337);
$t338 = $l0 + 4; $t339 = unpack('P', $__astroCompiler_M, $t337)[1]; if ($t338 < 0 || $t338 + 8 > $__astroCompiler_N) __oob($t338);
__st64($__astroCompiler_M, $t338, $t339);
$t340 = $l0; $t341 = $l1; if ($t340 < 0 || $t340 + 4 > $__astroCompiler_N) __oob($t340);
$__astroCompiler_M[$t340] = chr($t341 & 255); $__astroCompiler_M[$t340 + 1] = chr(($t341 >> 8) & 255); $__astroCompiler_M[$t340 + 2] = chr(($t341 >> 16) & 255); $__astroCompiler_M[$t340 + 3] = chr(($t341 >> 24) & 255);
break 9;
} while (false);
C7486::f7486($l0, $l2, 41);
break 8;
} while (false);
C7486::f7486($l0, $l2, 41);
break 7;
} while (false);
C7486::f7486($l0, $l2, 41);
break 6;
} while (false);
C7486::f7486($l0, $l2, 41);
break 5;
} while (false);
C7486::f7486($l0, $l2, 41);
break 4;
} while (false);
C7486::f7486($l0, $l2, 41);
break 3;
} while (false);
C7486::f7486($l0, $l2, 41);
break 2;
} while (false);
C7486::f7486($l0, $l2, 41);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
