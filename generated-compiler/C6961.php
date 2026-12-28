<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6961 {
public static function f6961($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
$t0 = C6920::f6920($l1, 42);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = C6920::f6920($l1, 43);
$t3 = $t2;
if ($t3) { break 2; }
$t4 = C6920::f6920($l1, 63);
$t5 = $t4;
if ($t5) { break 3; }
$t6 = $l1 + 20; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l1 + 24; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
do {
do {
do {
$t8 = C6920::f6920($l1, 123);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
C6955::f6955(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l6 = unpack('P', $__astroCompiler_M, $t10)[1];
$t11 = ($l6 !== 2);
if ($t11) { break 1; }
$t12 = $l2 + 16; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l0 + 8; $t14 = -1; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l0; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
break 9;
} while (false);
do {
$t17 = ($l6 !== 1);
if ($t17) { break 1; }
$t18 = $l2 + 20; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l5 = unpack('V', $__astroCompiler_M, $t18)[1];
$l7 = $l5 << (32 & 63);
$t19 = $l2 + 16; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l6 = $l7 | (unpack('V', $__astroCompiler_M, $t19)[1]);
$t20 = C6920::f6920($l1, 125);
$t21 = $t20;
if ($t21) { break 4; }
$t22 = C6920::f6920($l1, 44);
$t23 = ($t22 === 0);
if ($t23) { break 1; }
$t24 = C6920::f6920($l1, 125);
$t25 = $t24;
if ($t25) { break 3; }
C6955::f6955(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t26 = $l2 + 8; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$l8 = unpack('P', $__astroCompiler_M, $t26)[1];
$t27 = ($l8 !== 2);
if ($t27) { break 1; }
$t28 = $l2 + 16; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l1 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l0 + 8; $t30 = -1; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l0; $t32 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
break 10;
} while (false);
$t33 = ($l8 !== 1);
if ($t33) { break 1; }
$t34 = $l2 + 20; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l8 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l2 + 16; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l9 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = C6920::f6920($l1, 125);
$t37 = ($t36 === 0);
if ($t37) { break 1; }
$l8 = $l8 << (32 & 63);
$l9 = $l8 | $l9;
$t38 = __ltu64($l9, $l6);
if ($t38) { break 8; }
do {
$t39 = __ltu64(($l8 | $l7), 9007199254740992);
if ($t39) { break 1; }
$t40 = $l1 + 56; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l3 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l1 + 24; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = C6972::f6972(($l3 + $l4) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroCompiler_M, $t41)[1])) & 0xFFFFFFFF);
$l1 = $t42;
$t43 = $l0 + 8; $t44 = -1; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l0; $t46 = $l1; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
break 10;
} while (false);
$t47 = C6919::f6919($l1);
$t48 = $l0 + 24; $t49 = $t47; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255);
$t50 = $l0 + 16; $t51 = $l9; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l0 + 8; $t53 = 1; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l0; $t55 = $l6; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
break 9;
} while (false);
$t56 = $l1 + 24; $t57 = $l4; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 20; $t59 = $l3; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
} while (false);
$t60 = $l0 + 8; $t61 = 2; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
break 7;
} while (false);
do {
$t62 = ($l5 > 2097151);
if ($t62) { break 1; }
$t63 = C6919::f6919($l1);
$t64 = $l0 + 24; $t65 = $t63; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255);
$t66 = $l0 + 8; $t67 = 0; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l0; $t69 = $l6; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
break 7;
} while (false);
$t70 = $l1 + 56; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l3 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = $l1 + 24; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = C6972::f6972(($l3 + $l4) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroCompiler_M, $t71)[1])) & 0xFFFFFFFF);
$l1 = $t72;
$t73 = $l0 + 8; $t74 = -1; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
$t75 = $l0; $t76 = $l1; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
break 6;
} while (false);
do {
$t77 = ($l5 > 2097151);
if ($t77) { break 1; }
$t78 = C6919::f6919($l1);
$t79 = $l0 + 24; $t80 = $t78; if ($t79 < 0 || $t79 + 1 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255);
$t81 = $l0 + 16; $t82 = $l6; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l0 + 8; $t84 = 1; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = $l0; $t86 = $l6; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
break 6;
} while (false);
$t87 = $l1 + 56; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l3 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = $l1 + 24; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = C6972::f6972(($l3 + $l4) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroCompiler_M, $t88)[1])) & 0xFFFFFFFF);
$l1 = $t89;
$t90 = $l0 + 8; $t91 = -1; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
__st64($__astroCompiler_M, $t90, $t91);
$t92 = $l0; $t93 = $l1; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
break 5;
} while (false);
$t94 = C6919::f6919($l1);
$l1 = $t94;
$t95 = $l0 + 8; $t96 = 0; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l0; $t98 = 0; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = $l0 + 24; $t100 = $l1; if ($t99 < 0 || $t99 + 1 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255);
break 4;
} while (false);
$t101 = C6919::f6919($l1);
$t102 = $l0 + 24; $t103 = $t101; if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255);
$t104 = $l0 + 8; $t105 = 0; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
$t106 = $l0; $t107 = 1; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
break 3;
} while (false);
$t108 = C6919::f6919($l1);
$t109 = $l0 + 24; $t110 = $t108; if ($t109 < 0 || $t109 + 1 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255);
$t111 = $l0 + 16; $t112 = 1; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
__st64($__astroCompiler_M, $t111, $t112);
$t113 = $l0 + 8; $t114 = 1; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
__st64($__astroCompiler_M, $t113, $t114);
$t115 = $l0; $t116 = 0; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
break 2;
} while (false);
$t117 = $l1 + 56; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$l3 = unpack('V', $__astroCompiler_M, $t117)[1];
$t118 = $l1 + 24; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$l1 = unpack('V', $__astroCompiler_M, $t118)[1];
$t119 = $l2 + 28; $t120 = 10; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l2 + 24; $t122 = 1161884; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
C6940::f6940(($l2 + 8) & 0xFFFFFFFF, 1073630, ($l2 + 24) & 0xFFFFFFFF);
$t123 = C6881::f6881(($l2 + 8) & 0xFFFFFFFF);
$t124 = C6877::f6877($t123, ($l3 + $l4) & 0xFFFFFFFF, ($l3 + $l1) & 0xFFFFFFFF);
$t125 = C6882::f6882($t124, 1163040, 73);
$l1 = $t125;
$t126 = $l0 + 8; $t127 = -1; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
__st64($__astroCompiler_M, $t126, $t127);
$t128 = $l0; $t129 = $l1; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255); $__astroCompiler_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroCompiler_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroCompiler_M[$t128 + 3] = chr(($t129 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
