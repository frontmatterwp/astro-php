<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5857 {
public static function f5857($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = $l1 + 116; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3 & 255;
if ($t1) { break 1; }
$t2 = C7115::f7115($l3);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = $l2 + 44; $t5 = 4294967295; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C5931::f5931(($l2 + 32) & 0xFFFFFFFF, ($l0 + 68) & 0xFFFFFFFF);
$l4 = ($l1 + 120) & 0xFFFFFFFF;
$t6 = $l2 + 32; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 36; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = ($l3 + (((unpack('V', $__astroCompiler_M, $t7)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = 4294967295;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = ($l3 === $l5);
if ($t8) { break 2; }
$t9 = $l3; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l0 = ord($__astroCompiler_M[$t9]);
$l7 = ($l3 + 8) & 0xFFFFFFFF;
$l3 = $l7;
$t10 = ($l0 !== 67);
if ($t10) { continue 1; }
$t11 = (($l7 + 4294967292) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C5931::f5931(($l2 + 24) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t11)[1]) + 16) & 0xFFFFFFFF);
$t12 = $l2 + 24; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l3 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l2 + 28; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l0 = ($l3 + (__mul32((unpack('V', $__astroCompiler_M, $t13)[1]), 88))) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t14 = ($l3 !== $l0);
if ($t14) { break 1; }
$l3 = $l7;
continue 3;
} while (false);
do {
do {
$t15 = (($l3 + 8) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ((ord($__astroCompiler_M[$t15])) !== 1);
if ($t16) { break 1; }
$l8 = ($l3 + 12) & 0xFFFFFFFF;
$t17 = C5858::f5858($l8, $l4);
$t18 = $t17;
if ($t18) { break 2; }
} while (false);
$l3 = ($l3 + 88) & 0xFFFFFFFF;
continue 2;
} while (false);
do {
$t19 = ($l6 !== 4294967295);
if ($t19) { break 1; }
$t20 = C5776::f5776($l4, 4294967295);
$l9 = $t20;
$t21 = $l9; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l10 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l10; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$l17 = unpack('P', $__astroCompiler_M, $t22)[1];
$t23 = $l9 + 4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l6 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l9 + 12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l2 + 80; $t26 = unpack('V', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l2 + 72; $t28 = $l10; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 68; $t30 = ((($l10 + $l6) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 64; $t32 = ($l10 + 8) & 0xFFFFFFFF; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l2 + 56; $t34 = ($l17 ^ -1) & -9187201950435737472; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
C5859::f5859(($l2 + 44) & 0xFFFFFFFF, ($l2 + 56) & 0xFFFFFFFF);
$t35 = $l2 + 52; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l9 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l2 + 48; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l10 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l2 + 44; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l6 = unpack('V', $__astroCompiler_M, $t37)[1];
} while (false);
$l11 = ($l3 + 20) & 0xFFFFFFFF;
$t38 = $l11; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = (($l3 + 24) & 0xFFFFFFFF); if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
C5397::f5397(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t38)[1], unpack('V', $__astroCompiler_M, $t39)[1], $l10, ($l10 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 2);
$t40 = $l2 + 20; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l12 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l2 + 16; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l13 = unpack('V', $__astroCompiler_M, $t41)[1];
C5803::f5803(($l2 + 8) & 0xFFFFFFFF, $l1, 1153572);
$t42 = $l8; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l8 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = (($l3 + 16) & 0xFFFFFFFF); if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l14 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l2 + 12; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l15 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l2 + 8; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l16 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l11; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l2 + 88; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l2 + 108; $t50 = 10; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l2 + 104; $t52 = ($l2 + 88) & 0xFFFFFFFF; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
C5646::f5646(($l2 + 56) & 0xFFFFFFFF, 1075232, ($l2 + 104) & 0xFFFFFFFF);
$t53 = C6881::f6881(($l2 + 56) & 0xFFFFFFFF);
$t54 = C6877::f6877($t53, $l8, $l14);
$l8 = $t54;
do {
$t55 = ($l13 === 0);
if ($t55) { break 1; }
$t56 = $l2 + 96; $t57 = $l13; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l2 + 100; $t59 = $l12; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l2 + 108; $t61 = 10; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l2 + 104; $t63 = ($l2 + 96) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
C5646::f5646(($l2 + 56) & 0xFFFFFFFF, 1075718, ($l2 + 104) & 0xFFFFFFFF);
$t64 = C7058::f7058($l8, ($l2 + 56) & 0xFFFFFFFF);
$l8 = $t64;
} while (false);
$l3 = ($l3 + 88) & 0xFFFFFFFF;
C5735::f5735($l16, $l8);
$t65 = $l15; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l15; $t67 = ((unpack('V', $__astroCompiler_M, $t65)[1]) + 1) & 0xFFFFFFFF; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5385::f5385(($l2 + 44) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
