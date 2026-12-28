<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3031 {
public static function f3031($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C5782::f5782(((unpack('V', $__astroCompiler_M, $t0)[1]) + 224) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t1)[1]);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
