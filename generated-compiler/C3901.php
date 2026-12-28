<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3901 {
public static function f3901($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = C3771::f3771(1124449, 4, 1124453, 29);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = C6877::f6877($t0, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
return $t3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
