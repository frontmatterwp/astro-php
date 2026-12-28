<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7279 {
public static function f7279($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 4032) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
$l3 = ($l0 + 12) & 0xFFFFFFFF;
$t0 = C7284::f7284($l3);
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$t2 = $l2 + 20; $t3 = $l4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
do {
$t4 = $l4 + 8; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) !== 1);
if ($t5) { break 1; }
C7295::f7295($l3, $l4);
$t6 = $l0 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 28; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
$l4 = (((($l4 > 4)) ? (unpack('V', $__astroCompiler_M, $t6)[1]) : $l4) + 4294967295) & 0xFFFFFFFF;
$l5 = ((($l2 + 1992) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = (__s32($l4) < __s32(0));
if ($t8) { break 5; }
$t9 = C7296::f7296($l3, $l4, 1196284);
$t10 = $t9; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = C7297::f7297(((unpack('V', $__astroCompiler_M, $t10)[1]) + 8) & 0xFFFFFFFF);
$t12 = ($t11 < 26);
if ($t12) { break 3; }
$t13 = C7285::f7285($l3, $l4, 1196300);
$t14 = C7254::f7254($t13);
$t15 = C7298::f7298($t14);
$l0 = $t15;
C7286::f7286(($l2 + 3992) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t16 = $l2 + 4024; $t17 = $l1; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
C7299::f7299(($l2 + 3008) & 0xFFFFFFFF, $l0, ($l2 + 3992) & 0xFFFFFFFF);
__copy($__astroCompiler_M, $l5, ($l2 + 3008) & 0xFFFFFFFF, 984);
$t18 = $l2 + 1992; $t19 = 1; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
$t20 = C7255::f7255(($l2 + 1992) & 0xFFFFFFFF);
$l0 = $t20;
$t21 = C7285::f7285($l3, $l4, 1196316);
$l6 = $t21;
$t22 = $l6; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l1 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l6; $t24 = $l0; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = ($l4 + 8) & 0xFFFFFFFF;
C7300::f7300(($l2 + 8) & 0xFFFFFFFF, $l0);
do {
$t25 = $l2 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = ((unpack('V', $__astroCompiler_M, $t25)[1]) === 0);
if ($t26) { break 1; }
$t27 = $l2 + 1000; $t28 = 0; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
C7286::f7286(($l2 + 1992) & 0xFFFFFFFF, $l0);
$t29 = $l2 + 2024; $t30 = $l4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
C7287::f7287(($l2 + 24) & 0xFFFFFFFF, ($l2 + 1992) & 0xFFFFFFFF);
C7286::f7286(($l2 + 1992) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t31 = $l2 + 2024; $t32 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
C7287::f7287(($l2 + 24) & 0xFFFFFFFF, ($l2 + 1992) & 0xFFFFFFFF);
__copy($__astroCompiler_M, ((($l2 + 1992) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, 984);
$t33 = $l2 + 1992; $t34 = 1; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
$t35 = C7255::f7255(($l2 + 1992) & 0xFFFFFFFF);
C7295::f7295($l3, $t35);
break 5;
} while (false);
C7295::f7295($l3, $l1);
C7259::f7259(($l2 + 20) & 0xFFFFFFFF);
break 4;
} while (false);
$t36 = C7285::f7285($l3, $l4, 1196332);
$t37 = C7254::f7254($t36);
$t38 = C7298::f7298($t37);
$l4 = $t38;
C7286::f7286(($l2 + 1992) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t39 = $l2 + 2024; $t40 = $l1; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
C7287::f7287($l4, ($l2 + 1992) & 0xFFFFFFFF);
break 3;
} while (false);
C11809::f11809(1196268);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t41 = $l2 + 1984; $t42 = 0; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255);
C7286::f7286(($l2 + 1992) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t43 = $l2 + 2024; $t44 = $l1; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
C7287::f7287(($l2 + 1008) & 0xFFFFFFFF, ($l2 + 1992) & 0xFFFFFFFF);
__copy($__astroCompiler_M, ((($l2 + 1992) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, ($l2 + 1008) & 0xFFFFFFFF, 984);
$t45 = $l2 + 1992; $t46 = 1; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255);
$t47 = C7255::f7255(($l2 + 1992) & 0xFFFFFFFF);
C7301::f7301($l3, 0, $t47);
} while (false);
$__astroCompiler_G0 = ($l2 + 4032) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
