<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5795 {
public static function f5795($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__astroCompiler_G0 - 256) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
$t0 = $l0 + 52; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 60; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + (((unpack('V', $__astroCompiler_M, $t1)[1]) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 0);
if ($t3) { break 1; }
$l3 = ($l2 + 4294967280) & 0xFFFFFFFF;
do {
$l4 = ($l0 + 120) & 0xFFFFFFFF;
$t4 = $l0 + 108; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C5776::f5776($l4, unpack('V', $__astroCompiler_M, $t4)[1]);
$t6 = $t5 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) === 0);
if ($t7) { break 1; }
C5737::f5737(($l1 + 8) & 0xFFFFFFFF, $l2);
$l5 = ($l1 + 76) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5796::f5796(($l1 + 64) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
do {
do {
$t8 = $l1 + 64; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) === 0);
if ($t9) { break 1; }
$t10 = $l1 + 72; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 120; $t12 = unpack('V', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 64; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l1 + 112; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
__copy($__astroCompiler_M, ($l1 + 128) & 0xFFFFFFFF, $l5, 36);
$t16 = $l0 + 108; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = C5776::f5776($l4, unpack('V', $__astroCompiler_M, $t16)[1]);
$t18 = C5262::f5262($t17, ($l1 + 112) & 0xFFFFFFFF);
$l2 = $t18;
$t19 = ($l2 === 0);
if ($t19) { break 2; }
$t20 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l2 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l1 + 240; $t22 = $l2; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = C5753::f5753($l4, $l2);
$t24 = $l1 + 204; $t25 = $t23; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 164; $t27 = $l4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 172; $t29 = ($l1 + 240) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 168; $t31 = ($l1 + 204) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
C5370::f5370(($l1 + 128) & 0xFFFFFFFF, ($l1 + 164) & 0xFFFFFFFF);
$t32 = $l1 + 132; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l1 + 160; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l2 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = (($l2 > 8)) ? (unpack('V', $__astroCompiler_M, $t32)[1]) : $l2;
if ($t34) { break 2; }
C5359::f5359(($l1 + 128) & 0xFFFFFFFF);
continue 3;
} while (false);
C5388::f5388(($l1 + 8) & 0xFFFFFFFF);
break 4;
} while (false);
do {
$t35 = C5256::f5256($l3, ($l1 + 112) & 0xFFFFFFFF);
$l2 = $t35;
$t36 = ($l2 === 0);
if ($t36) { break 1; }
__copy($__astroCompiler_M, ($l1 + 164) & 0xFFFFFFFF, ($l1 + 128) & 0xFFFFFFFF, 36);
C5679::f5679($l2, ($l1 + 164) & 0xFFFFFFFF);
continue 2;
} while (false);
__copy($__astroCompiler_M, ($l1 + 204) & 0xFFFFFFFF, ($l1 + 128) & 0xFFFFFFFF, 36);
$t37 = $l1 + 72; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l1 + 248; $t39 = unpack('V', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l1 + 64; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l1 + 240; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
C5749::f5749(($l1 + 164) & 0xFFFFFFFF, $l3, ($l1 + 240) & 0xFFFFFFFF, ($l1 + 204) & 0xFFFFFFFF);
C5384::f5384(($l1 + 164) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t43 = $l2 + 12; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = (($l2 + 4294967292) & 0xFFFFFFFF); if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = ((unpack('V', $__astroCompiler_M, $t43)[1]) <= (unpack('V', $__astroCompiler_M, $t44)[1]));
if ($t45) { break 1; }
C3381::f3381($l2, $l3, 4);
} while (false);
C5737::f5737(($l1 + 8) & 0xFFFFFFFF, $l2);
$l2 = ($l1 + 76) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5796::f5796(($l1 + 64) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t46 = $l1 + 64; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = ((unpack('V', $__astroCompiler_M, $t46)[1]) === 0);
if ($t47) { break 2; }
$t48 = $l1 + 72; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l1 + 248; $t50 = unpack('V', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l1 + 64; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l1 + 240; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
__copy($__astroCompiler_M, ($l1 + 204) & 0xFFFFFFFF, $l2, 36);
do {
$t54 = C5256::f5256($l3, ($l1 + 240) & 0xFFFFFFFF);
$l4 = $t54;
$t55 = ($l4 === 0);
if ($t55) { break 1; }
C5679::f5679($l4, ($l1 + 204) & 0xFFFFFFFF);
continue 2;
} while (false);
$t56 = $l1 + 72; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = $l1 + 136; $t58 = unpack('V', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l1 + 64; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l1 + 128; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
C5749::f5749(($l1 + 164) & 0xFFFFFFFF, $l3, ($l1 + 128) & 0xFFFFFFFF, $l2);
C5384::f5384(($l1 + 164) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5388::f5388(($l1 + 8) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l1 + 256) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
