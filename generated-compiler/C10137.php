<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10137 {
public static function f10137($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 4294967294);
if ($t1) { break 1; }
C10138::f10138($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
return;
} while (false);
C10139::f10139($l0, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
