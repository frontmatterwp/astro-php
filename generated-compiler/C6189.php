<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6189 {
public static function f6189($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l1 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = (((((ord($__astroCompiler_M[$t0])) + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t1) { break 1; }
$t2 = C6188::f6188($l0);
$l1 = $t2;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
