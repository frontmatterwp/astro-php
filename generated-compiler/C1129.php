<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1129 {
public static function f1129($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = C3143::f3143(unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1], 1107544);
return $t2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
