<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7864 {
public static function f7864($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0.0;
$l3 = 0.0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('g', $__astroCompiler_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = (unpack('V', $__astroCompiler_M, $t1)[1]) ? $l2 : (__f32($l2 * (1000.0)));
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('g', $__astroCompiler_M, $t2)[1];
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = (unpack('V', $__astroCompiler_M, $t3)[1]) ? $l3 : (__f32($l3 * (1000.0)));
$l1 = (int)(($l2 >= $l3));
return (($l2 <= $l3)) ? (($l1) ? 0 : 4294967295) : (($l1) ? 1 : 4294967294);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
