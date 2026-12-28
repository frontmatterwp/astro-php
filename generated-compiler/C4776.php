<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4776 {
public static function f4776($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
C4777::f4777(($l0 + 8) & 0xFFFFFFFF, $l1, $l1);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1139845, 4);
C4759::f4759(($l0 + 32) & 0xFFFFFFFF, $l1, 12, 1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
