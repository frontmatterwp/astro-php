<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9631 {
public static function f9631($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = (($l1 > 50)) ? (($l1 + 4294967245) & 0xFFFFFFFF) : 2;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 1; } else { break 2; }
} while (false);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
} while (false);
C9022::f9022($l0);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
