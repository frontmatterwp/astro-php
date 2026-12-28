<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C977 {
public static function f977($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
C978::f978($l1, ($l0 + 4) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
