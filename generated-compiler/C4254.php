<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4254 {
public static function f4254($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 2 > $__astroCompiler_N) __oob($t0);
$l0 = (ord($__astroCompiler_M[$t0]) | (ord($__astroCompiler_M[$t0 + 1]) << 8));
$t1 = (($l0 & 8) === 0);
if ($t1) { break 1; }
$s0 = 2;
return $s0;
} while (false);
do {
$t2 = (($l0 & 4) === 0);
if ($t2) { break 1; }
$s0 = 1;
return $s0;
} while (false);
return ((($l0 >> (1 & 31)) & 1) + 4294967295) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
