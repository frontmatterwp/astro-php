<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10771 {
public static function f10771($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l0 = ord($__astroCompiler_M[$t0]);
$t1 = ($l0 === 4);
if ($t1) { break 1; }
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = C11685::f11685(unpack('g', $__astroCompiler_M, $t2)[1], 360.0);
$t4 = C11685::f11685(__f32($t3 + (360.0)), 360.0);
$l3 = $t4;
$t5 = $l1; $t6 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
__stb($__astroCompiler_M, $t5, pack('g', $t6));
$t7 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C11685::f11685(unpack('g', $__astroCompiler_M, $t7)[1], 360.0);
$t9 = C11685::f11685(__f32($t8 + (360.0)), 360.0);
$l4 = $t9;
$t10 = $l2; $t11 = $l4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
__stb($__astroCompiler_M, $t10, pack('g', $t11));
do {
do {
do {
do {
do {
$t12 = $l0;
if ($t12 === 0) { break 4; } elseif ($t12 === 1) { break 1; } elseif ($t12 === 2) { break 2; } elseif ($t12 === 3) { break 3; } else { break 4; }
} while (false);
do {
$l5 = __f32($l4 - $l3);
$t13 = (((int)(($l5 > (0.0)))) === 0);
if ($t13) { break 1; }
$t14 = ($l5 < (180.0));
if ($t14) { break 5; }
} while (false);
$t15 = (((int)(($l5 > (-180.0)))) === 0);
if ($t15) { break 5; }
$l3 = $l4;
$l1 = $l2;
$t16 = ($l5 < (0.0));
if ($t16) { break 4; }
break 5;
} while (false);
$l0 = (int)(($l4 < $l3));
$l3 = $l4;
$l1 = $l2;
$t17 = $l0;
if ($t17) { break 3; }
break 4;
} while (false);
$t18 = (((int)(($l3 < $l4))) === 0);
if ($t18) { break 3; }
break 2;
} while (false);
$l5 = __f32($l4 - $l3);
$t19 = ($l5 > (180.0));
if ($t19) { break 1; }
$l3 = $l4;
$l1 = $l2;
$t20 = (((int)(($l5 < (-180.0)))) === 0);
if ($t20) { break 2; }
} while (false);
$t21 = $l1; $t22 = __f32($l3 + (360.0)); if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
__stb($__astroCompiler_M, $t21, pack('g', $t22));
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
