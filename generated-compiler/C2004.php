<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2004 {
public static function f2004($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C1905::f1905($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
C1890::f1890($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
C1904::f1904($l0, ($l1 + 20) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
