<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4665 {
public static function f4665($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l0 = ord($__astroCompiler_M[$t1]);
$t2 = C11800::f11800($l1, ($l0) ? 1136793 : 1136781, ($l0) ? 12 : 5);
return $t2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
