<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4355 {
public static function f4355($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = C4315::f4315($l1, $l2, $l3, 3);
$l3 = $t0;
do {
$t1 = (($l4 & 255) === 0);
if ($t1) { break 1; }
do {
do {
$t2 = $l3 + 66; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 0);
if ($t3) { break 1; }
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l3 + 44; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (unpack('V', $__astroCompiler_M, $t5)[1]) + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = C4605::f4605(unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t6)[1]);
$l4 = $t7;
break 2;
} while (false);
$t8 = $l3 + 65; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) === 0);
if ($t9) { break 2; }
$t10 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l3 + 44; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = (unpack('V', $__astroCompiler_M, $t11)[1]) + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = C4606::f4606(unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t12)[1]);
$l4 = $t13;
} while (false);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $l4);
} while (false);
$t14 = $l0 + 4; $t15 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = 33; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
