<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11116 {
public static function f11116($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 2 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 16; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
return ((int)((((ord($__astroCompiler_M[$t0]) | (ord($__astroCompiler_M[$t0 + 1]) << 8))) !== 354))) | ((int)((($l1 & 255) !== (ord($__astroCompiler_M[$t1])))));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
