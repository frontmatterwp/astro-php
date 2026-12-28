<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6168 {
public static function f6168($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C6165::f6165(unpack('V', $__astroCompiler_M, $t0)[1]);
return $t1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
