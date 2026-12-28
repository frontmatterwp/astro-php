<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4924 {
public static function f4924($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C4754::f4754($l1);
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
C4808::f4808(($l0 + 8) & 0xFFFFFFFF, $l1, $l1);
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 46);
C4808::f4808(($l0 + 32) & 0xFFFFFFFF, $l1, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
