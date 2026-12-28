<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9796 {
public static function f9796($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = C9754::f9754($l4);
$l4 = $t3;
$t4 = $l3 + 5; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l4 = $l4 & 255;
$t9 = $l3 + 4; $t10 = 2113664 >> ((($l4 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l2 + 4; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l3 + 56; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l1 + 20; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l2 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l1 + 24; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l1 + 28; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l7 = unpack('V', $__astroCompiler_M, $t17)[1];
C9176::f9176(($l3 + 128) & 0xFFFFFFFF, $l3, 1211184, 4);
do {
$t18 = $l3 + 128; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ((unpack('V', $__astroCompiler_M, $t18)[1]) === 4294967295);
if ($t19) { break 1; }
$t20 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l8 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l8 + 28; $t22 = $l7; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l8 + 24; $t24 = $l6; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l8 + 20; $t26 = $l2; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l3 + 5; $t28 = 255; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
} while (false);
$t29 = $l3 + 128; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l2 = unpack('V', $__astroCompiler_M, $t29)[1];
C7422::f7422(($l3 + 128) & 0xFFFFFFFF);
do {
do {
$t30 = ($l2 === 4294967295);
if ($t30) { break 1; }
C8888::f8888(($l3 + 20) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF, $l3, $l5);
break 2;
} while (false);
C7437::f7437(($l3 + 76) & 0xFFFFFFFF, $l3);
$t31 = $l3 + 80; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l3 + 64; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l3 + 88; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l3 + 72; $t36 = unpack('V', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
do {
$t37 = $l3 + 76; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l2 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = ($l2 === 4294967294);
if ($t38) { break 1; }
$t39 = $l3 + 108; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l3 + 52; $t41 = unpack('V', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l3 + 100; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l3 + 44; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l3 + 92; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l3 + 36; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l3 + 64; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l3 + 24; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l3 + 72; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = $l3 + 32; $t53 = unpack('V', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l3 + 20; $t55 = $l2; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
break 2;
} while (false);
$t56 = $l3 + 64; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l3 + 112; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l3 + 72; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = $l3 + 120; $t61 = unpack('V', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
C8882::f8882(($l3 + 20) & 0xFFFFFFFF, $l5, ($l3 + 112) & 0xFFFFFFFF, $l3, ($l3 + 56) & 0xFFFFFFFF);
} while (false);
$t62 = $l3 + 24; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l3 + 8; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l3 + 32; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l3 + 16; $t67 = unpack('V', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
do {
do {
$t68 = $l3 + 20; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l2 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = ($l2 === 4294967294);
if ($t69) { break 1; }
$t70 = $l3 + 52; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = $l0 + 32; $t72 = unpack('V', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l3 + 44; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l0 + 24; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l3 + 36; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l0 + 16; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l3 + 16; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = $l0 + 12; $t81 = unpack('V', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l3 + 8; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
$t83 = $l0 + 4; $t84 = unpack('P', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = $l0; $t86 = $l2; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
break 2;
} while (false);
$t87 = $l3 + 8; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l3 + 112; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l3 + 16; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$t91 = $l3 + 120; $t92 = unpack('V', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
C9721::f9721(($l3 + 76) & 0xFFFFFFFF, $l3);
do {
$t93 = $l3 + 76; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l2 = unpack('V', $__astroCompiler_M, $t93)[1];
$t94 = ($l2 === 4294967295);
if ($t94) { break 1; }
$t95 = $l3 + 96; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$t96 = $l0 + 24; $t97 = unpack('V', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l3 + 88; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
$t99 = $l0 + 16; $t100 = unpack('P', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
$t101 = $l3 + 80; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
$t102 = $l0 + 8; $t103 = unpack('P', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
__st64($__astroCompiler_M, $t102, $t103);
$t104 = $l3 + 100; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
$t105 = $l0 + 28; $t106 = unpack('P', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
__st64($__astroCompiler_M, $t105, $t106);
$t107 = $l0 + 4; $t108 = $l2; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l0; $t110 = 4294967295; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
C8883::f8883(($l3 + 112) & 0xFFFFFFFF);
break 2;
} while (false);
$t111 = $l3 + 120; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$t112 = $l0 + 12; $t113 = unpack('V', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l3 + 112; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
$t115 = $l0 + 4; $t116 = unpack('P', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
$t117 = $l0; $t118 = 4294967294; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
} while (false);
do {
$t119 = $l3 + 5; if ($t119 < 0 || $t119 + 1 > $__astroCompiler_N) __oob($t119);
$l0 = ord($__astroCompiler_M[$t119]);
$t120 = ($l0 === 255);
if ($t120) { break 1; }
$t121 = $l3; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
C11463::f11463($l0, unpack('V', $__astroCompiler_M, $t121)[1]);
} while (false);
C11463::f11463($l4, $l1);
$__astroCompiler_G0 = ($l3 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
