<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4883 {
public static function f4883($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$t0 = $l0 + 1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) !== 1);
if ($t2) { break 1; }
$s0 = 395271 >> ((($l1 << (3 & 31)) & 0xFFFFFFFF) & 31);
return $s0;
} while (false);
$t3 = $l1 + 1142408; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
return ord($__astroCompiler_M[$t3]);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
