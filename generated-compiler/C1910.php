<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1910 {
public static function f1910($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = $l1 + 92; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C7115::f7115(unpack('V', $__astroCompiler_M, $t0)[1]);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = C6132::f6132($l1);
} while (false);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 52) & 0xFFFFFFFF);
C1819::f1819($l0, ($l1 + 68) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
