<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10679 {
public static function f10679($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 80; $t1 = 255; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$t2 = $l2; $t3 = 4294967295; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l3 = ($l2 + 48) & 0xFFFFFFFF;
$l4 = 0;
$l5 = 4294967295;
$l6 = 255;
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = $l4 & 1;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t4 = $l8;
if ($t4) { break 1; }
$t5 = $l1 + 5; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l9 = ord($__astroCompiler_M[$t5]);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l10 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l10 + 28; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l11 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l10 + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l12 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l10 + 20; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l10 = unpack('V', $__astroCompiler_M, $t9)[1];
C10676::f10676(($l2 + 92) & 0xFFFFFFFF, $l1);
do {
$t10 = $l2 + 92; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = ((unpack('V', $__astroCompiler_M, $t10)[1]) === 4294967294);
if ($t11) { break 1; }
$t12 = $l1 + 5; $t13 = $l9; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
$t14 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l9 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l9 + 28; $t16 = $l11; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l9 + 24; $t18 = $l12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l9 + 20; $t20 = $l10; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 92) & 0xFFFFFFFF, 36);
$t21 = $l2 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) === 4294967294);
if ($t22) { break 4; }
C7435::f7435(($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t23 = ($l5 !== 4294967295);
if ($t23) { break 1; }
$t24 = $l1 + 5; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l9 = ord($__astroCompiler_M[$t24]);
$t25 = $l1; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l10 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l10 + 28; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l11 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l10 + 24; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l12 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l10 + 20; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l10 = unpack('V', $__astroCompiler_M, $t28)[1];
C10678::f10678(($l2 + 92) & 0xFFFFFFFF, $l1);
do {
$t29 = $l2 + 92; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = ((unpack('V', $__astroCompiler_M, $t29)[1]) === 4294967294);
if ($t30) { break 1; }
$t31 = $l1 + 5; $t32 = $l9; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
$t33 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l9 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l9 + 28; $t35 = $l11; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l9 + 24; $t37 = $l12; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l9 + 20; $t39 = $l10; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 92) & 0xFFFFFFFF, 36);
do {
$t40 = $l2 + 8; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = ((unpack('V', $__astroCompiler_M, $t40)[1]) !== 4294967294);
if ($t41) { break 1; }
$t42 = $l2 + 12; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$l14 = unpack('P', $__astroCompiler_M, $t42)[1];
C9295::f9295($l2);
$t43 = $l2; $t44 = $l14; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$l5 = ($l14 & 0xFFFFFFFF);
continue 3;
} while (false);
C9407::f9407(($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t45 = (($l6 & 255) !== 255);
if ($t45) { break 1; }
$t46 = $l1 + 5; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$l9 = ord($__astroCompiler_M[$t46]);
$t47 = $l1; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l10 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l10 + 28; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l11 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l10 + 24; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l12 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l10 + 20; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l10 = unpack('V', $__astroCompiler_M, $t50)[1];
C10677::f10677(($l2 + 92) & 0xFFFFFFFF, $l1);
do {
$t51 = $l2 + 92; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = ((unpack('V', $__astroCompiler_M, $t51)[1]) === 4294967294);
if ($t52) { break 1; }
$t53 = $l1 + 5; $t54 = $l9; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255);
$t55 = $l1; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l9 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l9 + 28; $t57 = $l11; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l9 + 24; $t59 = $l12; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l9 + 20; $t61 = $l10; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 92) & 0xFFFFFFFF, 36);
$t62 = $l2 + 8; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = ((unpack('V', $__astroCompiler_M, $t62)[1]) === 4294967294);
if ($t63) { break 5; }
C7435::f7435(($l2 + 8) & 0xFFFFFFFF);
} while (false);
$t64 = $l2 + 80; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$t65 = ((ord($__astroCompiler_M[$t64])) !== 255);
if ($t65) { break 2; }
C9090::f9090(($l2 + 44) & 0xFFFFFFFF, $l1);
do {
$t66 = $l2 + 44; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = ((unpack('V', $__astroCompiler_M, $t66)[1]) !== 4294967294);
if ($t67) { break 1; }
C8879::f8879(($l2 + 80) & 0xFFFFFFFF);
$t68 = $l3 + 8; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = $l2 + 88; $t70 = unpack('V', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l3; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l2 + 80; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
continue 2;
} while (false);
break;
}
C7439::f7439(($l2 + 44) & 0xFFFFFFFF);
} while (false);
$t74 = $l2; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$l14 = unpack('P', $__astroCompiler_M, $t74)[1];
$t75 = $l2 + 92; $t76 = 0; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255);
C10446::f10446(($l0 + 12) & 0xFFFFFFFF, ($l2 + 80) & 0xFFFFFFFF, ($l2 + 92) & 0xFFFFFFFF);
$t77 = $l0 + 25; $t78 = ($l7 & 1) ? $l13 : 0; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255);
$t79 = $l0 + 24; $t80 = ((($l6 & 255) === 255)) ? 0 : $l6; if ($t79 < 0 || $t79 + 1 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255);
$t81 = $l0 + 4; $t82 = (((($l14 & 0xFFFFFFFF)) === 4294967295)) ? 51 : $l14; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = $l0; $t84 = 4294967294; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 128) & 0xFFFFFFFF;
return;
} while (false);
$t85 = $l2 + 12; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$l13 = ord($__astroCompiler_M[$t85]);
C7435::f7435(($l2 + 8) & 0xFFFFFFFF);
$l4 = 1;
$l7 = 1;
continue 2;
} while (false);
$t86 = $l2 + 12; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$l6 = ord($__astroCompiler_M[$t86]);
C7435::f7435(($l2 + 8) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
