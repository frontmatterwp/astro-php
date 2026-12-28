<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4521 {
public static function f4521($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = C3776::f3776($l0);
$t1 = $l0 + 64; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 56; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 48; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C3825::f3825(($l0 + 176) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t1)[1], ((unpack('V', $__astroCompiler_M, $t2)[1]) - (unpack('V', $__astroCompiler_M, $t3)[1])) & 0xFFFFFFFF);
return 2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
