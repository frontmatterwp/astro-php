<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11381 {
public static function f11381($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__astroCompiler_M, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
C11376::f11376($l0, $l2, $l1, 1, 1);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
