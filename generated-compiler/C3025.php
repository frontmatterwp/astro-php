<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3025 {
public static function f3025($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C3026::f3026(unpack('V', $__astroCompiler_M, $t0)[1], $l1, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1], $l2, $l3);
return $t4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
