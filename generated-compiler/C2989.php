<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2989 {
public static function f2989($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l4 + 352; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = C1150::f1150(unpack('V', $__astroCompiler_M, $t0)[1], (int)(((unpack('V', $__astroCompiler_M, $t1)[1]) === 0)), $l0, $l1, $l2, $l3);
return $t2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
