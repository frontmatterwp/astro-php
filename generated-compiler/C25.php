<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C25 {
public static function f25($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C26::f26($l0, $l1, 1078997, 1);
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 255);
if ($t1) { break 1; }
C27::f27($l0, $l1, $l0, $l3, $l4);
$t2 = $l0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 255);
if ($t3) { break 1; }
C26::f26($l0, $l1, 1078997, 1);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
