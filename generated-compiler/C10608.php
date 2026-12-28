<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10608 {
public static function f10608($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l4 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
C9176::f9176(($l2 + 76) & 0xFFFFFFFF, $l1, 1204329, 6);
do {
$t5 = $l2 + 76; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 4294967295);
if ($t6) { break 1; }
$t7 = $l1 + 5; $t8 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l4 + 28; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l4 + 24; $t13 = $l6; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 20; $t15 = $l7; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
$t16 = $l2 + 76; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l4 = unpack('V', $__astroCompiler_M, $t16)[1];
C7422::f7422(($l2 + 76) & 0xFFFFFFFF);
do {
do {
do {
$t17 = ($l4 === 4294967295);
if ($t17) { break 1; }
C9068::f9068(($l2 + 40) & 0xFFFFFFFF, $l1);
do {
do {
do {
$t18 = $l2 + 40; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ((unpack('V', $__astroCompiler_M, $t18)[1]) === 4294967294);
if ($t19) { break 1; }
C7435::f7435(($l2 + 40) & 0xFFFFFFFF);
C9066::f9066(($l2 + 40) & 0xFFFFFFFF, $l1);
$t20 = C10454::f10454(($l2 + 40) & 0xFFFFFFFF);
$l3 = $t20;
$t21 = $l1 + 5; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l5 = ord($__astroCompiler_M[$t21]);
$t22 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l4 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l4 + 28; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l6 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l4 + 24; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l7 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l4 + 20; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l4 = unpack('V', $__astroCompiler_M, $t25)[1];
C10977::f10977(($l2 + 108) & 0xFFFFFFFF, $l1);
do {
$t26 = $l2 + 108; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = ((unpack('V', $__astroCompiler_M, $t26)[1]) === 4294967294);
if ($t27) { break 1; }
$t28 = $l1 + 5; $t29 = $l5; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
$t30 = $l1; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l5 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l5 + 28; $t32 = $l6; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l5 + 24; $t34 = $l7; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l5 + 20; $t36 = $l4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
$l4 = $l3 & 255;
$t37 = $l2 + 108; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = ((unpack('V', $__astroCompiler_M, $t37)[1]) === 4294967294);
if ($t38) { break 2; }
C7435::f7435(($l2 + 108) & 0xFFFFFFFF);
C7511::f7511(($l2 + 32) & 0xFFFFFFFF, $l1);
$t39 = $l2 + 36; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l5 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l2 + 32; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l6 = unpack('V', $__astroCompiler_M, $t40)[1];
C10468::f10468(($l2 + 40) & 0xFFFFFFFF, $l1);
$t41 = $l2 + 44; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l1 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l2 + 40; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l3 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = ($l3 === 4294967295);
if ($t43) { break 3; }
$t44 = $l2 + 56; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l0 + 20; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l2 + 48; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l0 + 12; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l2 + 64; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l0 + 28; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l0 + 8; $t54 = $l1; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l0 + 4; $t56 = $l3; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l0; $t58 = 4294967295; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
break 6;
} while (false);
$t59 = $l2 + 44; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$t60 = $l0 + 5; $t61 = ord($__astroCompiler_M[$t59]); if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255);
$t62 = $l0 + 4; $t63 = 4; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255);
$t64 = $l0; $t65 = 4294967294; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
C7435::f7435(($l2 + 40) & 0xFFFFFFFF);
break 5;
} while (false);
$t66 = $l2 + 112; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$t67 = $l0 + 5; $t68 = ord($__astroCompiler_M[$t66]); if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255);
$t69 = $l0 + 4; $t70 = $l4; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255);
$t71 = $l0; $t72 = 4294967294; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
C7435::f7435(($l2 + 108) & 0xFFFFFFFF);
break 4;
} while (false);
C244::f244(($l2 + 24) & 0xFFFFFFFF, $l1);
$t73 = $l2 + 24; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = $l2 + 28; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
C7513::f7513(($l2 + 16) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF, 5, unpack('V', $__astroCompiler_M, $t73)[1], unpack('V', $__astroCompiler_M, $t74)[1]);
$t75 = $l2 + 16; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l3 = unpack('V', $__astroCompiler_M, $t75)[1];
$l7 = ($l3) ? $l3 : 1198568;
$t76 = $l2 + 20; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l3 = ($l3) ? (unpack('V', $__astroCompiler_M, $t76)[1]) : 1;
$t77 = C716::f716($l7, $l3, 1199315, 4);
$t78 = $t77;
if ($t78) { break 2; }
do {
$t79 = C716::f716($l7, $l3, 1199319, 5);
$t80 = $t79;
if ($t80) { break 1; }
C7514::f7514(($l2 + 8) & 0xFFFFFFFF, $l1);
$t81 = $l2 + 8; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
$l8 = unpack('P', $__astroCompiler_M, $t81)[1];
$t82 = $l0 + 32; $t83 = $l5; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l0 + 28; $t85 = $l6; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l0 + 8; $t87 = $l8; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
$t88 = $l0; $t89 = 12884901887; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
break 4;
} while (false);
$t90 = $l0 + 5; $t91 = $l4; if ($t90 < 0 || $t90 + 1 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255);
$t92 = $l0 + 4; $t93 = 7; if ($t92 < 0 || $t92 + 1 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255);
$t94 = $l0; $t95 = 4294967294; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
break 3;
} while (false);
$t96 = $l0; $t97 = 4294967294; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l0 + 4; $t99 = 3; if ($t98 < 0 || $t98 + 1 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255);
break 2;
} while (false);
$t100 = $l0 + 5; $t101 = $l4; if ($t100 < 0 || $t100 + 1 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255);
$t102 = $l0 + 4; $t103 = 6; if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255);
$t104 = $l0; $t105 = 4294967294; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
