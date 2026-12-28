<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3440 {
public static function f3440($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 84; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C3441::f3441($l0, $l1, unpack('V', $__astroCompiler_M, $t0)[1], $l2);
return $t1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
