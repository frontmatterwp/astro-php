<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9936 {
public static function f9936($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C7511::f7511(($l2 + 24) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 28; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
C10468::f10468(($l2 + 32) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 36; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
$t3 = $l2 + 32; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l5 === 4294967295);
if ($t4) { break 1; }
$t5 = $l2 + 48; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 20; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l2 + 40; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 12; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l2 + 56; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 28; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l0 + 8; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 4; $t17 = $l5; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0; $t19 = 4294967295; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 2;
} while (false);
C244::f244(($l2 + 16) & 0xFFFFFFFF, $l1);
$t20 = $l2 + 16; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l2 + 20; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C7513::f7513(($l2 + 8) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, 17, unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1]);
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
$t22 = $l2 + 8; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l5 = unpack('V', $__astroCompiler_M, $t22)[1];
$l6 = ($l5) ? $l5 : 1198568;
$t23 = $l2 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = ($l5) ? (unpack('V', $__astroCompiler_M, $t23)[1]) : 1;
$t24 = C716::f716($l6, $l5, 1217420, 17);
$t25 = $t24;
if ($t25) { break 1; }
$t26 = C716::f716($l6, $l5, 1217437, 12);
$t27 = $t26;
if ($t27) { break 2; }
$t28 = C716::f716($l6, $l5, 1217449, 17);
$t29 = $t28;
if ($t29) { break 3; }
$t30 = C716::f716($l6, $l5, 1217466, 12);
$t31 = $t30;
if ($t31) { break 4; }
$t32 = C716::f716($l6, $l5, 1217478, 12);
$t33 = $t32;
if ($t33) { break 5; }
$t34 = C716::f716($l6, $l5, 1217490, 9);
$t35 = $t34;
if ($t35) { break 6; }
$t36 = C716::f716($l6, $l5, 1217499, 10);
$t37 = $t36;
if ($t37) { break 7; }
$t38 = C716::f716($l6, $l5, 1217509, 10);
$t39 = $t38;
if ($t39) { break 8; }
$t40 = C716::f716($l6, $l5, 1217519, 10);
$t41 = $t40;
if ($t41) { break 9; }
$t42 = C716::f716($l6, $l5, 1217529, 8);
$t43 = $t42;
if ($t43) { break 10; }
do {
$t44 = C716::f716($l6, $l5, 1217537, 11);
$t45 = $t44;
if ($t45) { break 1; }
C7514::f7514($l2, $l1);
$t46 = $l2; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$l7 = unpack('P', $__astroCompiler_M, $t46)[1];
$t47 = $l0 + 32; $t48 = $l3; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l0 + 28; $t50 = $l4; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l0 + 8; $t52 = $l7; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l0; $t54 = 12884901887; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
break 12;
} while (false);
$t55 = $l0; $t56 = 4294967294; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l0 + 4; $t58 = 10; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255);
break 11;
} while (false);
$t59 = $l0; $t60 = 4294967294; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l0 + 4; $t62 = 0; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255);
break 10;
} while (false);
$t63 = $l0; $t64 = 4294967294; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l0 + 4; $t66 = 1; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255);
break 9;
} while (false);
$t67 = $l0; $t68 = 4294967294; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l0 + 4; $t70 = 2; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255);
break 8;
} while (false);
$t71 = $l0; $t72 = 4294967294; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l0 + 4; $t74 = 3; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255);
break 7;
} while (false);
$t75 = $l0; $t76 = 4294967294; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l0 + 4; $t78 = 4; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255);
break 6;
} while (false);
$t79 = $l0; $t80 = 4294967294; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l0 + 4; $t82 = 5; if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255);
break 5;
} while (false);
$t83 = $l0; $t84 = 4294967294; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l0 + 4; $t86 = 6; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255);
break 4;
} while (false);
$t87 = $l0; $t88 = 4294967294; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0 + 4; $t90 = 7; if ($t89 < 0 || $t89 + 1 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255);
break 3;
} while (false);
$t91 = $l0; $t92 = 4294967294; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l0 + 4; $t94 = 8; if ($t93 < 0 || $t93 + 1 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255);
break 2;
} while (false);
$t95 = $l0; $t96 = 4294967294; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l0 + 4; $t98 = 9; if ($t97 < 0 || $t97 + 1 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
