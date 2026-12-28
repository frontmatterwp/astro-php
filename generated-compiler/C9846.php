<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9846 {
public static function f9846($l0, $l1) {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l2 = ($__astroCompiler_G0 - 192) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 88; $t1 = 255; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$l3 = ($l2 + 56) & 0xFFFFFFFF;
$l4 = ($l2 + 120) & 0xFFFFFFFF;
$l5 = ((($l2 + 148) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l6 = ((($l2 + 100) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l13 = 0;
$l7 = 4294967294;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t2 = ($l7 !== 4294967294);
if ($t2) { break 1; }
$t3 = $l1 + 5; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l8 = ord($__astroCompiler_M[$t3]);
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l9 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l9 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l10 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l9 + 24; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l11 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l9 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l12 = unpack('V', $__astroCompiler_M, $t7)[1];
C9100::f9100(($l2 + 148) & 0xFFFFFFFF, $l1);
$t8 = $l2 + 152; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l14 = unpack('P', $__astroCompiler_M, $t8)[1];
do {
do {
do {
do {
$t9 = $l2 + 148; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l9 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l9 === 4294967294);
if ($t10) { break 1; }
$t11 = $l5 + 16; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l6 + 16; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l5 + 8; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l6 + 8; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l5; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l6; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l2 + 104; $t21 = $l14; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l2 + 100; $t23 = $l9; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
break 2;
} while (false);
$t24 = $l2 + 136; $t25 = $l14; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
C9100::f9100(($l2 + 148) & 0xFFFFFFFF, $l1);
$t26 = $l2 + 152; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$l15 = unpack('P', $__astroCompiler_M, $t26)[1];
$t27 = $l2 + 148; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l9 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = ($l9 === 4294967294);
if ($t28) { break 2; }
$t29 = $l5 + 16; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l6 + 16; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l5 + 8; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l6 + 8; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l5; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l6; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l2 + 104; $t39 = $l15; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l2 + 100; $t41 = $l9; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
C9478::f9478(($l2 + 136) & 0xFFFFFFFF);
} while (false);
$t42 = $l1 + 5; $t43 = $l8; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
$t44 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l9 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l9 + 28; $t46 = $l10; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l9 + 24; $t48 = $l11; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l9 + 20; $t50 = $l12; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
break 2;
} while (false);
C8420::f8420(($l2 + 148) & 0xFFFFFFFF, $l1);
$t51 = $l2 + 184; $t52 = 0; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
C9835::f9835($l4, ($l2 + 148) & 0xFFFFFFFF, ($l2 + 184) & 0xFFFFFFFF);
$t53 = $l2 + 112; $t54 = $l15; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l2 + 104; $t56 = $l14; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l2 + 100; $t58 = 4294967294; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 16) & 0xFFFFFFFF, ($l2 + 100) & 0xFFFFFFFF, 36);
do {
$t59 = $l2 + 16; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = ((unpack('V', $__astroCompiler_M, $t59)[1]) !== 4294967294);
if ($t60) { break 1; }
$t61 = $l2 + 20; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$l14 = unpack('P', $__astroCompiler_M, $t61)[1];
$l13 = $l14 & -4294967296;
$t62 = $l2 + 36; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$l16 = unpack('P', $__astroCompiler_M, $t62)[1];
$t63 = $l2 + 28; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$l17 = unpack('P', $__astroCompiler_M, $t63)[1];
$l7 = ($l14 & 0xFFFFFFFF);
continue 3;
} while (false);
C9489::f9489(($l2 + 16) & 0xFFFFFFFF);
} while (false);
$t64 = $l2 + 88; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$t65 = ((ord($__astroCompiler_M[$t64])) !== 255);
if ($t65) { break 2; }
C9090::f9090(($l2 + 52) & 0xFFFFFFFF, $l1);
do {
$t66 = $l2 + 52; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = ((unpack('V', $__astroCompiler_M, $t66)[1]) !== 4294967294);
if ($t67) { break 1; }
C8879::f8879(($l2 + 88) & 0xFFFFFFFF);
$t68 = $l3 + 8; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = $l2 + 96; $t70 = unpack('V', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l3; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l2 + 88; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
continue 2;
} while (false);
break;
}
C7439::f7439(($l2 + 52) & 0xFFFFFFFF);
} while (false);
C7511::f7511(($l2 + 8) & 0xFFFFFFFF, $l1);
$t74 = $l2 + 148; $t75 = 158913789951; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l2 + 8; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l2 + 176; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
do {
do {
$t79 = ($l7 !== 4294967294);
if ($t79) { break 1; }
$t80 = $l2 + 152; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$l14 = unpack('P', $__astroCompiler_M, $t80)[1];
$t81 = $l2 + 176; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
$t82 = $l0 + 32; $t83 = unpack('P', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
__st64($__astroCompiler_M, $t82, $t83);
$t84 = $l0 + 8; $t85 = $l14; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
$t86 = $l0 + 4; $t87 = 4294967295; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
C8879::f8879(($l2 + 88) & 0xFFFFFFFF);
$l1 = 1;
break 2;
} while (false);
C7408::f7408(($l2 + 148) & 0xFFFFFFFF);
$l1 = 0;
$t88 = $l2 + 148; $t89 = 0; if ($t88 < 0 || $t88 + 1 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255);
C10446::f10446(($l0 + 28) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF, ($l2 + 148) & 0xFFFFFFFF);
$t90 = $l0 + 20; $t91 = $l16; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
__st64($__astroCompiler_M, $t90, $t91);
$t92 = $l0 + 12; $t93 = $l17; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l0 + 4; $t95 = $l13 | $l7; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
} while (false);
$t96 = $l0; $t97 = $l1; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 192) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
