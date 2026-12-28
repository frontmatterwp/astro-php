<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10323 {
public static function f10323($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = C10257::f10257(unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
return $t2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
