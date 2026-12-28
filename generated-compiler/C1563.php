<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1563 {
public static function f1563($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 476; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C3236::f3236(($l0 + 476) & 0xFFFFFFFF, $l1, $l2);
} while (false);
C3237::f3237(($l0 + 540) & 0xFFFFFFFF, $l1, $l0);
C3238::f3238($l0, $l1, $l2);
C3239::f3239(($l0 + 968) & 0xFFFFFFFF, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
