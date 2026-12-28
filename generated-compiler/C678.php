<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C678 {
public static function f678($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 0);
if ($t1) { break 1; }
C10169::f10169($l0, $l1, $l2);
return;
} while (false);
C7486::f7486($l0, $l2, 42);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
