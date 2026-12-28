<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7487 {
public static function f7487($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('g', $__astroCompiler_M, $t0)[1]) == (0.0));
if ($t1) { break 1; }
C7488::f7488($l0, $l1, $l2);
return;
} while (false);
C7489::f7489($l0, 1198532, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
