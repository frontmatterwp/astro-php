<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3515 {
public static function f3515($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C3511::f3511($l0);
$t0 = $l0 + 544; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C3516::f3516(unpack('V', $__astroCompiler_M, $t0)[1]);
return $t1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
