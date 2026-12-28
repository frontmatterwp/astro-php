<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7956 {
public static function f7956($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l3 = 1;
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('g', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('g', $__astroCompiler_M, $t1)[1];
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) !== 1);
if ($t4) { break 1; }
$l4 = ($l2) ? $l4 : (__f32($l4 * (1000.0)));
break 2;
} while (false);
$l3 = 0;
$t5 = ($l2 === 0);
if ($t5) { break 1; }
$l4 = __f32(__fdiv($l4, (1000.0)));
} while (false);
$t6 = $l0; $t7 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = C11685::f11685($l5, $l4);
$t9 = C11685::f11685(__f32($l4 + $t8), $l4);
$t10 = $l0 + 4; $t11 = $t9; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
__stb($__astroCompiler_M, $t10, pack('g', $t11));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
