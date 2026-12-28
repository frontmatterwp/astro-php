<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3051 {
public static function f3051($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l4 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$l5 = ($l3 + 224) & 0xFFFFFFFF;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = ($l6 + (__mul32((unpack('V', $__astroCompiler_M, $t1)[1]), 36))) & 0xFFFFFFFF;
$l8 = ($l4 + 44) & 0xFFFFFFFF;
$l9 = ((($l4 + 32) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t2 = $l0 + 28; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l10 = ord($__astroCompiler_M[$t2]);
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l0 = $l6;
$t3 = ($l0 === $l7);
if ($t3) { break 2; }
$l6 = ($l0 + 36) & 0xFFFFFFFF;
$l11 = ($l0 + 8) & 0xFFFFFFFF;
$t4 = C3044::f3044($l11);
$t5 = ($t4 === 0);
if ($t5) { continue 1; }
$t6 = C3050::f3050($l1, $l2, $l3);
$l12 = $t6;
$t7 = $l1; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ord($__astroCompiler_M[$t7]);
if ($t8) { break 3; }
$t9 = $l4 + 12; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 4; $t12 = 17179869184; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l4 + 32; $t14 = ($l4 + 4) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
C2435::f2435($l11, ($l4 + 32) & 0xFFFFFFFF);
$t15 = $l0 + 32; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l0 = ord($__astroCompiler_M[$t15]);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l13 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = C6174::f6174($l10);
$l14 = $t17;
$t18 = $l3 + 312; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C3045::f3045($l0, $l11, ($l13 + 8) & 0xFFFFFFFF, ($l14) ? (unpack('V', $__astroCompiler_M, $t18)[1]) : $l2, $l3);
$t19 = $l4 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l11 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l4 + 8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l0 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l4 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l4 + 24; $t23 = unpack('V', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l4 + 20; $t25 = $l0; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 16; $t27 = $l0; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l11 = ($l0 + (__mul32($l11, 28))) & 0xFFFFFFFF;
$t28 = $l4 + 28; $t29 = $l11; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t30 = ($l0 === $l11);
if ($t30) { break 2; }
$t31 = $l4 + 20; $t32 = ($l0 + 28) & 0xFFFFFFFF; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 8; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l11 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = ($l11 === 0);
if ($t34) { break 2; }
$t35 = $l0; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$l15 = unpack('P', $__astroCompiler_M, $t35)[1];
$t36 = $l0 + 12; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l8; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = $l0 + 20; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l8 + 8; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
$t42 = $l4 + 40; $t43 = $l11; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l4 + 32; $t45 = $l15; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = C2561::f2561(($l4 + 32) & 0xFFFFFFFF);
C2889::f2889($l5, $t46, $l12);
$t47 = $l9 + 8; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l4 + 72; $t49 = unpack('V', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l9; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l4 + 64; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
C5777::f5777($l5, $l2, $l12, ($l4 + 64) & 0xFFFFFFFF);
$t53 = $l4 + 20; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l0 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l4 + 28; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l11 = unpack('V', $__astroCompiler_M, $t54)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3052::f3052(($l4 + 16) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l4 + 80) & 0xFFFFFFFF;
return;
} while (false);
C11753::f11753(1094512, 40, 1101596);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
