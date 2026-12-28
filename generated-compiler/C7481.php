<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7481 {
public static function f7481($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l3; $t3 = ((unpack('V', $__astroCompiler_M, $t1)[1]) + $l2) & 0xFFFFFFFF; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l3; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ord($__astroCompiler_M[$t5]);
if ($t6) { break 1; }
$t7 = $l0 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C9688::f9688($l1, $l2, unpack('V', $__astroCompiler_M, $t7)[1]);
$s0 = $t8;
return $s0;
} while (false);
$t9 = $l3; $t10 = 0; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l0 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = C9695::f9695($l1, $l2, unpack('V', $__astroCompiler_M, $t11)[1]);
return $t12;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
