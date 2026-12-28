<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11860 {
public static function f11860($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
(__indirect(unpack('V', $__astroCompiler_M, $t1)[1], 'I32->'))($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
