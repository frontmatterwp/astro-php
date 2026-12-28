<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5880 {
public static function f5880($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0 + 40; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = C6173::f6173(ord($__astroCompiler_M[$t0]));
$l3 = $t1;
$t2 = $l1 + 240; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 244; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 116; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C6175::f6175(unpack('V', $__astroCompiler_M, $t4)[1]);
$l6 = $t5;
do {
$t6 = ($l4 !== 1);
if ($t6) { break 1; }
do {
$t7 = $l1 + 252; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 256; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C5740::f5740(unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1], $l5);
$t10 = $t9; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = C5657::f5657(($l1 + 204) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t10)[1]);
$l4 = $t11;
$t12 = $l4; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) !== 75);
if ($t13) { break 1; }
$l6 = 1;
$t14 = $l4 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = (unpack('V', $__astroCompiler_M, $t14)[1]) + 98; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ord($__astroCompiler_M[$t15]);
if ($t16) { break 2; }
} while (false);
$t17 = $l1 + 116; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = C6175::f6175(unpack('V', $__astroCompiler_M, $t17)[1]);
$l6 = $t18;
} while (false);
do {
$t19 = ($l3 === 0);
if ($t19) { break 1; }
do {
$t20 = $l0 + 41; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = C6174::f6174(ord($__astroCompiler_M[$t20]));
$t22 = ($t21 === 0);
if ($t22) { break 1; }
C6306::f6306(($l2 + 24) & 0xFFFFFFFF, ($l0 + 24) & 0xFFFFFFFF);
$t23 = $l2 + 28; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l4 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l2 + 24; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l5 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = C5396::f5396(1151185, 4, 1151189, 80);
$t26 = C6877::f6877($t25, $l5, $l4);
C5648::f5648($l1, $t26);
} while (false);
$t27 = $l0 + 24; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = ((ord($__astroCompiler_M[$t27])) !== 65);
if ($t28) { break 1; }
C6306::f6306(($l2 + 16) & 0xFFFFFFFF, ($l0 + 24) & 0xFFFFFFFF);
$t29 = $l2 + 16; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l2 + 20; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = C5825::f5825(unpack('V', $__astroCompiler_M, $t29)[1], unpack('V', $__astroCompiler_M, $t30)[1]);
C5648::f5648($l1, $t31);
} while (false);
$t32 = $l0 + 32; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = (unpack('V', $__astroCompiler_M, $t32)[1]) + 64; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$l7 = ord($__astroCompiler_M[$t33]);
do {
do {
$t34 = $l0 + 41; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = C6174::f6174(ord($__astroCompiler_M[$t34]));
$t36 = ($t35 === 0);
if ($t36) { break 1; }
$t37 = (($l7 & 255) !== 3);
if ($t37) { break 2; }
$t38 = $l0 + 32; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = (unpack('V', $__astroCompiler_M, $t38)[1]) + 44; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t39)[1]) + 8) & 0xFFFFFFFF);
$t40 = $l2 + 12; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l5 = __mul32((unpack('V', $__astroCompiler_M, $t40)[1]), 48);
$t41 = $l2 + 8; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l4 = unpack('V', $__astroCompiler_M, $t41)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t42 = ($l5 === 0);
if ($t42) { break 2; }
do {
do {
$t43 = (($l4 + 45) & 0xFFFFFFFF); if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$t44 = ((ord($__astroCompiler_M[$t43])) !== 255);
if ($t44) { break 1; }
$t45 = (($l4 + 46) & 0xFFFFFFFF); if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$t46 = ord($__astroCompiler_M[$t45]);
if ($t46) { break 1; }
$t47 = (($l4 + 47) & 0xFFFFFFFF); if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$t48 = ((ord($__astroCompiler_M[$t47])) === 0);
if ($t48) { break 2; }
} while (false);
$t49 = (($l4 + 4) & 0xFFFFFFFF); if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l8 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l4; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l9 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = C5396::f5396(1152411, 4, 1152415, 69);
$t52 = C6877::f6877($t51, $l9, $l8);
C5648::f5648($l1, $t52);
} while (false);
$l4 = ($l4 + 48) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967248) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t53 = $l0 + 41; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$t54 = (($l6 | ((int)(((ord($__astroCompiler_M[$t53])) < 2)))) | ((int)((($l7 & 255) !== 3)))) | $l3;
if ($t54) { break 1; }
C6306::f6306($l2, ($l0 + 24) & 0xFFFFFFFF);
$t55 = $l2; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = $l2 + 4; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = C5817::f5817(unpack('V', $__astroCompiler_M, $t55)[1], unpack('V', $__astroCompiler_M, $t56)[1]);
C5648::f5648($l1, $t57);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
