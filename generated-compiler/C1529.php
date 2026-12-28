<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1529 {
public static function f1529($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C70::f70($l1, ((unpack('V', $__astroCompiler_M, $t1)[1]) - $l1) & 0xFFFFFFFF, 1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
