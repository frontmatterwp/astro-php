<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6200 {
public static function f6200($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 52; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0;
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t2 = C6165::f6165($l0);
return $t2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
