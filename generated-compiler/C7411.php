<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7411 {
public static function f7411($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) > 48);
if ($t1) { break 1; }
C7412::f7412($l0, $l1, $l2);
return;
} while (false);
C7413::f7413($l0, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
