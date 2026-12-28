<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C42 {
public static function f42($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) === 1);
if ($t2) { break 1; }
$t3 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C11382::f11382(unpack('V', $__astroCompiler_M, $t3)[1], 1079013, 1);
} while (false);
$t4 = $l3 + 8; $t5 = 255; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
do {
$t6 = C8::f8(($l3 + 8) & 0xFFFFFFFF);
$l5 = $t6;
$t7 = $l5;
if ($t7) { break 1; }
$t8 = $l0 + 4; $t9 = 2; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = C39::f39($l4, unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t11)[1]);
$l5 = $t12;
$t13 = $l5;
if ($t13) { break 1; }
$t14 = $l3 + 8; $t15 = 255; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
$t16 = C8::f8(($l3 + 8) & 0xFFFFFFFF);
$l5 = $t16;
$t17 = $l5;
if ($t17) { break 1; }
$t18 = $l4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C11382::f11382(unpack('V', $__astroCompiler_M, $t18)[1], 1079014, 1);
$t19 = $l3 + 8; $t20 = 255; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = C8::f8(($l3 + 8) & 0xFFFFFFFF);
$l5 = $t21;
$t22 = $l5;
if ($t22) { break 1; }
$t23 = C37::f37($l2, $l4);
$l5 = $t23;
$t24 = $l5;
if ($t24) { break 1; }
$t25 = $l3 + 8; $t26 = 255; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
$t27 = C8::f8(($l3 + 8) & 0xFFFFFFFF);
$l5 = $t27;
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
