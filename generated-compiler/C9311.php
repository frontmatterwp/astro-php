<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9311 {
public static function f9311($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967294);
if ($t1) { break 1; }
C9022::f9022(($l0 + 8) & 0xFFFFFFFF);
C9022::f9022(($l0 + 16) & 0xFFFFFFFF);
C9478::f9478($l0);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
