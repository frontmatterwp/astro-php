<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5086 {
public static function f5086($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$l1 = (($l4 > $l1)) ? $l4 : $l1;
$t1 = $l1;
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('P', $__astroCompiler_M, $t2)[1];
$t3 = 0 + 1142488; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l0; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('P', $__astroCompiler_M, $t6)[1];
$t7 = 0 + 1142496; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l3 + 40; $t11 = $l6; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l3 + 32; $t13 = $l5; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
C5087::f5087(($l3 + 32) & 0xFFFFFFFF, $l3, 12, 8);
break 2;
} while (false);
C5088::f5088(($l3 + 8) & 0xFFFFFFFF, $l1);
$t14 = $l3 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ((unpack('V', $__astroCompiler_M, $t14)[1]) !== 1);
if ($t15) { break 1; }
$t16 = $l3 + 12; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ((unpack('V', $__astroCompiler_M, $t16)[1]) >= (((unpack('V', $__astroCompiler_M, $t17)[1]) + 1) & 0xFFFFFFFF));
if ($t18) { break 1; }
do {
$t19 = $l4;
if ($t19) { break 1; }
C5079::f5079(($l3 + 16) & 0xFFFFFFFF, ($l0 + 16) & 0xFFFFFFFF, $l1, 1);
$t20 = $l0; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$l5 = unpack('P', $__astroCompiler_M, $t20)[1];
$t21 = $l3 + 16; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l0; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l0 + 8; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$l6 = unpack('P', $__astroCompiler_M, $t24)[1];
$t25 = $l3 + 24; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l0 + 8; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l3 + 40; $t29 = $l6; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l3 + 32; $t31 = $l5; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
C5087::f5087(($l3 + 32) & 0xFFFFFFFF, $l3, 12, 8);
break 2;
} while (false);
C5084::f5084($l3, $l0, $l1, $l2, 1);
} while (false);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
