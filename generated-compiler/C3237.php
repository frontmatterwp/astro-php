<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3237 {
public static function f3237($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C3212::f3212($l0, $l1, $l0);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
