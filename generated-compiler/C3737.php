<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3737 {
public static function f3737($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 2 > $__astroCompiler_N) __oob($t0);
$t1 = (((($l2 ^ 4294967295) & ((ord($__astroCompiler_M[$t0]) | (ord($__astroCompiler_M[$t0 + 1]) << 8)))) & 61439) === 0);
if ($t1) { break 1; }
C3738::f3738($l0, $l1, $l2, 1);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
