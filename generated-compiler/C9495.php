<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9495 {
public static function f9495($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (__s32((unpack('V', $__astroCompiler_M, $t0)[1])) < __s32(0));
if ($t1) { break 1; }
C7461::f7461($l0);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
