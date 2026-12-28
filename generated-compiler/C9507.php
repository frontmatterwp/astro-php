<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9507 {
public static function f9507($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
C9591::f9591($l1, $l0);
do {
$t2 = ($l0 === 0);
if ($t2) { break 1; }
C157::f157($l1, 4, __mul32($l0, 20));
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
