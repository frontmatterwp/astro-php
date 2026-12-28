<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3603 {
public static function f3603($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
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
C3607::f3607(($l5 + 64) & 0xFFFFFFFF, $l1);
do {
$t24 = $l5 + 36; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = ($l6 !== (unpack('V', $__astroCompiler_M, $t24)[1]));
if ($t25) { break 1; }
$t26 = C2395::f2395(($l5 + 28) & 0xFFFFFFFF, $l6, 1);
$t27 = (($t26 & 255) !== 2);
if ($t27) { break 6; }
$t28 = $l5 + 28; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l7 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l5 + 32; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l6 = unpack('V', $__astroCompiler_M, $t29)[1];
} while (false);
$l12 = ($l7 + (($l6 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t30 = $l5 + 88; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l12 + 24; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$t33 = $l5 + 80; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l12 + 16; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
$t36 = $l5 + 72; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l12 + 8; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = $l5 + 64; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l12; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t42 = $l5 + 32; $t43 = $l6; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$l8 = 0;
continue 4;
} while (false);
C3608::f3608(($l5 + 44) & 0xFFFFFFFF, $l1);
$l8 = 0;
$t44 = $l5 + 52; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$l9 = ord($__astroCompiler_M[$t44]);
$t45 = $l5 + 48; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l13 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l5 + 44; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l14 = unpack('V', $__astroCompiler_M, $t46)[1];
continue 2;
} while (false);
break;
}
break;
}
C3562::f3562(($l5 + 16) & 0xFFFFFFFF, $l2);
C3562::f3562(($l5 + 8) & 0xFFFFFFFF, $l11);
$t47 = $l5 + 16; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l5 + 20; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l5 + 8; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = $l5 + 12; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = C3563::f3563(unpack('V', $__astroCompiler_M, $t47)[1], unpack('V', $__astroCompiler_M, $t48)[1], 1116372, 1, unpack('V', $__astroCompiler_M, $t49)[1], unpack('V', $__astroCompiler_M, $t50)[1], ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF), $l3, $l4);
C3536::f3536($l1, $t51);
break 2;
} while (false);
C7226::f7226(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = $l9;
} while (false);
$t52 = $l5 + 36; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l0 + 8; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l5 + 28; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$t56 = $l0; $t57 = unpack('P', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$t58 = $l5 + 53; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
$t59 = $l0 + 25; $t60 = unpack('P', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
$t61 = $l5 + 60; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = $l0 + 32; $t63 = unpack('V', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l0 + 24; $t65 = $l12; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255);
$t66 = $l0 + 20; $t67 = $l13; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0 + 16; $t69 = $l14; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
