<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10592 {
public static function f10592($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 176) & 0xFFFFFFFF;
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
C9176::f9176(($l2 + 112) & 0xFFFFFFFF, $l1, 1203084, 4);
do {
$t5 = $l2 + 112; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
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
$t16 = $l2 + 112; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l4 = unpack('V', $__astroCompiler_M, $t16)[1];
C7422::f7422(($l2 + 112) & 0xFFFFFFFF);
C7433::f7433(($l2 + 44) & 0xFFFFFFFF, $l1);
do {
do {
$t17 = $l2 + 44; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l3 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = ($l3 === 4294967294);
if ($t18) { break 1; }
$t19 = $l2 + 72; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$l8 = unpack('P', $__astroCompiler_M, $t19)[1];
$t20 = $l2 + 32; $t21 = $l8; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l2 + 64; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$l9 = unpack('P', $__astroCompiler_M, $t22)[1];
$t23 = $l2 + 24; $t24 = $l9; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l2 + 56; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$l10 = unpack('P', $__astroCompiler_M, $t25)[1];
$t26 = $l2 + 16; $t27 = $l10; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l2 + 48; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$l11 = unpack('P', $__astroCompiler_M, $t28)[1];
$t29 = $l2 + 8; $t30 = $l11; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l0 + 32; $t32 = $l8; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$t33 = $l0 + 24; $t34 = $l9; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l0 + 16; $t36 = $l10; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l0 + 8; $t38 = $l11; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = $l0 + 4; $t40 = $l3; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0; $t42 = 1; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
break 2;
} while (false);
$t43 = $l2 + 48; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l2 + 80; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l2 + 56; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l2 + 88; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l2 + 64; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l2 + 96; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l2 + 72; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l2 + 104; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
do {
do {
$t55 = ($l4 !== 4294967295);
if ($t55) { break 1; }
$l1 = 1;
break 2;
} while (false);
$t56 = $l1 + 5; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$l3 = ord($__astroCompiler_M[$t56]);
$t57 = $l1; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l4 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l4 + 28; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l5 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l4 + 24; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l6 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = $l4 + 20; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l4 = unpack('V', $__astroCompiler_M, $t60)[1];
C9176::f9176(($l2 + 144) & 0xFFFFFFFF, $l1, 1203084, 4);
do {
$t61 = $l2 + 144; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = ((unpack('V', $__astroCompiler_M, $t61)[1]) === 4294967295);
if ($t62) { break 1; }
$t63 = $l1 + 5; $t64 = $l3; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255);
$t65 = $l1; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l1 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = $l1 + 28; $t67 = $l5; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l1 + 24; $t69 = $l6; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l1 + 20; $t71 = $l4; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
} while (false);
$t72 = $l2 + 144; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l1 = (int)(((unpack('V', $__astroCompiler_M, $t72)[1]) === 4294967295));
C7422::f7422(($l2 + 144) & 0xFFFFFFFF);
} while (false);
$t73 = $l2 + 104; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l0 + 28; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l2 + 96; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l0 + 20; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l2 + 88; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l0 + 12; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
$t82 = $l2 + 80; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
$t83 = $l0 + 4; $t84 = unpack('P', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = $l0 + 36; $t86 = $l1; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255);
$t87 = $l0; $t88 = 0; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 176) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
