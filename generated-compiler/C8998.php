<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8998 {
public static function f8998($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C7450::f7450($l0, $l1);
C7450::f7450(($l0 + 8) & 0xFFFFFFFF, $l1);
C7450::f7450(($l0 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l1; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 24; $t2 = unpack('P', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
