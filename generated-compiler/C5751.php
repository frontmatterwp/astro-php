<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5751 {
public static function f5751($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = C5752::f5752(($l1 + 12) & 0xFFFFFFFF, $l2);
$t1 = $t0; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$t2 = $l0; $t3 = unpack('P', $__astroCompiler_M, $t1)[1]; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
