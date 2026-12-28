<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11511 {
public static function f11511($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C11858::f11858(unpack('V', $__astroCompiler_M, $t0)[1], $l1);
return $t1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
