<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4762 {
public static function f4762($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 11; $t1 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$t2 = $l3 + 10; $t3 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
do {
$t4 = $l0 + 364; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l0 + 168; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ($l2 !== (unpack('V', $__astroCompiler_M, $t5)[1]));
if ($t6) { break 1; }
$t7 = $l0 + 396; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l1 = ord($__astroCompiler_M[$t7]);
$t8 = ($l1 === 255);
if ($t8) { break 1; }
$t9 = $l3 + 12; $t10 = $l1; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l0 + 397; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = $l3 + 13; $t13 = ord($__astroCompiler_M[$t11]); if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
$t14 = $l3 + 14; $t15 = 2048; if ($t14 < 0 || $t14 + 2 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255);
$t16 = $l3 + 16; $t17 = 2304; if ($t16 < 0 || $t16 + 2 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255);
$t18 = $l3 + 18; $t19 = 1; if ($t18 < 0 || $t18 + 2 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255);
$t20 = $l3 + 20; $t21 = 2; if ($t20 < 0 || $t20 + 2 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255);
$t22 = $l3 + 22; $t23 = 257; if ($t22 < 0 || $t22 + 2 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255);
$t24 = $l3 + 24; $t25 = 258; if ($t24 < 0 || $t24 + 2 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255);
$t26 = $l3 + 26; $t27 = 258; if ($t26 < 0 || $t26 + 2 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255);
$t28 = $l3 + 28; $t29 = 1536; if ($t28 < 0 || $t28 + 2 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255);
$t30 = $l3 + 30; $t31 = 513; if ($t30 < 0 || $t30 + 2 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255);
do {
do {
do {
$t32 = C4877::f4877(($l3 + 12) & 0xFFFFFFFF, ($l3 + 14) & 0xFFFFFFFF);
$t33 = $t32;
if ($t33) { break 1; }
$t34 = C4877::f4877(($l3 + 12) & 0xFFFFFFFF, ($l3 + 18) & 0xFFFFFFFF);
$t35 = ($t34 === 0);
if ($t35) { break 2; }
} while (false);
$t36 = C4877::f4877(($l3 + 10) & 0xFFFFFFFF, ($l3 + 14) & 0xFFFFFFFF);
$t37 = $t36;
if ($t37) { break 2; }
$t38 = C4877::f4877(($l3 + 10) & 0xFFFFFFFF, ($l3 + 18) & 0xFFFFFFFF);
$t39 = $t38;
if ($t39) { break 2; }
$t40 = C4877::f4877(($l3 + 10) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF);
$t41 = $t40;
if ($t41) { break 2; }
} while (false);
do {
do {
$t42 = C4877::f4877(($l3 + 12) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
$t43 = $t42;
if ($t43) { break 1; }
$t44 = C4877::f4877(($l3 + 12) & 0xFFFFFFFF, ($l3 + 22) & 0xFFFFFFFF);
$t45 = ($t44 === 0);
if ($t45) { break 2; }
} while (false);
$t46 = C4877::f4877(($l3 + 10) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
$t47 = $t46;
if ($t47) { break 2; }
$t48 = C4877::f4877(($l3 + 10) & 0xFFFFFFFF, ($l3 + 22) & 0xFFFFFFFF);
$t49 = $t48;
if ($t49) { break 2; }
$t50 = C4877::f4877(($l3 + 10) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t51 = $t50;
if ($t51) { break 2; }
} while (false);
do {
$t52 = C4877::f4877(($l3 + 12) & 0xFFFFFFFF, ($l3 + 26) & 0xFFFFFFFF);
$t53 = ($t52 === 0);
if ($t53) { break 1; }
$t54 = C4877::f4877(($l3 + 10) & 0xFFFFFFFF, ($l3 + 28) & 0xFFFFFFFF);
$t55 = $t54;
if ($t55) { break 2; }
} while (false);
$t56 = C4877::f4877(($l3 + 12) & 0xFFFFFFFF, ($l3 + 30) & 0xFFFFFFFF);
$t57 = ($t56 === 0);
if ($t57) { break 2; }
$t58 = C4877::f4877(($l3 + 10) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t59 = ($t58 === 0);
if ($t59) { break 2; }
$t60 = ($l2 < 2);
if ($t60) { break 2; }
$t61 = $l0 + 164; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = (((((unpack('V', $__astroCompiler_M, $t61)[1]) + $l2) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF); if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$t63 = ((ord($__astroCompiler_M[$t62])) !== 60);
if ($t63) { break 2; }
} while (false);
C4769::f4769($l0);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
