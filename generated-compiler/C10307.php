<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10307 {
public static function f10307($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 32; $t1 = 1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$t2 = $l3 + 33; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l4 = ($l1 + 60) & 0xFFFFFFFF;
$t4 = C10231::f10231($l4, ($l3 + 32) & 0xFFFFFFFF);
$l5 = $t4;
C8883::f8883(($l3 + 32) & 0xFFFFFFFF);
do {
do {
$t5 = ($l5 === 0);
if ($t5) { break 1; }
C8686::f8686(($l3 + 32) & 0xFFFFFFFF, $l4, $l2);
$t6 = $l3 + 32; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l4 === 4294967294);
if ($t7) { break 1; }
$t8 = $l3 + 60; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 28; $t10 = unpack('V', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l3 + 52; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 20; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l3 + 44; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 12; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l3 + 36; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 4; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l0; $t21 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
break 2;
} while (false);
$t22 = $l3 + 32; $t23 = 0; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = C8995::f8995($l1, ($l3 + 32) & 0xFFFFFFFF);
$l4 = $t24;
C8996::f8996(($l3 + 32) & 0xFFFFFFFF);
do {
$t25 = ($l4 === 0);
if ($t25) { break 1; }
do {
$t26 = ($l5 === 0);
if ($t26) { break 1; }
C8874::f8874(($l3 + 32) & 0xFFFFFFFF, $l2, 1204328, 1);
$t27 = $l3 + 32; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l5 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = ($l5 === 4294967294);
if ($t28) { break 1; }
$t29 = $l3 + 60; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 28; $t31 = unpack('V', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3 + 52; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 20; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l3 + 44; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 12; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l3 + 36; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 4; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l0; $t42 = $l5; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
break 3;
} while (false);
C8716::f8716(($l3 + 32) & 0xFFFFFFFF, $l1, $l2);
do {
$t43 = $l3 + 32; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l5 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = ($l5 === 4294967294);
if ($t44) { break 1; }
$t45 = $l3 + 60; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 28; $t47 = unpack('V', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l3 + 52; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l0 + 20; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l3 + 44; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l0 + 12; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l3 + 36; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l0 + 4; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l0; $t58 = $l5; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
break 3;
} while (false);
$l5 = 1;
} while (false);
$l4 = ($l1 + 20) & 0xFFFFFFFF;
C10337::f10337(($l3 + 8) & 0xFFFFFFFF, $l4);
do {
do {
do {
$t59 = C10341::f10341(($l3 + 8) & 0xFFFFFFFF);
$t60 = ($t59 === 0);
if ($t60) { break 1; }
$t61 = $l3 + 40; $t62 = 4294967295; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l3 + 32; $t64 = 4294967295; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = C10273::f10273(($l1 + 44) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
$l6 = $t65;
C9292::f9292(($l3 + 32) & 0xFFFFFFFF);
$t66 = ($l6 === 0);
if ($t66) { break 2; }
} while (false);
do {
$t67 = ($l5 === 0);
if ($t67) { break 1; }
C8874::f8874(($l3 + 32) & 0xFFFFFFFF, $l2, 1204328, 1);
$t68 = $l3 + 32; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l5 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = ($l5 === 4294967294);
if ($t69) { break 1; }
$t70 = $l3 + 60; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = $l0 + 28; $t72 = unpack('V', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l3 + 52; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l0 + 20; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l3 + 44; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l0 + 12; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l3 + 36; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l0 + 4; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
break 3;
} while (false);
C8790::f8790(($l3 + 32) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l2);
do {
$t82 = $l3 + 32; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l5 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = ($l5 === 4294967294);
if ($t83) { break 1; }
$t84 = $l3 + 60; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$t85 = $l0 + 28; $t86 = unpack('V', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l3 + 52; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l0 + 20; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l3 + 44; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l0 + 12; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l3 + 36; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$t94 = $l0 + 4; $t95 = unpack('P', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
break 3;
} while (false);
$t96 = $l3 + 40; $t97 = 4294967295; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l3 + 32; $t99 = 4294967295; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$l7 = ($l1 + 44) & 0xFFFFFFFF;
$t100 = C10273::f10273($l7, ($l3 + 32) & 0xFFFFFFFF);
$l6 = $t100;
C9292::f9292(($l3 + 32) & 0xFFFFFFFF);
$l5 = 1;
$t101 = ($l6 === 0);
if ($t101) { break 1; }
C7476::f7476(($l3 + 32) & 0xFFFFFFFF, $l2, 47, 1);
do {
$t102 = $l3 + 32; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$l5 = unpack('V', $__astroCompiler_M, $t102)[1];
$t103 = ($l5 === 4294967294);
if ($t103) { break 1; }
$t104 = $l3 + 60; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$t105 = $l0 + 28; $t106 = unpack('V', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l3 + 52; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
$t108 = $l0 + 20; $t109 = unpack('P', $__astroCompiler_M, $t107)[1]; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
__st64($__astroCompiler_M, $t108, $t109);
$t110 = $l3 + 44; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
$t111 = $l0 + 12; $t112 = unpack('P', $__astroCompiler_M, $t110)[1]; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
__st64($__astroCompiler_M, $t111, $t112);
$t113 = $l3 + 36; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
$t114 = $l0 + 4; $t115 = unpack('P', $__astroCompiler_M, $t113)[1]; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
__st64($__astroCompiler_M, $t114, $t115);
break 3;
} while (false);
C10100::f10100(($l3 + 32) & 0xFFFFFFFF, $l7, $l2);
do {
$t116 = $l3 + 32; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$l5 = unpack('V', $__astroCompiler_M, $t116)[1];
$t117 = ($l5 === 4294967294);
if ($t117) { break 1; }
$t118 = $l3 + 60; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$t119 = $l0 + 28; $t120 = unpack('V', $__astroCompiler_M, $t118)[1]; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l3 + 52; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
$t122 = $l0 + 20; $t123 = unpack('P', $__astroCompiler_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
__st64($__astroCompiler_M, $t122, $t123);
$t124 = $l3 + 44; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
$t125 = $l0 + 12; $t126 = unpack('P', $__astroCompiler_M, $t124)[1]; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
__st64($__astroCompiler_M, $t125, $t126);
$t127 = $l3 + 36; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
$t128 = $l0 + 4; $t129 = unpack('P', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
__st64($__astroCompiler_M, $t128, $t129);
break 3;
} while (false);
$l5 = 1;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t130 = $l1 + 72; if ($t130 < 0 || $t130 + 1 > $__astroCompiler_N) __oob($t130);
$t131 = $l1 + 73; if ($t131 < 0 || $t131 + 1 > $__astroCompiler_N) __oob($t131);
$t132 = (((ord($__astroCompiler_M[$t130])) | (ord($__astroCompiler_M[$t131]))) === 0);
if ($t132) { break 1; }
$t133 = $l5;
if ($t133) { break 2; }
break 3;
} while (false);
$t134 = $l1 + 74; if ($t134 < 0 || $t134 + 1 > $__astroCompiler_N) __oob($t134);
$t135 = ((ord($__astroCompiler_M[$t134])) === 0);
if ($t135) { break 6; }
$l6 = ($l1 + 74) & 0xFFFFFFFF;
$t136 = $l5;
if ($t136) { break 3; }
break 4;
} while (false);
C8874::f8874(($l3 + 32) & 0xFFFFFFFF, $l2, 1204328, 1);
$t137 = $l3 + 32; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$l5 = unpack('V', $__astroCompiler_M, $t137)[1];
$t138 = ($l5 === 4294967294);
if ($t138) { break 1; }
$t139 = $l3 + 60; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$t140 = $l0 + 28; $t141 = unpack('V', $__astroCompiler_M, $t139)[1]; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l3 + 52; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
$t143 = $l0 + 20; $t144 = unpack('P', $__astroCompiler_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
__st64($__astroCompiler_M, $t143, $t144);
$t145 = $l3 + 44; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
$t146 = $l0 + 12; $t147 = unpack('P', $__astroCompiler_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
__st64($__astroCompiler_M, $t146, $t147);
$t148 = $l3 + 36; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
$t149 = $l0 + 4; $t150 = unpack('P', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__st64($__astroCompiler_M, $t149, $t150);
break 6;
} while (false);
C10235::f10235(($l3 + 32) & 0xFFFFFFFF, ($l1 + 72) & 0xFFFFFFFF, $l2);
do {
$t151 = $l3 + 32; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$l5 = unpack('V', $__astroCompiler_M, $t151)[1];
$t152 = ($l5 === 4294967294);
if ($t152) { break 1; }
$t153 = $l3 + 60; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$t154 = $l0 + 28; $t155 = unpack('V', $__astroCompiler_M, $t153)[1]; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255); $__astroCompiler_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroCompiler_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroCompiler_M[$t154 + 3] = chr(($t155 >> 24) & 255);
$t156 = $l3 + 52; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
$t157 = $l0 + 20; $t158 = unpack('P', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
__st64($__astroCompiler_M, $t157, $t158);
$t159 = $l3 + 44; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
$t160 = $l0 + 12; $t161 = unpack('P', $__astroCompiler_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroCompiler_N) __oob($t160);
__st64($__astroCompiler_M, $t160, $t161);
$t162 = $l3 + 36; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
$t163 = $l0 + 4; $t164 = unpack('P', $__astroCompiler_M, $t162)[1]; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
__st64($__astroCompiler_M, $t163, $t164);
break 6;
} while (false);
$t165 = $l1 + 74; if ($t165 < 0 || $t165 + 1 > $__astroCompiler_N) __oob($t165);
$t166 = ((ord($__astroCompiler_M[$t165])) === 0);
if ($t166) { break 3; }
$l6 = ($l1 + 74) & 0xFFFFFFFF;
} while (false);
C8874::f8874(($l3 + 32) & 0xFFFFFFFF, $l2, 1204328, 1);
$t167 = $l3 + 32; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$l5 = unpack('V', $__astroCompiler_M, $t167)[1];
$t168 = ($l5 === 4294967294);
if ($t168) { break 1; }
$t169 = $l3 + 60; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$t170 = $l0 + 28; $t171 = unpack('V', $__astroCompiler_M, $t169)[1]; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$__astroCompiler_M[$t170] = chr($t171 & 255); $__astroCompiler_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroCompiler_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroCompiler_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l3 + 52; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
$t173 = $l0 + 20; $t174 = unpack('P', $__astroCompiler_M, $t172)[1]; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
__st64($__astroCompiler_M, $t173, $t174);
$t175 = $l3 + 44; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
$t176 = $l0 + 12; $t177 = unpack('P', $__astroCompiler_M, $t175)[1]; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
__st64($__astroCompiler_M, $t176, $t177);
$t178 = $l3 + 36; if ($t178 < 0 || $t178 + 8 > $__astroCompiler_N) __oob($t178);
$t179 = $l0 + 4; $t180 = unpack('P', $__astroCompiler_M, $t178)[1]; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
__st64($__astroCompiler_M, $t179, $t180);
break 4;
} while (false);
C10304::f10304(($l3 + 32) & 0xFFFFFFFF, $l6, $l2);
$t181 = $l3 + 32; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$l5 = unpack('V', $__astroCompiler_M, $t181)[1];
$t182 = ($l5 === 4294967294);
if ($t182) { break 1; }
$t183 = $l3 + 60; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$t184 = $l0 + 28; $t185 = unpack('V', $__astroCompiler_M, $t183)[1]; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$__astroCompiler_M[$t184] = chr($t185 & 255); $__astroCompiler_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroCompiler_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroCompiler_M[$t184 + 3] = chr(($t185 >> 24) & 255);
$t186 = $l3 + 52; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
$t187 = $l0 + 20; $t188 = unpack('P', $__astroCompiler_M, $t186)[1]; if ($t187 < 0 || $t187 + 8 > $__astroCompiler_N) __oob($t187);
__st64($__astroCompiler_M, $t187, $t188);
$t189 = $l3 + 44; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
$t190 = $l0 + 12; $t191 = unpack('P', $__astroCompiler_M, $t189)[1]; if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
__st64($__astroCompiler_M, $t190, $t191);
$t192 = $l3 + 36; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
$t193 = $l0 + 4; $t194 = unpack('P', $__astroCompiler_M, $t192)[1]; if ($t193 < 0 || $t193 + 8 > $__astroCompiler_N) __oob($t193);
__st64($__astroCompiler_M, $t193, $t194);
break 3;
} while (false);
$l5 = 1;
} while (false);
do {
do {
do {
do {
do {
$t195 = $l1 + 75; if ($t195 < 0 || $t195 + 1 > $__astroCompiler_N) __oob($t195);
$t196 = ((ord($__astroCompiler_M[$t195])) !== 1);
if ($t196) { break 1; }
$t197 = C10342::f10342(($l1 + 76) & 0xFFFFFFFF, 1078976);
$t198 = ($t197 === 0);
if ($t198) { break 2; }
$t199 = $l1 + 76; if ($t199 < 0 || $t199 + 1 > $__astroCompiler_N) __oob($t199);
$t200 = (((ord($__astroCompiler_M[$t199])) & 255) > 2);
if ($t200) { break 2; }
} while (false);
do {
$t201 = ($l5 === 0);
if ($t201) { break 1; }
C8874::f8874(($l3 + 32) & 0xFFFFFFFF, $l2, 1204328, 1);
$t202 = $l3 + 32; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$l5 = unpack('V', $__astroCompiler_M, $t202)[1];
$t203 = ($l5 === 4294967294);
if ($t203) { break 1; }
$t204 = $l3 + 60; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$t205 = $l0 + 28; $t206 = unpack('V', $__astroCompiler_M, $t204)[1]; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$__astroCompiler_M[$t205] = chr($t206 & 255); $__astroCompiler_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroCompiler_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroCompiler_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$t207 = $l3 + 52; if ($t207 < 0 || $t207 + 8 > $__astroCompiler_N) __oob($t207);
$t208 = $l0 + 20; $t209 = unpack('P', $__astroCompiler_M, $t207)[1]; if ($t208 < 0 || $t208 + 8 > $__astroCompiler_N) __oob($t208);
__st64($__astroCompiler_M, $t208, $t209);
$t210 = $l3 + 44; if ($t210 < 0 || $t210 + 8 > $__astroCompiler_N) __oob($t210);
$t211 = $l0 + 12; $t212 = unpack('P', $__astroCompiler_M, $t210)[1]; if ($t211 < 0 || $t211 + 8 > $__astroCompiler_N) __oob($t211);
__st64($__astroCompiler_M, $t211, $t212);
$t213 = $l3 + 36; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
$t214 = $l0 + 4; $t215 = unpack('P', $__astroCompiler_M, $t213)[1]; if ($t214 < 0 || $t214 + 8 > $__astroCompiler_N) __oob($t214);
__st64($__astroCompiler_M, $t214, $t215);
break 6;
} while (false);
$l6 = ($l1 + 75) & 0xFFFFFFFF;
C10140::f10140(($l3 + 32) & 0xFFFFFFFF, $l6, $l2);
do {
$t216 = $l3 + 32; if ($t216 < 0 || $t216 + 4 > $__astroCompiler_N) __oob($t216);
$l5 = unpack('V', $__astroCompiler_M, $t216)[1];
$t217 = ($l5 === 4294967294);
if ($t217) { break 1; }
$t218 = $l3 + 60; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$t219 = $l0 + 28; $t220 = unpack('V', $__astroCompiler_M, $t218)[1]; if ($t219 < 0 || $t219 + 4 > $__astroCompiler_N) __oob($t219);
$__astroCompiler_M[$t219] = chr($t220 & 255); $__astroCompiler_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroCompiler_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroCompiler_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$t221 = $l3 + 52; if ($t221 < 0 || $t221 + 8 > $__astroCompiler_N) __oob($t221);
$t222 = $l0 + 20; $t223 = unpack('P', $__astroCompiler_M, $t221)[1]; if ($t222 < 0 || $t222 + 8 > $__astroCompiler_N) __oob($t222);
__st64($__astroCompiler_M, $t222, $t223);
$t224 = $l3 + 44; if ($t224 < 0 || $t224 + 8 > $__astroCompiler_N) __oob($t224);
$t225 = $l0 + 12; $t226 = unpack('P', $__astroCompiler_M, $t224)[1]; if ($t225 < 0 || $t225 + 8 > $__astroCompiler_N) __oob($t225);
__st64($__astroCompiler_M, $t225, $t226);
$t227 = $l3 + 36; if ($t227 < 0 || $t227 + 8 > $__astroCompiler_N) __oob($t227);
$t228 = $l0 + 4; $t229 = unpack('P', $__astroCompiler_M, $t227)[1]; if ($t228 < 0 || $t228 + 8 > $__astroCompiler_N) __oob($t228);
__st64($__astroCompiler_M, $t228, $t229);
break 6;
} while (false);
$l5 = 1;
$t230 = C10342::f10342(($l1 + 76) & 0xFFFFFFFF, $l6);
$t231 = $t230;
if ($t231) { break 2; }
} while (false);
do {
$t232 = C10342::f10342(($l1 + 76) & 0xFFFFFFFF, 1078976);
$t233 = $t232;
if ($t233) { break 1; }
$t234 = $l5;
if ($t234) { break 4; }
do {
$t235 = $l2 + 228; if ($t235 < 0 || $t235 + 1 > $__astroCompiler_N) __oob($t235);
$t236 = ord($__astroCompiler_M[$t235]);
if ($t236) { break 1; }
C8874::f8874(($l3 + 32) & 0xFFFFFFFF, $l2, 1204436, 4);
$t237 = $l3 + 32; if ($t237 < 0 || $t237 + 4 > $__astroCompiler_N) __oob($t237);
$l5 = unpack('V', $__astroCompiler_M, $t237)[1];
$t238 = ($l5 === 4294967294);
if ($t238) { break 5; }
$t239 = $l3 + 60; if ($t239 < 0 || $t239 + 4 > $__astroCompiler_N) __oob($t239);
$t240 = $l0 + 28; $t241 = unpack('V', $__astroCompiler_M, $t239)[1]; if ($t240 < 0 || $t240 + 4 > $__astroCompiler_N) __oob($t240);
$__astroCompiler_M[$t240] = chr($t241 & 255); $__astroCompiler_M[$t240 + 1] = chr(($t241 >> 8) & 255); $__astroCompiler_M[$t240 + 2] = chr(($t241 >> 16) & 255); $__astroCompiler_M[$t240 + 3] = chr(($t241 >> 24) & 255);
$t242 = $l3 + 52; if ($t242 < 0 || $t242 + 8 > $__astroCompiler_N) __oob($t242);
$t243 = $l0 + 20; $t244 = unpack('P', $__astroCompiler_M, $t242)[1]; if ($t243 < 0 || $t243 + 8 > $__astroCompiler_N) __oob($t243);
__st64($__astroCompiler_M, $t243, $t244);
$t245 = $l3 + 44; if ($t245 < 0 || $t245 + 8 > $__astroCompiler_N) __oob($t245);
$t246 = $l0 + 12; $t247 = unpack('P', $__astroCompiler_M, $t245)[1]; if ($t246 < 0 || $t246 + 8 > $__astroCompiler_N) __oob($t246);
__st64($__astroCompiler_M, $t246, $t247);
$t248 = $l3 + 36; if ($t248 < 0 || $t248 + 8 > $__astroCompiler_N) __oob($t248);
$t249 = $l0 + 4; $t250 = unpack('P', $__astroCompiler_M, $t248)[1]; if ($t249 < 0 || $t249 + 8 > $__astroCompiler_N) __oob($t249);
__st64($__astroCompiler_M, $t249, $t250);
break 6;
} while (false);
C10310::f10310(($l3 + 32) & 0xFFFFFFFF, $l4, $l2);
$t251 = $l3 + 32; if ($t251 < 0 || $t251 + 4 > $__astroCompiler_N) __oob($t251);
$l5 = unpack('V', $__astroCompiler_M, $t251)[1];
$t252 = ($l5 === 4294967294);
if ($t252) { break 4; }
$t253 = $l3 + 60; if ($t253 < 0 || $t253 + 4 > $__astroCompiler_N) __oob($t253);
$t254 = $l0 + 28; $t255 = unpack('V', $__astroCompiler_M, $t253)[1]; if ($t254 < 0 || $t254 + 4 > $__astroCompiler_N) __oob($t254);
$__astroCompiler_M[$t254] = chr($t255 & 255); $__astroCompiler_M[$t254 + 1] = chr(($t255 >> 8) & 255); $__astroCompiler_M[$t254 + 2] = chr(($t255 >> 16) & 255); $__astroCompiler_M[$t254 + 3] = chr(($t255 >> 24) & 255);
$t256 = $l3 + 52; if ($t256 < 0 || $t256 + 8 > $__astroCompiler_N) __oob($t256);
$t257 = $l0 + 20; $t258 = unpack('P', $__astroCompiler_M, $t256)[1]; if ($t257 < 0 || $t257 + 8 > $__astroCompiler_N) __oob($t257);
__st64($__astroCompiler_M, $t257, $t258);
$t259 = $l3 + 44; if ($t259 < 0 || $t259 + 8 > $__astroCompiler_N) __oob($t259);
$t260 = $l0 + 12; $t261 = unpack('P', $__astroCompiler_M, $t259)[1]; if ($t260 < 0 || $t260 + 8 > $__astroCompiler_N) __oob($t260);
__st64($__astroCompiler_M, $t260, $t261);
$t262 = $l3 + 36; if ($t262 < 0 || $t262 + 8 > $__astroCompiler_N) __oob($t262);
$t263 = $l0 + 4; $t264 = unpack('P', $__astroCompiler_M, $t262)[1]; if ($t263 < 0 || $t263 + 8 > $__astroCompiler_N) __oob($t263);
__st64($__astroCompiler_M, $t263, $t264);
break 5;
} while (false);
$t265 = ($l5 === 0);
if ($t265) { break 2; }
} while (false);
C8874::f8874(($l3 + 32) & 0xFFFFFFFF, $l2, 1204328, 1);
$t266 = $l3 + 32; if ($t266 < 0 || $t266 + 4 > $__astroCompiler_N) __oob($t266);
$l5 = unpack('V', $__astroCompiler_M, $t266)[1];
$t267 = ($l5 === 4294967294);
if ($t267) { break 1; }
$t268 = $l3 + 60; if ($t268 < 0 || $t268 + 4 > $__astroCompiler_N) __oob($t268);
$t269 = $l0 + 28; $t270 = unpack('V', $__astroCompiler_M, $t268)[1]; if ($t269 < 0 || $t269 + 4 > $__astroCompiler_N) __oob($t269);
$__astroCompiler_M[$t269] = chr($t270 & 255); $__astroCompiler_M[$t269 + 1] = chr(($t270 >> 8) & 255); $__astroCompiler_M[$t269 + 2] = chr(($t270 >> 16) & 255); $__astroCompiler_M[$t269 + 3] = chr(($t270 >> 24) & 255);
$t271 = $l3 + 52; if ($t271 < 0 || $t271 + 8 > $__astroCompiler_N) __oob($t271);
$t272 = $l0 + 20; $t273 = unpack('P', $__astroCompiler_M, $t271)[1]; if ($t272 < 0 || $t272 + 8 > $__astroCompiler_N) __oob($t272);
__st64($__astroCompiler_M, $t272, $t273);
$t274 = $l3 + 44; if ($t274 < 0 || $t274 + 8 > $__astroCompiler_N) __oob($t274);
$t275 = $l0 + 12; $t276 = unpack('P', $__astroCompiler_M, $t274)[1]; if ($t275 < 0 || $t275 + 8 > $__astroCompiler_N) __oob($t275);
__st64($__astroCompiler_M, $t275, $t276);
$t277 = $l3 + 36; if ($t277 < 0 || $t277 + 8 > $__astroCompiler_N) __oob($t277);
$t278 = $l0 + 4; $t279 = unpack('P', $__astroCompiler_M, $t277)[1]; if ($t278 < 0 || $t278 + 8 > $__astroCompiler_N) __oob($t278);
__st64($__astroCompiler_M, $t278, $t279);
break 3;
} while (false);
C10180::f10180(($l3 + 32) & 0xFFFFFFFF, ($l1 + 76) & 0xFFFFFFFF, $l2);
$t280 = $l3 + 32; if ($t280 < 0 || $t280 + 4 > $__astroCompiler_N) __oob($t280);
$l5 = unpack('V', $__astroCompiler_M, $t280)[1];
$t281 = ($l5 === 4294967294);
if ($t281) { break 1; }
$t282 = $l3 + 60; if ($t282 < 0 || $t282 + 4 > $__astroCompiler_N) __oob($t282);
$t283 = $l0 + 28; $t284 = unpack('V', $__astroCompiler_M, $t282)[1]; if ($t283 < 0 || $t283 + 4 > $__astroCompiler_N) __oob($t283);
$__astroCompiler_M[$t283] = chr($t284 & 255); $__astroCompiler_M[$t283 + 1] = chr(($t284 >> 8) & 255); $__astroCompiler_M[$t283 + 2] = chr(($t284 >> 16) & 255); $__astroCompiler_M[$t283 + 3] = chr(($t284 >> 24) & 255);
$t285 = $l3 + 52; if ($t285 < 0 || $t285 + 8 > $__astroCompiler_N) __oob($t285);
$t286 = $l0 + 20; $t287 = unpack('P', $__astroCompiler_M, $t285)[1]; if ($t286 < 0 || $t286 + 8 > $__astroCompiler_N) __oob($t286);
__st64($__astroCompiler_M, $t286, $t287);
$t288 = $l3 + 44; if ($t288 < 0 || $t288 + 8 > $__astroCompiler_N) __oob($t288);
$t289 = $l0 + 12; $t290 = unpack('P', $__astroCompiler_M, $t288)[1]; if ($t289 < 0 || $t289 + 8 > $__astroCompiler_N) __oob($t289);
__st64($__astroCompiler_M, $t289, $t290);
$t291 = $l3 + 36; if ($t291 < 0 || $t291 + 8 > $__astroCompiler_N) __oob($t291);
$t292 = $l0 + 4; $t293 = unpack('P', $__astroCompiler_M, $t291)[1]; if ($t292 < 0 || $t292 + 8 > $__astroCompiler_N) __oob($t292);
__st64($__astroCompiler_M, $t292, $t293);
break 2;
} while (false);
$t294 = $l0; $t295 = 4294967294; if ($t294 < 0 || $t294 + 4 > $__astroCompiler_N) __oob($t294);
$__astroCompiler_M[$t294] = chr($t295 & 255); $__astroCompiler_M[$t294 + 1] = chr(($t295 >> 8) & 255); $__astroCompiler_M[$t294 + 2] = chr(($t295 >> 16) & 255); $__astroCompiler_M[$t294 + 3] = chr(($t295 >> 24) & 255);
C9323::f9323(($l3 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t296 = $l0; $t297 = $l5; if ($t296 < 0 || $t296 + 4 > $__astroCompiler_N) __oob($t296);
$__astroCompiler_M[$t296] = chr($t297 & 255); $__astroCompiler_M[$t296 + 1] = chr(($t297 >> 8) & 255); $__astroCompiler_M[$t296 + 2] = chr(($t297 >> 16) & 255); $__astroCompiler_M[$t296 + 3] = chr(($t297 >> 24) & 255);
C9323::f9323(($l3 + 8) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
