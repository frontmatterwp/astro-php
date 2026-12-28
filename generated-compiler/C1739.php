<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1739 {
public static function f1739($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 16);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C1673::f1673($l0, unpack('V', $__astroCompiler_M, $t2)[1], $l2);
return;
} while (false);
C1751::f1751($l0, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
