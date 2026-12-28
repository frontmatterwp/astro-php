<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2646 {
public static function f2646($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0 + 308; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C2721::f2721(($l0 + 224) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t0)[1]);
return $t1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
