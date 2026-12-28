<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8915 {
public static function f8915($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 208) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = ($l3 === 0);
if ($t2) { break 2; }
} while (false);
C8716::f8716(($l4 + 128) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, $l2);
$t3 = $l4 + 128; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l3 === 4294967294);
if ($t4) { break 2; }
$t5 = $l4 + 156; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 28; $t7 = unpack('V', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4 + 148; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 20; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l4 + 140; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 12; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l4 + 132; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 4; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l0; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 5;
} while (false);
$l3 = ($l1 + 12) & 0xFFFFFFFF;
do {
$t19 = $l2 + 184; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = ((unpack('V', $__astroCompiler_M, $t19)[1]) !== 4294967295);
if ($t20) { break 1; }
C244::f244(($l4 + 8) & 0xFFFFFFFF, $l3);
$t21 = $l4 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l4 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = C8916::f8916(unpack('V', $__astroCompiler_M, $t21)[1], unpack('V', $__astroCompiler_M, $t22)[1], $l2);
$t24 = ($t23 === 0);
if ($t24) { break 2; }
$t25 = $l0 + 20; $t26 = 2147483648; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0; $t28 = 4294967295; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
break 5;
} while (false);
C8917::f8917(($l4 + 16) & 0xFFFFFFFF, $l2);
$t29 = $l4 + 16; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l4 + 20; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
C8918::f8918(($l4 + 24) & 0xFFFFFFFF, $l3, unpack('V', $__astroCompiler_M, $t29)[1], unpack('V', $__astroCompiler_M, $t30)[1]);
$t31 = $l4 + 24; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l4 + 76; $t33 = unpack('V', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
__copy($__astroCompiler_M, ($l4 + 80) & 0xFFFFFFFF, ($l4 + 28) & 0xFFFFFFFF, 48);
$t34 = $l4 + 92; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l4 + 96; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = C8916::f8916(unpack('V', $__astroCompiler_M, $t34)[1], unpack('V', $__astroCompiler_M, $t35)[1], $l2);
$t37 = $t36;
if ($t37) { break 2; }
do {
$l3 = ($l2 + 184) & 0xFFFFFFFF;
$t38 = $l3; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = ((unpack('V', $__astroCompiler_M, $t38)[1]) === 4294967295);
if ($t39) { break 1; }
__copy($__astroCompiler_M, ($l4 + 132) & 0xFFFFFFFF, ($l4 + 76) & 0xFFFFFFFF, 52);
$t40 = $l4 + 128; $t41 = 4294967295; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
C620::f620($l3, ($l4 + 128) & 0xFFFFFFFF);
break 2;
} while (false);
C8919::f8919(($l4 + 76) & 0xFFFFFFFF);
} while (false);
C7486::f7486(($l4 + 128) & 0xFFFFFFFF, $l2, 32);
$t42 = $l4 + 128; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l3 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = ($l3 === 4294967294);
if ($t43) { break 2; }
$t44 = $l4 + 156; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = $l0 + 28; $t46 = unpack('V', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l4 + 148; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l0 + 20; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l4 + 140; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l0 + 12; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l4 + 132; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l0 + 4; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = $l0; $t57 = $l3; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
break 3;
} while (false);
$t58 = $l0 + 20; $t59 = 2147483648; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l0; $t61 = 4294967295; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
C8919::f8919(($l4 + 76) & 0xFFFFFFFF);
break 2;
} while (false);
$l3 = ($l2 + 44) & 0xFFFFFFFF;
__copy($__astroCompiler_M, ($l4 + 128) & 0xFFFFFFFF, $l3, 80);
$t62 = $l2 + 116; $t63 = 0; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__st64($__astroCompiler_M, $t62, $t63);
$t64 = $l2 + 44; $t65 = 2; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
C8920::f8920(($l4 + 76) & 0xFFFFFFFF, $l1, $l2);
do {
$t66 = $l4 + 76; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l5 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = ($l5 === 4294967294);
if ($t67) { break 1; }
$t68 = $l4 + 104; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = $l0 + 28; $t70 = unpack('V', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l4 + 96; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 20; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l4 + 88; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 12; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l4 + 80; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 4; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l0; $t81 = $l5; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
break 2;
} while (false);
__copy($__astroCompiler_M, $l3, ($l4 + 128) & 0xFFFFFFFF, 80);
do {
$t82 = $l1 + 28; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = ((unpack('V', $__astroCompiler_M, $t82)[1]) === 0);
if ($t83) { break 1; }
C8874::f8874(($l4 + 76) & 0xFFFFFFFF, $l2, 1204232, 6);
do {
$t84 = $l4 + 76; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l3 = unpack('V', $__astroCompiler_M, $t84)[1];
$t85 = ($l3 === 4294967294);
if ($t85) { break 1; }
$t86 = $l4 + 104; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$t87 = $l0 + 28; $t88 = unpack('V', $__astroCompiler_M, $t86)[1]; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l4 + 96; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
$t90 = $l0 + 20; $t91 = unpack('P', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
__st64($__astroCompiler_M, $t90, $t91);
$t92 = $l4 + 88; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
$t93 = $l0 + 12; $t94 = unpack('P', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
__st64($__astroCompiler_M, $t93, $t94);
$t95 = $l4 + 80; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l0 + 4; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l0; $t99 = $l3; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
break 3;
} while (false);
C244::f244($l4, ($l1 + 28) & 0xFFFFFFFF);
do {
$t100 = $l4; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$t101 = $l4 + 4; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = C8916::f8916(unpack('V', $__astroCompiler_M, $t100)[1], unpack('V', $__astroCompiler_M, $t101)[1], $l2);
$t103 = ($t102 === 0);
if ($t103) { break 1; }
$t104 = $l0 + 20; $t105 = 2147483648; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l0; $t107 = 4294967295; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
break 3;
} while (false);
C7486::f7486(($l4 + 76) & 0xFFFFFFFF, $l2, 41);
$t108 = $l4 + 76; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$l2 = unpack('V', $__astroCompiler_M, $t108)[1];
$t109 = ($l2 === 4294967294);
if ($t109) { break 1; }
$t110 = $l4 + 104; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$t111 = $l0 + 28; $t112 = unpack('V', $__astroCompiler_M, $t110)[1]; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l4 + 96; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
$t114 = $l0 + 20; $t115 = unpack('P', $__astroCompiler_M, $t113)[1]; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
__st64($__astroCompiler_M, $t114, $t115);
$t116 = $l4 + 88; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
$t117 = $l0 + 12; $t118 = unpack('P', $__astroCompiler_M, $t116)[1]; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
__st64($__astroCompiler_M, $t117, $t118);
$t119 = $l4 + 80; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
$t120 = $l0 + 4; $t121 = unpack('P', $__astroCompiler_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
__st64($__astroCompiler_M, $t120, $t121);
$t122 = $l0; $t123 = $l2; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255); $__astroCompiler_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroCompiler_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroCompiler_M[$t122 + 3] = chr(($t123 >> 24) & 255);
break 2;
} while (false);
$t124 = $l0; $t125 = 4294967294; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 208) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
