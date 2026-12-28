<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3609 {
public static function f3609($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l5 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$l6 = 0;
$t0 = $l5 + 36; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 28; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l5 + 40; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l7 = 4;
$l8 = 1;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l9 = 255;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l10 = $l2 & 255;
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l11 = ((unpack('P', $__astroCompiler_M, $t7)[1]) & 0xFFFFFFFF);
$l12 = $l11 & 255;
$t8 = ($l10 === $l12);
if ($t8) { break 4; }
$t9 = ($l12 < 2);
if ($t9) { break 4; }
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = unpack('V', $__astroCompiler_M, $t10)[1];
if ($t11) { break 4; }
do {
do {
$t12 = $l8 & 1;
if ($t12) { break 1; }
$t13 = $l1 + 288; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l15 = unpack('P', $__astroCompiler_M, $t13)[1];
$t14 = ($l12 !== 100);
if ($t14) { break 2; }
C3604::f3604($l1);
$t15 = $l1 + 296; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l11 = ord($__astroCompiler_M[$t15]);
$t16 = ($l10 !== $l11);
if ($t16) { break 1; }
$l12 = 255;
$t17 = (($l9 & 255) === 255);
if ($t17) { break 7; }
$t18 = $l1 + 553; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = (ord($__astroCompiler_M[$t18])) & 64;
if ($t19) { break 6; }
$t20 = C3605::f3605(($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t20);
break 6;
} while (false);
do {
$t21 = (($l9 & 255) === 255);
if ($t21) { break 1; }
$t22 = C3606::f3606($l14, $l13);
C3536::f3536($l1, $t22);
break 6;
} while (false);
do {
$t23 = (($l11 & 255) === 102);
if ($t23) { break 1; }
C3610::f3610($l5, $l1);
$t24 = $l5 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l12 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l5; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l11 = ord($__astroCompiler_M[$t25]);
do {
$t26 = $l5 + 36; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = ($l6 !== (unpack('V', $__astroCompiler_M, $t26)[1]));
if ($t27) { break 1; }
$t28 = C2393::f2393(($l5 + 28) & 0xFFFFFFFF, $l6, 1);
$t29 = (($t28 & 255) !== 2);
if ($t29) { break 6; }
$t30 = $l5 + 28; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l7 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l5 + 32; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l6 = unpack('V', $__astroCompiler_M, $t31)[1];
} while (false);
$l9 = ($l7 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t32 = $l9 + 4; $t33 = $l12; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l9; $t35 = $l11; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t36 = $l5 + 32; $t37 = $l6; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$l8 = 0;
continue 4;
} while (false);
C3608::f3608(($l5 + 44) & 0xFFFFFFFF, $l1);
$l8 = 0;
$t38 = $l5 + 52; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$l9 = ord($__astroCompiler_M[$t38]);
$t39 = $l5 + 48; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l13 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l5 + 44; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l14 = unpack('V', $__astroCompiler_M, $t40)[1];
continue 2;
} while (false);
break;
}
break;
}
C3562::f3562(($l5 + 16) & 0xFFFFFFFF, $l2);
C3562::f3562(($l5 + 8) & 0xFFFFFFFF, $l11);
$t41 = $l5 + 16; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = $l5 + 20; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l5 + 8; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l5 + 12; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = C3563::f3563(unpack('V', $__astroCompiler_M, $t41)[1], unpack('V', $__astroCompiler_M, $t42)[1], 1116372, 1, unpack('V', $__astroCompiler_M, $t43)[1], unpack('V', $__astroCompiler_M, $t44)[1], ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF), $l3, $l4);
C3536::f3536($l1, $t45);
break 2;
} while (false);
C7226::f7226(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = $l9;
} while (false);
$t46 = $l5 + 36; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 8; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l5 + 28; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l0; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l5 + 53; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l0 + 25; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l5 + 60; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = $l0 + 32; $t57 = unpack('V', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l0 + 24; $t59 = $l12; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255);
$t60 = $l0 + 20; $t61 = $l13; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l0 + 16; $t63 = $l14; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
