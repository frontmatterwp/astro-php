<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2735 {
public static function f2735($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ($l2 <= (((unpack('V', $__astroCompiler_M, $t0)[1]) - $l1) & 0xFFFFFFFF));
if ($t1) { break 1; }
C2396::f2396($l0, $l1, $l2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
