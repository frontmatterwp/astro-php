<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6161 {
public static function f6161($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = (((unpack('V', $__astroCompiler_M, $t0)[1]) + ((((ord($__astroCompiler_M[$t1])) === 48)) ? 28 : 44)) & 0xFFFFFFFF); if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
return ord($__astroCompiler_M[$t2]);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
