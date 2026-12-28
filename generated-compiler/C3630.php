<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3630 {
public static function f3630($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C3604::f3604($l0);
C3618::f3618($l0, 126);
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
return (int)(((ord($__astroCompiler_M[$t0])) === 99));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
