<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7570 {
public static function f7570($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = C10404::f10404($l1, $l2, ord($__astroCompiler_M[$t0]));
return $t1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
