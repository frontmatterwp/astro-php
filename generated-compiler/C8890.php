<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8890 {
public static function f8890($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) < 2);
if ($t1) { break 1; }
C282::f282(($l0 + 4) & 0xFFFFFFFF);
} while (false);
C282::f282(($l0 + 16) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
