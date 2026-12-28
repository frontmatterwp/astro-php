<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10319 {
public static function f10319($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 0);
if ($t1) { break 1; }
$t2 = $l1 + 20; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l7 = unpack('g', $__astroCompiler_M, $t2)[1];
do {
do {
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('g', $__astroCompiler_M, $t3)[1]) != (0.0));
if ($t4) { break 1; }
$t5 = ($l7 == (0.0));
if ($t5) { break 2; }
} while (false);
C9015::f9015(($l3 + 44) & 0xFFFFFFFF, $l1, $l2);
do {
$t6 = $l3 + 44; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l4 === 4294967294);
if ($t7) { break 1; }
$t8 = $l3 + 72; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 28; $t10 = unpack('V', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l3 + 64; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 20; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l3 + 56; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 12; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l3 + 48; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 4; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
break 4;
} while (false);
C7486::f7486(($l3 + 44) & 0xFFFFFFFF, $l2, 32);
$t20 = $l3 + 44; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l4 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l4 === 4294967294);
if ($t21) { break 1; }
$t22 = $l3 + 72; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l0 + 28; $t24 = unpack('V', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l3 + 64; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l0 + 20; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l3 + 56; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l0 + 12; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l3 + 48; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l0 + 4; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
break 3;
} while (false);
$l5 = ($l1 + 28) & 0xFFFFFFFF;
do {
do {
$l4 = ($l1 + 56) & 0xFFFFFFFF;
$t34 = C10116::f10116($l4);
$t35 = ($t34 === 0);
if ($t35) { break 1; }
C244::f244(($l3 + 32) & 0xFFFFFFFF, $l5);
$t36 = $l3 + 32; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l3 + 36; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = C10347::f10347(unpack('V', $__astroCompiler_M, $t36)[1], unpack('V', $__astroCompiler_M, $t37)[1]);
$t39 = ($t38 === 0);
if ($t39) { break 2; }
} while (false);
C10115::f10115(($l3 + 44) & 0xFFFFFFFF, $l4, $l2);
do {
$t40 = $l3 + 44; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l4 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = ($l4 === 4294967294);
if ($t41) { break 1; }
$t42 = $l3 + 72; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l0 + 28; $t44 = unpack('V', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l3 + 64; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 20; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l3 + 56; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l0 + 12; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l3 + 48; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l0 + 4; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
break 4;
} while (false);
C7486::f7486(($l3 + 44) & 0xFFFFFFFF, $l2, 32);
$t54 = $l3 + 44; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l4 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = ($l4 === 4294967294);
if ($t55) { break 1; }
$t56 = $l3 + 72; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = $l0 + 28; $t58 = unpack('V', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l3 + 64; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l0 + 20; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l3 + 56; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l0 + 12; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l3 + 48; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 4; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
break 3;
} while (false);
do {
$t68 = ($l7 == (0.0));
if ($t68) { break 1; }
C9015::f9015(($l3 + 44) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF, $l2);
do {
$t69 = $l3 + 44; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l4 = unpack('V', $__astroCompiler_M, $t69)[1];
$t70 = ($l4 === 4294967294);
if ($t70) { break 1; }
$t71 = $l3 + 72; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 28; $t73 = unpack('V', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l3 + 64; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 20; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l3 + 56; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 12; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l3 + 48; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$t81 = $l0 + 4; $t82 = unpack('P', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
break 4;
} while (false);
C7486::f7486(($l3 + 44) & 0xFFFFFFFF, $l2, 32);
$t83 = $l3 + 44; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l4 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = ($l4 === 4294967294);
if ($t84) { break 1; }
$t85 = $l3 + 72; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = $l0 + 28; $t87 = unpack('V', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l3 + 64; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l0 + 20; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l3 + 56; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 12; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l3 + 48; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$t95 = $l0 + 4; $t96 = unpack('P', $__astroCompiler_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
break 3;
} while (false);
$t97 = $l3 + 44; $t98 = 4575657221408423936; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
do {
do {
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$t99 = C10348::f10348($l4, ($l3 + 44) & 0xFFFFFFFF);
$t100 = $t99;
if ($t100) { break 1; }
C244::f244(($l3 + 24) & 0xFFFFFFFF, $l5);
$t101 = $l3 + 24; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
$t102 = $l3 + 44; $t103 = unpack('P', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
__st64($__astroCompiler_M, $t102, $t103);
$t104 = C9693::f9693(($l3 + 44) & 0xFFFFFFFF, 1209796);
$t105 = ($t104 === 0);
if ($t105) { break 2; }
} while (false);
C10318::f10318(($l3 + 44) & 0xFFFFFFFF, $l4, $l2);
do {
$t106 = $l3 + 44; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l4 = unpack('V', $__astroCompiler_M, $t106)[1];
$t107 = ($l4 === 4294967294);
if ($t107) { break 1; }
$t108 = $l3 + 72; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$t109 = $l0 + 28; $t110 = unpack('V', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l3 + 64; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l0 + 20; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = $l3 + 56; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
$t115 = $l0 + 12; $t116 = unpack('P', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
$t117 = $l3 + 48; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
$t118 = $l0 + 4; $t119 = unpack('P', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
break 4;
} while (false);
C7486::f7486(($l3 + 44) & 0xFFFFFFFF, $l2, 32);
$t120 = $l3 + 44; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$l4 = unpack('V', $__astroCompiler_M, $t120)[1];
$t121 = ($l4 === 4294967294);
if ($t121) { break 1; }
$t122 = $l3 + 72; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$t123 = $l0 + 28; $t124 = unpack('V', $__astroCompiler_M, $t122)[1]; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$__astroCompiler_M[$t123] = chr($t124 & 255); $__astroCompiler_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroCompiler_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroCompiler_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l3 + 64; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
$t126 = $l0 + 20; $t127 = unpack('P', $__astroCompiler_M, $t125)[1]; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
__st64($__astroCompiler_M, $t126, $t127);
$t128 = $l3 + 56; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
$t129 = $l0 + 12; $t130 = unpack('P', $__astroCompiler_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
__st64($__astroCompiler_M, $t129, $t130);
$t131 = $l3 + 48; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
$t132 = $l0 + 4; $t133 = unpack('P', $__astroCompiler_M, $t131)[1]; if ($t132 < 0 || $t132 + 8 > $__astroCompiler_N) __oob($t132);
__st64($__astroCompiler_M, $t132, $t133);
break 3;
} while (false);
do {
do {
$t134 = $l1 + 77; if ($t134 < 0 || $t134 + 1 > $__astroCompiler_N) __oob($t134);
$t135 = ord($__astroCompiler_M[$t134]);
if ($t135) { break 1; }
C244::f244(($l3 + 16) & 0xFFFFFFFF, $l5);
$t136 = $l3 + 16; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$t137 = $l3 + 20; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
C10349::f10349(($l3 + 44) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t136)[1], unpack('V', $__astroCompiler_M, $t137)[1]);
$t138 = $l3 + 44; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$l4 = unpack('V', $__astroCompiler_M, $t138)[1];
C7435::f7435(($l3 + 44) & 0xFFFFFFFF);
$t139 = ($l4 !== 4294967294);
if ($t139) { break 2; }
} while (false);
C10301::f10301(($l3 + 44) & 0xFFFFFFFF, ($l1 + 77) & 0xFFFFFFFF, $l2);
do {
$t140 = $l3 + 44; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l4 = unpack('V', $__astroCompiler_M, $t140)[1];
$t141 = ($l4 === 4294967294);
if ($t141) { break 1; }
$t142 = $l3 + 72; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$t143 = $l0 + 28; $t144 = unpack('V', $__astroCompiler_M, $t142)[1]; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l3 + 64; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
$t146 = $l0 + 20; $t147 = unpack('P', $__astroCompiler_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
__st64($__astroCompiler_M, $t146, $t147);
$t148 = $l3 + 56; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
$t149 = $l0 + 12; $t150 = unpack('P', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__st64($__astroCompiler_M, $t149, $t150);
$t151 = $l3 + 48; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
$t152 = $l0 + 4; $t153 = unpack('P', $__astroCompiler_M, $t151)[1]; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
__st64($__astroCompiler_M, $t152, $t153);
break 4;
} while (false);
C7486::f7486(($l3 + 44) & 0xFFFFFFFF, $l2, 32);
$t154 = $l3 + 44; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$l4 = unpack('V', $__astroCompiler_M, $t154)[1];
$t155 = ($l4 === 4294967294);
if ($t155) { break 1; }
$t156 = $l3 + 72; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$t157 = $l0 + 28; $t158 = unpack('V', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$__astroCompiler_M[$t157] = chr($t158 & 255); $__astroCompiler_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroCompiler_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroCompiler_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l3 + 64; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
$t160 = $l0 + 20; $t161 = unpack('P', $__astroCompiler_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
__st64($__astroCompiler_M, $t160, $t161);
$t162 = $l3 + 56; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
$t163 = $l0 + 12; $t164 = unpack('P', $__astroCompiler_M, $t162)[1]; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
__st64($__astroCompiler_M, $t163, $t164);
$t165 = $l3 + 48; if ($t165 < 0 || $t165 + 8 > $__astroCompiler_N) __oob($t165);
$t166 = $l0 + 4; $t167 = unpack('P', $__astroCompiler_M, $t165)[1]; if ($t166 < 0 || $t166 + 8 > $__astroCompiler_N) __oob($t166);
__st64($__astroCompiler_M, $t166, $t167);
break 3;
} while (false);
do {
do {
$t168 = $l1 + 78; if ($t168 < 0 || $t168 + 1 > $__astroCompiler_N) __oob($t168);
$t169 = ord($__astroCompiler_M[$t168]);
if ($t169) { break 1; }
C244::f244(($l3 + 8) & 0xFFFFFFFF, $l5);
$t170 = $l3 + 8; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$l4 = unpack('V', $__astroCompiler_M, $t170)[1];
$t171 = $l3 + 12; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$l6 = unpack('V', $__astroCompiler_M, $t171)[1];
$t172 = C9172::f9172($l4, $l6, 1204436, 4);
$t173 = $t172;
if ($t173) { break 2; }
C10350::f10350(($l3 + 44) & 0xFFFFFFFF, $l4, $l6);
$t174 = $l3 + 44; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$l4 = unpack('V', $__astroCompiler_M, $t174)[1];
C7435::f7435(($l3 + 44) & 0xFFFFFFFF);
$t175 = ($l4 !== 4294967294);
if ($t175) { break 2; }
} while (false);
C10145::f10145(($l3 + 44) & 0xFFFFFFFF, ($l1 + 78) & 0xFFFFFFFF, $l2);
do {
$t176 = $l3 + 44; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$l4 = unpack('V', $__astroCompiler_M, $t176)[1];
$t177 = ($l4 === 4294967294);
if ($t177) { break 1; }
$t178 = $l3 + 72; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$t179 = $l0 + 28; $t180 = unpack('V', $__astroCompiler_M, $t178)[1]; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$__astroCompiler_M[$t179] = chr($t180 & 255); $__astroCompiler_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroCompiler_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroCompiler_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l3 + 64; if ($t181 < 0 || $t181 + 8 > $__astroCompiler_N) __oob($t181);
$t182 = $l0 + 20; $t183 = unpack('P', $__astroCompiler_M, $t181)[1]; if ($t182 < 0 || $t182 + 8 > $__astroCompiler_N) __oob($t182);
__st64($__astroCompiler_M, $t182, $t183);
$t184 = $l3 + 56; if ($t184 < 0 || $t184 + 8 > $__astroCompiler_N) __oob($t184);
$t185 = $l0 + 12; $t186 = unpack('P', $__astroCompiler_M, $t184)[1]; if ($t185 < 0 || $t185 + 8 > $__astroCompiler_N) __oob($t185);
__st64($__astroCompiler_M, $t185, $t186);
$t187 = $l3 + 48; if ($t187 < 0 || $t187 + 8 > $__astroCompiler_N) __oob($t187);
$t188 = $l0 + 4; $t189 = unpack('P', $__astroCompiler_M, $t187)[1]; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
__st64($__astroCompiler_M, $t188, $t189);
break 4;
} while (false);
C7486::f7486(($l3 + 44) & 0xFFFFFFFF, $l2, 32);
$t190 = $l3 + 44; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
$l4 = unpack('V', $__astroCompiler_M, $t190)[1];
$t191 = ($l4 === 4294967294);
if ($t191) { break 1; }
$t192 = $l3 + 72; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$t193 = $l0 + 28; $t194 = unpack('V', $__astroCompiler_M, $t192)[1]; if ($t193 < 0 || $t193 + 4 > $__astroCompiler_N) __oob($t193);
$__astroCompiler_M[$t193] = chr($t194 & 255); $__astroCompiler_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroCompiler_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroCompiler_M[$t193 + 3] = chr(($t194 >> 24) & 255);
$t195 = $l3 + 64; if ($t195 < 0 || $t195 + 8 > $__astroCompiler_N) __oob($t195);
$t196 = $l0 + 20; $t197 = unpack('P', $__astroCompiler_M, $t195)[1]; if ($t196 < 0 || $t196 + 8 > $__astroCompiler_N) __oob($t196);
__st64($__astroCompiler_M, $t196, $t197);
$t198 = $l3 + 56; if ($t198 < 0 || $t198 + 8 > $__astroCompiler_N) __oob($t198);
$t199 = $l0 + 12; $t200 = unpack('P', $__astroCompiler_M, $t198)[1]; if ($t199 < 0 || $t199 + 8 > $__astroCompiler_N) __oob($t199);
__st64($__astroCompiler_M, $t199, $t200);
$t201 = $l3 + 48; if ($t201 < 0 || $t201 + 8 > $__astroCompiler_N) __oob($t201);
$t202 = $l0 + 4; $t203 = unpack('P', $__astroCompiler_M, $t201)[1]; if ($t202 < 0 || $t202 + 8 > $__astroCompiler_N) __oob($t202);
__st64($__astroCompiler_M, $t202, $t203);
break 3;
} while (false);
do {
$t204 = $l1 + 76; if ($t204 < 0 || $t204 + 1 > $__astroCompiler_N) __oob($t204);
$t205 = ord($__astroCompiler_M[$t204]);
if ($t205) { break 1; }
C244::f244($l3, $l5);
$t206 = $l3; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$t207 = $l3 + 4; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
C10351::f10351(($l3 + 44) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t206)[1], unpack('V', $__astroCompiler_M, $t207)[1]);
$t208 = $l3 + 44; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$l4 = unpack('V', $__astroCompiler_M, $t208)[1];
C7435::f7435(($l3 + 44) & 0xFFFFFFFF);
$t209 = ($l4 !== 4294967294);
if ($t209) { break 2; }
} while (false);
C10305::f10305(($l3 + 44) & 0xFFFFFFFF, ($l1 + 76) & 0xFFFFFFFF, $l2);
do {
$t210 = $l3 + 44; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$l4 = unpack('V', $__astroCompiler_M, $t210)[1];
$t211 = ($l4 === 4294967294);
if ($t211) { break 1; }
$t212 = $l3 + 72; if ($t212 < 0 || $t212 + 4 > $__astroCompiler_N) __oob($t212);
$t213 = $l0 + 28; $t214 = unpack('V', $__astroCompiler_M, $t212)[1]; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$__astroCompiler_M[$t213] = chr($t214 & 255); $__astroCompiler_M[$t213 + 1] = chr(($t214 >> 8) & 255); $__astroCompiler_M[$t213 + 2] = chr(($t214 >> 16) & 255); $__astroCompiler_M[$t213 + 3] = chr(($t214 >> 24) & 255);
$t215 = $l3 + 64; if ($t215 < 0 || $t215 + 8 > $__astroCompiler_N) __oob($t215);
$t216 = $l0 + 20; $t217 = unpack('P', $__astroCompiler_M, $t215)[1]; if ($t216 < 0 || $t216 + 8 > $__astroCompiler_N) __oob($t216);
__st64($__astroCompiler_M, $t216, $t217);
$t218 = $l3 + 56; if ($t218 < 0 || $t218 + 8 > $__astroCompiler_N) __oob($t218);
$t219 = $l0 + 12; $t220 = unpack('P', $__astroCompiler_M, $t218)[1]; if ($t219 < 0 || $t219 + 8 > $__astroCompiler_N) __oob($t219);
__st64($__astroCompiler_M, $t219, $t220);
$t221 = $l3 + 48; if ($t221 < 0 || $t221 + 8 > $__astroCompiler_N) __oob($t221);
$t222 = $l0 + 4; $t223 = unpack('P', $__astroCompiler_M, $t221)[1]; if ($t222 < 0 || $t222 + 8 > $__astroCompiler_N) __oob($t222);
__st64($__astroCompiler_M, $t222, $t223);
break 3;
} while (false);
C7486::f7486(($l3 + 44) & 0xFFFFFFFF, $l2, 32);
$t224 = $l3 + 44; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$l4 = unpack('V', $__astroCompiler_M, $t224)[1];
$t225 = ($l4 === 4294967294);
if ($t225) { break 1; }
$t226 = $l3 + 72; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$t227 = $l0 + 28; $t228 = unpack('V', $__astroCompiler_M, $t226)[1]; if ($t227 < 0 || $t227 + 4 > $__astroCompiler_N) __oob($t227);
$__astroCompiler_M[$t227] = chr($t228 & 255); $__astroCompiler_M[$t227 + 1] = chr(($t228 >> 8) & 255); $__astroCompiler_M[$t227 + 2] = chr(($t228 >> 16) & 255); $__astroCompiler_M[$t227 + 3] = chr(($t228 >> 24) & 255);
$t229 = $l3 + 64; if ($t229 < 0 || $t229 + 8 > $__astroCompiler_N) __oob($t229);
$t230 = $l0 + 20; $t231 = unpack('P', $__astroCompiler_M, $t229)[1]; if ($t230 < 0 || $t230 + 8 > $__astroCompiler_N) __oob($t230);
__st64($__astroCompiler_M, $t230, $t231);
$t232 = $l3 + 56; if ($t232 < 0 || $t232 + 8 > $__astroCompiler_N) __oob($t232);
$t233 = $l0 + 12; $t234 = unpack('P', $__astroCompiler_M, $t232)[1]; if ($t233 < 0 || $t233 + 8 > $__astroCompiler_N) __oob($t233);
__st64($__astroCompiler_M, $t233, $t234);
$t235 = $l3 + 48; if ($t235 < 0 || $t235 + 8 > $__astroCompiler_N) __oob($t235);
$t236 = $l0 + 4; $t237 = unpack('P', $__astroCompiler_M, $t235)[1]; if ($t236 < 0 || $t236 + 8 > $__astroCompiler_N) __oob($t236);
__st64($__astroCompiler_M, $t236, $t237);
break 2;
} while (false);
$l5 = ($l1 + 24) & 0xFFFFFFFF;
C9017::f9017(($l3 + 44) & 0xFFFFFFFF, $l5, $l2);
$l4 = 4294967294;
do {
$t238 = $l3 + 44; if ($t238 < 0 || $t238 + 4 > $__astroCompiler_N) __oob($t238);
$l6 = unpack('V', $__astroCompiler_M, $t238)[1];
$t239 = ($l6 === 4294967294);
if ($t239) { break 1; }
$t240 = $l3 + 72; if ($t240 < 0 || $t240 + 4 > $__astroCompiler_N) __oob($t240);
$t241 = $l0 + 28; $t242 = unpack('V', $__astroCompiler_M, $t240)[1]; if ($t241 < 0 || $t241 + 4 > $__astroCompiler_N) __oob($t241);
$__astroCompiler_M[$t241] = chr($t242 & 255); $__astroCompiler_M[$t241 + 1] = chr(($t242 >> 8) & 255); $__astroCompiler_M[$t241 + 2] = chr(($t242 >> 16) & 255); $__astroCompiler_M[$t241 + 3] = chr(($t242 >> 24) & 255);
$t243 = $l3 + 64; if ($t243 < 0 || $t243 + 8 > $__astroCompiler_N) __oob($t243);
$t244 = $l0 + 20; $t245 = unpack('P', $__astroCompiler_M, $t243)[1]; if ($t244 < 0 || $t244 + 8 > $__astroCompiler_N) __oob($t244);
__st64($__astroCompiler_M, $t244, $t245);
$t246 = $l3 + 56; if ($t246 < 0 || $t246 + 8 > $__astroCompiler_N) __oob($t246);
$t247 = $l0 + 12; $t248 = unpack('P', $__astroCompiler_M, $t246)[1]; if ($t247 < 0 || $t247 + 8 > $__astroCompiler_N) __oob($t247);
__st64($__astroCompiler_M, $t247, $t248);
$t249 = $l3 + 48; if ($t249 < 0 || $t249 + 8 > $__astroCompiler_N) __oob($t249);
$t250 = $l0 + 4; $t251 = unpack('P', $__astroCompiler_M, $t249)[1]; if ($t250 < 0 || $t250 + 8 > $__astroCompiler_N) __oob($t250);
__st64($__astroCompiler_M, $t250, $t251);
$l4 = $l6;
break 2;
} while (false);
$t252 = C10352::f10352($l5, 1207844);
$t253 = ($t252 === 0);
if ($t253) { break 1; }
$t254 = $l3 + 44; $t255 = 51; if ($t254 < 0 || $t254 + 4 > $__astroCompiler_N) __oob($t254);
$__astroCompiler_M[$t254] = chr($t255 & 255); $__astroCompiler_M[$t254 + 1] = chr(($t255 >> 8) & 255); $__astroCompiler_M[$t254 + 2] = chr(($t255 >> 16) & 255); $__astroCompiler_M[$t254 + 3] = chr(($t255 >> 24) & 255);
$l5 = ($l1 + 36) & 0xFFFFFFFF;
$t256 = C10353::f10353($l5, ($l3 + 44) & 0xFFFFFFFF);
$l1 = $t256;
C9459::f9459(($l3 + 44) & 0xFFFFFFFF);
$t257 = ($l1 === 0);
if ($t257) { break 1; }
C7486::f7486(($l3 + 44) & 0xFFFFFFFF, $l2, 32);
do {
$t258 = $l3 + 44; if ($t258 < 0 || $t258 + 4 > $__astroCompiler_N) __oob($t258);
$l4 = unpack('V', $__astroCompiler_M, $t258)[1];
$t259 = ($l4 === 4294967294);
if ($t259) { break 1; }
$t260 = $l3 + 72; if ($t260 < 0 || $t260 + 4 > $__astroCompiler_N) __oob($t260);
$t261 = $l0 + 28; $t262 = unpack('V', $__astroCompiler_M, $t260)[1]; if ($t261 < 0 || $t261 + 4 > $__astroCompiler_N) __oob($t261);
$__astroCompiler_M[$t261] = chr($t262 & 255); $__astroCompiler_M[$t261 + 1] = chr(($t262 >> 8) & 255); $__astroCompiler_M[$t261 + 2] = chr(($t262 >> 16) & 255); $__astroCompiler_M[$t261 + 3] = chr(($t262 >> 24) & 255);
$t263 = $l3 + 64; if ($t263 < 0 || $t263 + 8 > $__astroCompiler_N) __oob($t263);
$t264 = $l0 + 20; $t265 = unpack('P', $__astroCompiler_M, $t263)[1]; if ($t264 < 0 || $t264 + 8 > $__astroCompiler_N) __oob($t264);
__st64($__astroCompiler_M, $t264, $t265);
$t266 = $l3 + 56; if ($t266 < 0 || $t266 + 8 > $__astroCompiler_N) __oob($t266);
$t267 = $l0 + 12; $t268 = unpack('P', $__astroCompiler_M, $t266)[1]; if ($t267 < 0 || $t267 + 8 > $__astroCompiler_N) __oob($t267);
__st64($__astroCompiler_M, $t267, $t268);
$t269 = $l3 + 48; if ($t269 < 0 || $t269 + 8 > $__astroCompiler_N) __oob($t269);
$t270 = $l0 + 4; $t271 = unpack('P', $__astroCompiler_M, $t269)[1]; if ($t270 < 0 || $t270 + 8 > $__astroCompiler_N) __oob($t270);
__st64($__astroCompiler_M, $t270, $t271);
break 2;
} while (false);
C10187::f10187(($l3 + 44) & 0xFFFFFFFF, $l5, $l2);
do {
$t272 = $l3 + 44; if ($t272 < 0 || $t272 + 4 > $__astroCompiler_N) __oob($t272);
$l4 = unpack('V', $__astroCompiler_M, $t272)[1];
$t273 = ($l4 === 4294967294);
if ($t273) { break 1; }
$t274 = $l3 + 72; if ($t274 < 0 || $t274 + 4 > $__astroCompiler_N) __oob($t274);
$t275 = $l0 + 28; $t276 = unpack('V', $__astroCompiler_M, $t274)[1]; if ($t275 < 0 || $t275 + 4 > $__astroCompiler_N) __oob($t275);
$__astroCompiler_M[$t275] = chr($t276 & 255); $__astroCompiler_M[$t275 + 1] = chr(($t276 >> 8) & 255); $__astroCompiler_M[$t275 + 2] = chr(($t276 >> 16) & 255); $__astroCompiler_M[$t275 + 3] = chr(($t276 >> 24) & 255);
$t277 = $l3 + 64; if ($t277 < 0 || $t277 + 8 > $__astroCompiler_N) __oob($t277);
$t278 = $l0 + 20; $t279 = unpack('P', $__astroCompiler_M, $t277)[1]; if ($t278 < 0 || $t278 + 8 > $__astroCompiler_N) __oob($t278);
__st64($__astroCompiler_M, $t278, $t279);
$t280 = $l3 + 56; if ($t280 < 0 || $t280 + 8 > $__astroCompiler_N) __oob($t280);
$t281 = $l0 + 12; $t282 = unpack('P', $__astroCompiler_M, $t280)[1]; if ($t281 < 0 || $t281 + 8 > $__astroCompiler_N) __oob($t281);
__st64($__astroCompiler_M, $t281, $t282);
$t283 = $l3 + 48; if ($t283 < 0 || $t283 + 8 > $__astroCompiler_N) __oob($t283);
$t284 = $l0 + 4; $t285 = unpack('P', $__astroCompiler_M, $t283)[1]; if ($t284 < 0 || $t284 + 8 > $__astroCompiler_N) __oob($t284);
__st64($__astroCompiler_M, $t284, $t285);
break 2;
} while (false);
$l4 = 4294967294;
} while (false);
$t286 = $l0; $t287 = $l4; if ($t286 < 0 || $t286 + 4 > $__astroCompiler_N) __oob($t286);
$__astroCompiler_M[$t286] = chr($t287 & 255); $__astroCompiler_M[$t286 + 1] = chr(($t287 >> 8) & 255); $__astroCompiler_M[$t286 + 2] = chr(($t287 >> 16) & 255); $__astroCompiler_M[$t286 + 3] = chr(($t287 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
