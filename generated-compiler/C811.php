<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C811 {
public static function f811($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
return (($l0 > 96)) ? ((int)(($l0 < 123))) : ((($l0 > 64)) ? ((int)(($l0 < 91))) : ((int)(((($l0 + 4294967248) & 0xFFFFFFFF) < 10))));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
