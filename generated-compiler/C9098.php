<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9098 {
public static function f9098($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C7511::f7511(($l2 + 24) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 28; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 36; $t2 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l2 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 32; $t5 = $l4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 5; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l5 = ord($__astroCompiler_M[$t6]);
$t7 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l6 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l7 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l6 + 24; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l8 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l6 + 28; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l9 = unpack('V', $__astroCompiler_M, $t10)[1];
C7549::f7549(($l2 + 80) & 0xFFFFFFFF, $l1);
do {
$t11 = $l2 + 80; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t11)[1]) === 4294967295);
if ($t12) { break 1; }
$t13 = $l1 + 5; $t14 = $l5; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$t15 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l6 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l6 + 28; $t17 = $l9; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l6 + 24; $t19 = $l8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l6 + 20; $t21 = $l7; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
do {
do {
do {
do {
$t22 = $l2 + 80; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = ((unpack('V', $__astroCompiler_M, $t22)[1]) !== 4294967295);
if ($t23) { break 1; }
$t24 = $l2 + 88; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l1 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l2 + 44; $t26 = $l1; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l2 + 84; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l6 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l2 + 40; $t29 = $l6; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
do {
$t30 = ($l1 !== 4294967295);
if ($t30) { break 1; }
$t31 = $l6 + 8; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l1 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l6 + 4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l6 = unpack('V', $__astroCompiler_M, $t32)[1];
} while (false);
C7513::f7513(($l2 + 8) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF, 11, $l6, $l1);
do {
do {
$t33 = $l2 + 8; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l1 = unpack('V', $__astroCompiler_M, $t33)[1];
$l5 = ($l1) ? $l1 : 1198568;
$t34 = $l2 + 12; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l7 = ($l1) ? (unpack('V', $__astroCompiler_M, $t34)[1]) : 1;
$t35 = C716::f716($l5, $l7, 1205858, 6);
$t36 = ($t35 === 0);
if ($t36) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 1;
$t37 = C716::f716($l5, $l7, 1205864, 4);
$t38 = $t37;
if ($t38) { break 1; }
do {
$t39 = C716::f716($l5, $l7, 1205868, 7);
$t40 = ($t39 === 0);
if ($t40) { break 1; }
$l1 = 2;
break 2;
} while (false);
do {
$t41 = C716::f716($l5, $l7, 1205875, 8);
$t42 = ($t41 === 0);
if ($t42) { break 1; }
$l1 = 3;
break 2;
} while (false);
do {
$t43 = C716::f716($l5, $l7, 1205883, 11);
$t44 = ($t43 === 0);
if ($t44) { break 1; }
$l1 = 4;
break 2;
} while (false);
$l1 = 6;
do {
$t45 = C716::f716($l5, $l7, 1205969, 10);
$t46 = ($t45 === 0);
if ($t46) { break 1; }
$l6 = 0;
break 2;
} while (false);
$t47 = C716::f716($l5, $l7, 1205979, 8);
$t48 = ($t47 === 0);
if ($t48) { break 3; }
$l6 = 1;
} while (false);
$t49 = $l0 + 8; $t50 = 1; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l0 + 5; $t52 = $l6; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255);
$t53 = $l0 + 4; $t54 = $l1; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255);
$t55 = $l0; $t56 = 4294967294; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
break 3;
} while (false);
C7550::f7550(($l2 + 80) & 0xFFFFFFFF);
C7512::f7512(($l2 + 48) & 0xFFFFFFFF, $l1);
$t57 = $l2 + 52; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l6 = unpack('V', $__astroCompiler_M, $t57)[1];
do {
$t58 = $l2 + 48; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l5 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = ($l5 === 4294967295);
if ($t59) { break 1; }
$t60 = $l2 + 64; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l0 + 20; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l2 + 56; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l0 + 12; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l2 + 72; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l0 + 28; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l0 + 8; $t70 = $l6; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l0 + 4; $t72 = $l5; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l0; $t74 = 4294967295; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
break 4;
} while (false);
C7514::f7514(($l2 + 16) & 0xFFFFFFFF, $l6);
$t75 = $l2 + 16; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$t76 = $l2 + 40; $t77 = unpack('P', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
C9871::f9871($l0, $l1, ($l2 + 40) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
C305::f305(($l2 + 40) & 0xFFFFFFFF);
break 3;
} while (false);
C7514::f7514($l2, ($l2 + 40) & 0xFFFFFFFF);
$t78 = $l2; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
$l10 = unpack('P', $__astroCompiler_M, $t78)[1];
$t79 = $l0 + 32; $t80 = $l3; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l0 + 28; $t82 = $l4; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l0 + 8; $t84 = $l10; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = $l0; $t86 = 12884901887; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
} while (false);
C305::f305(($l2 + 40) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
