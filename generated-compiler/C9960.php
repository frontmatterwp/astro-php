<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9960 {
public static function f9960($l0, $l1) {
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
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l2 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ($l2 + 65) & 0xFFFFFFFF;
$l4 = 4294967295;
$l5 = 255;
$l6 = 2;
$l7 = 2;
$l8 = 2;
$l9 = 2;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t0 = ($l7 !== 2);
if ($t0) { break 1; }
C7889::f7889(($l2 + 60) & 0xFFFFFFFF, $l1);
do {
$t1 = $l2 + 60; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) !== 4294967294);
if ($t2) { break 1; }
$t3 = $l2 + 68; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l13 = unpack('g', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 64; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
C7435::f7435(($l2 + 60) & 0xFFFFFFFF);
$l9 = $l7;
continue 3;
} while (false);
C7435::f7435(($l2 + 60) & 0xFFFFFFFF);
} while (false);
do {
$t5 = (($l5 & 255) !== 255);
if ($t5) { break 1; }
C9097::f9097(($l2 + 60) & 0xFFFFFFFF, $l1);
do {
$t6 = $l2 + 60; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) !== 4294967294);
if ($t7) { break 1; }
$t8 = $l3; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l2; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l3 + 8; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l2 + 8; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l3 + 15; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l2 + 15; $t16 = unpack('V', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 64; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l5 = ord($__astroCompiler_M[$t17]);
C7435::f7435(($l2 + 60) & 0xFFFFFFFF);
continue 3;
} while (false);
C7435::f7435(($l2 + 60) & 0xFFFFFFFF);
} while (false);
do {
$t18 = ($l6 !== 2);
if ($t18) { break 1; }
C7889::f7889(($l2 + 60) & 0xFFFFFFFF, $l1);
do {
$t19 = $l2 + 60; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = ((unpack('V', $__astroCompiler_M, $t19)[1]) !== 4294967294);
if ($t20) { break 1; }
$t21 = $l2 + 68; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l14 = unpack('g', $__astroCompiler_M, $t21)[1];
$t22 = $l2 + 64; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l6 = unpack('V', $__astroCompiler_M, $t22)[1];
C7435::f7435(($l2 + 60) & 0xFFFFFFFF);
$l8 = $l6;
continue 3;
} while (false);
C7435::f7435(($l2 + 60) & 0xFFFFFFFF);
} while (false);
do {
$t23 = ($l4 !== 4294967295);
if ($t23) { break 1; }
$t24 = $l1 + 5; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l10 = ord($__astroCompiler_M[$t24]);
$t25 = $l1; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l4 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l4 + 28; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l11 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l4 + 24; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l12 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l4 + 20; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l4 = unpack('V', $__astroCompiler_M, $t28)[1];
C9943::f9943(($l2 + 60) & 0xFFFFFFFF, $l1);
do {
$t29 = $l2 + 60; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = ((unpack('V', $__astroCompiler_M, $t29)[1]) === 4294967294);
if ($t30) { break 1; }
$t31 = $l1 + 5; $t32 = $l10; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
$t33 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l10 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l10 + 28; $t35 = $l11; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l10 + 24; $t37 = $l12; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l10 + 20; $t39 = $l4; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 24) & 0xFFFFFFFF, ($l2 + 60) & 0xFFFFFFFF, 36);
do {
$t40 = $l2 + 24; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = ((unpack('V', $__astroCompiler_M, $t40)[1]) === 4294967294);
if ($t41) { break 1; }
C9374::f9374(($l2 + 24) & 0xFFFFFFFF);
$l4 = 351;
break 4;
} while (false);
$t42 = $l2 + 32; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$l15 = unpack('P', $__astroCompiler_M, $t42)[1];
$t43 = $l2 + 28; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l4 = unpack('V', $__astroCompiler_M, $t43)[1];
continue 2;
} while (false);
break;
}
$t44 = $l2 + 60; $t45 = 351; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
C9375::f9375(($l2 + 60) & 0xFFFFFFFF);
} while (false);
$t46 = $l2; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l2 + 25; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l2 + 8; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l2 + 33; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l2 + 15; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l2 + 40; $t54 = unpack('V', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l2 + 24; $t56 = $l5; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255);
$t57 = $l2 + 60; $t58 = 1; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255);
$l1 = ((($l5 & 255) === 255)) ? (($l2 + 60) & 0xFFFFFFFF) : (($l2 + 24) & 0xFFFFFFFF);
$t59 = $l1; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l0 + 28; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l1 + 8; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l0 + 36; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l1 + 16; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 44; $t67 = unpack('V', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0 + 20; $t69 = $l15; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l0 + 16; $t71 = $l4; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$l1 = (int)(($l8 === 2));
$t72 = $l0 + 12; $t73 = ($l1) ? (0.0) : $l14; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
__stb($__astroCompiler_M, $t72, pack('g', $t73));
$t74 = $l0 + 8; $t75 = ($l1) ? 0 : $l8; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$l1 = (int)(($l9 === 2));
$t76 = $l0 + 4; $t77 = ($l1) ? (0.0) : $l13; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
__stb($__astroCompiler_M, $t76, pack('g', $t77));
$t78 = $l0; $t79 = ($l1) ? 0 : $l9; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
