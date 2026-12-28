<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10290 {
public static function f10290($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) ? (($l0 + 4) & 0xFFFFFFFF) : (((((ord($__astroCompiler_M[$t0])) << (2 & 31)) & 0xFFFFFFFF) + 1220980) & 0xFFFFFFFF)); if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
return unpack('g', $__astroCompiler_M, $t2)[1];
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
