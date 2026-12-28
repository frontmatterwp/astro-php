<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4908 {
public static function f4908($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l3 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l3, 1142074, 2);
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C5201::f5201($l3, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
C4830::f4830($l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
