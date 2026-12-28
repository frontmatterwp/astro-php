<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4396 {
public static function f4396($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 72; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 64; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l3 + 56; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 48; $t7 = 4; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l1 + 544; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l3 + 76; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l3 + 60; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 288; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l6 = unpack('P', $__astroCompiler_M, $t13)[1];
do {
do {
do {
do {
$t14 = $l1 + 296; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = (((((unpack('P', $__astroCompiler_M, $t14)[1]) & 0xFFFFFFFF)) & 255) + 4294967134) & 0xFFFFFFFF;
if ($t15 === 0) { break 2; } elseif ($t15 === 1) { break 3; } else { break 1; }
} while (false);
C11769::f11769(1115272, 129, 1115648);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4099::f4099(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
C4039::f4039(($l3 + 48) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
C4099::f4099(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
C4039::f4039(($l3 + 48) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
C3590::f3590(($l3 + 8) & 0xFFFFFFFF, $l1);
$t16 = $l3 + 8; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = $l3 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C3555::f3555(($l3 + 64) & 0xFFFFFFFF, ord($__astroCompiler_M[$t16]), unpack('V', $__astroCompiler_M, $t17)[1]);
C4027::f4027($l1);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t18 = $l1 + 312; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = unpack('V', $__astroCompiler_M, $t18)[1];
if ($t19) { break 2; }
do {
do {
do {
$t20 = $l1 + 296; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$l4 = ord($__astroCompiler_M[$t20]);
$t21 = ($l4 + 4294967132) & 0xFFFFFFFF;
if ($t21 === 0) { break 2; } elseif ($t21 === 1) { break 3; } else { break 1; }
} while (false);
do {
$t22 = ($l4 === 0);
if ($t22) { break 1; }
C3590::f3590($l3, $l1);
$t23 = $l3; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = $l3 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C3555::f3555(($l3 + 64) & 0xFFFFFFFF, ord($__astroCompiler_M[$t23]), unpack('V', $__astroCompiler_M, $t24)[1]);
C4027::f4027($l1);
continue 4;
} while (false);
C3552::f3552($l1, 165);
break 4;
} while (false);
C4099::f4099(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
C4039::f4039(($l3 + 48) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
C4099::f4099(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
C4039::f4039(($l3 + 48) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
} while (false);
$t25 = $l1 + 548; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l2 = unpack('V', $__astroCompiler_M, $t25)[1];
do {
do {
do {
$t26 = $l1 + 544; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l5 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l5 + 8; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l4 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l4 + 16; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l1 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = ($l1 < 44);
if ($t29) { break 1; }
$l1 = (($l1 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t30 = $l4; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = ($l1 < (unpack('V', $__astroCompiler_M, $t30)[1]));
if ($t31) { break 1; }
$t32 = $l4 + 16; $t33 = $l1; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
break 2;
} while (false);
$t34 = C7214::f7214($l5, 4, 44);
$l1 = $t34;
$t35 = ($l1 === 0);
if ($t35) { break 2; }
} while (false);
$t36 = $l1 + 4; $t37 = $l2; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l1; $t39 = $l6; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l3 + 48; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l1 + 8; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l3 + 56; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l1 + 16; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l3 + 64; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l1 + 24; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l3 + 72; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l1 + 32; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l1 + 40; $t53 = 4294967295; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l0 + 4; $t55 = $l1; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l0; $t57 = 26; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
