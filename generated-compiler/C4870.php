<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4870 {
public static function f4870($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 64);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4911::f4911(unpack('V', $__astroCompiler_M, $t2)[1], $l1, $l0);
return;
} while (false);
C4759::f4759($l0, $l1, 1, 0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
