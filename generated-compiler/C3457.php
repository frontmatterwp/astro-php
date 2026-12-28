<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3457 {
public static function f3457($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = C7071::f7071($l3, $l4);
$t3 = $t2;
if ($t3) { break 1; }
C3450::f3450(($l2 + 8) & 0xFFFFFFFF, $l4);
$l5 = 0;
$t4 = $l2 + 28; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l2 + 20; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l2 + 32; $t10 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 36; $t12 = ($l3 + $l4) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
do {
$t13 = C3458::f3458(($l2 + 32) & 0xFFFFFFFF);
$l3 = $t13;
$t14 = ($l3 === 4294967295);
if ($t14) { break 1; }
do {
do {
$t15 = ($l3 > 127);
if ($t15) { break 1; }
$l5 = 1;
$t16 = $l3 + 1173440; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = (ord($__astroCompiler_M[$t16])) & 1;
if ($t17) { break 2; }
break 3;
} while (false);
$l5 = 1;
$t18 = ((($l3 > 261631)) ? 1078976 : ((($l3 >> (9 & 31)) + 1183912) & 0xFFFFFFFF)); if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = (((((ord($__astroCompiler_M[$t18])) << (5 & 31)) & 0xFFFFFFFF) + (($l3 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1186560; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((((ord($__astroCompiler_M[$t19])) >> (($l3 & 7) & 31)) & 1) === 0);
if ($t20) { break 2; }
} while (false);
C3421::f3421(($l2 + 20) & 0xFFFFFFFF, $l3);
$l5 = 0;
} while (false);
$t21 = $l2 + 32; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l2 + 40; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = $l5;
$t24 = C3458::f3458(($l2 + 40) & 0xFFFFFFFF);
$l3 = $t24;
$t25 = ($l3 === 4294967295);
if ($t25) { break 2; }
do {
do {
$t26 = ($l3 > 127);
if ($t26) { break 1; }
$l5 = 1;
$t27 = $l3 + 1173440; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = (((ord($__astroCompiler_M[$t27])) & 2) === 0);
if ($t28) { continue 3; }
break 2;
} while (false);
$t29 = (($l3 & 2097150) === 8204);
if ($t29) { break 1; }
$l5 = 1;
$t30 = ((($l3 > 918015)) ? 1078976 : ((($l3 >> (9 & 31)) + 1184576) & 0xFFFFFFFF)); if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$t31 = (((((ord($__astroCompiler_M[$t30])) << (5 & 31)) & 0xFFFFFFFF) + (($l3 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1186560; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = ((((ord($__astroCompiler_M[$t31])) >> (($l3 & 7) & 31)) & 1) === 0);
if ($t32) { continue 2; }
} while (false);
C3421::f3421(($l2 + 20) & 0xFFFFFFFF, ($l4 & 1) ? ((((($l3 + 4294967199) & 0xFFFFFFFF) < 26)) ? ($l3 & 95) : $l3) : $l3);
$l5 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t33 = $l2 + 28; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = ((unpack('V', $__astroCompiler_M, $t33)[1]) === 0);
if ($t34) { break 1; }
$t35 = $l2 + 28; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 8; $t37 = unpack('V', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l2 + 20; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l0; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
break 2;
} while (false);
C3450::f3450($l2, 1);
$t41 = $l2; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l5 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l2 + 4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l3 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l0 + 8; $t44 = 1; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l0 + 4; $t46 = $l3; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0; $t48 = $l5; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l3; $t50 = 95; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255);
C20::f20(($l2 + 20) & 0xFFFFFFFF);
} while (false);
C20::f20($l1);
break 2;
} while (false);
$t51 = $l1 + 8; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = $l0 + 8; $t53 = unpack('V', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l0; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
