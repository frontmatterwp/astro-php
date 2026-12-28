<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4334 {
public static function f4334($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l8 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l8;
C3552::f3552($l1, 134);
$l9 = 255;
do {
$t0 = (($l5 & 255) !== 64);
if ($t0) { break 1; }
C5931::f5931(($l8 + 24) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF);
$t1 = $l8 + 28; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l10 = __mul32((unpack('V', $__astroCompiler_M, $t1)[1]), 36);
$t2 = $l8 + 24; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l11 = unpack('V', $__astroCompiler_M, $t2)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = ($l10 === 0);
if ($t3) { break 2; }
C4179::f4179($l1, $l11);
$l10 = ($l10 + 4294967260) & 0xFFFFFFFF;
$l11 = ($l11 + 36) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = 0;
$l13 = 0;
do {
$t4 = $l1 + 296; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = (((((ord($__astroCompiler_M[$t4])) + 123) & 0xFFFFFFFF) & 255) < 2);
if ($t5) { break 1; }
$t6 = $l1 + 553; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l10 = ord($__astroCompiler_M[$t6]);
$t7 = $l1 + 553; $t8 = $l10 | 1; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
C4047::f4047(($l8 + 16) & 0xFFFFFFFF, $l1);
$t9 = $l8 + 20; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l13 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l8 + 16; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l9 = ord($__astroCompiler_M[$t10]);
$t11 = $l1 + 553; $t12 = $l10; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
} while (false);
C3552::f3552($l1, 134);
$l14 = 255;
do {
$t13 = $l1 + 296; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) === 133);
if ($t14) { break 1; }
$t15 = $l1 + 553; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l10 = ord($__astroCompiler_M[$t15]);
$t16 = $l1 + 553; $t17 = $l10 | 1; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255);
C4047::f4047(($l8 + 8) & 0xFFFFFFFF, $l1);
$t18 = $l8 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l12 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l8 + 8; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l14 = ord($__astroCompiler_M[$t19]);
$t20 = $l1 + 553; $t21 = $l10; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
} while (false);
C3553::f3553($l1, 133, $l3, $l4);
do {
$t22 = ($l7 === 0);
if ($t22) { break 1; }
$t23 = $l1 + 548; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = C4335::f4335($l2, unpack('V', $__astroCompiler_M, $t23)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t24);
} while (false);
C3554::f3554($l8, $l1, 6);
$t25 = $l1 + 548; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l7 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l8 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l4 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l8; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$l3 = ord($__astroCompiler_M[$t27]);
do {
do {
do {
$t28 = $l1 + 544; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l1 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l1 + 8; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l11 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l11 + 16; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l10 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l10 < 48);
if ($t31) { break 1; }
$l10 = (($l10 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t32 = $l11; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = ($l10 < (unpack('V', $__astroCompiler_M, $t32)[1]));
if ($t33) { break 1; }
$t34 = $l11 + 16; $t35 = $l10; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
break 2;
} while (false);
$t36 = C7214::f7214($l1, 4, 48);
$l10 = $t36;
$t37 = ($l10 === 0);
if ($t37) { break 2; }
} while (false);
$t38 = $l10 + 40; $t39 = 4294967295; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l10 + 32; $t41 = $l3; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255);
$t42 = $l10 + 28; $t43 = $l12; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l10 + 24; $t45 = $l14; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255);
$t46 = $l10 + 20; $t47 = $l13; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l10 + 16; $t49 = $l9; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255);
$t50 = $l10 + 12; $t51 = $l6; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l10 + 8; $t53 = $l5; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
$t54 = $l10 + 4; $t55 = $l7; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l10; $t57 = $l2; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l10 + 36; $t59 = $l4; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l0 + 4; $t61 = $l10; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l0; $t63 = 9; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255);
$__astroCompiler_G0 = ($l8 + 32) & 0xFFFFFFFF;
return;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
