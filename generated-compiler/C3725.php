<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3725 {
public static function f3725($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ($l1 <= (unpack('V', $__astroCompiler_M, $t0)[1]));
if ($t1) { break 1; }
C3723::f3723(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, 1);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
