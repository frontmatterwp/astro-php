<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11496 {
public static function f11496($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C11636::f11636(unpack('V', $__astroCompiler_M, $t0)[1], $l1);
return $t1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
