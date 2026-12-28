<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1239 {
public static function f1239($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ($l1 <= (unpack('V', $__astroCompiler_M, $t0)[1]));
if ($t1) { break 1; }
C1226::f1226(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, 1);
} while (false);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
