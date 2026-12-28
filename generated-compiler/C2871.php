<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2871 {
public static function f2871($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = C2564::f2564($l0, $l1, $l3);
$l1 = $t0;
$t1 = $l3 + 352; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C1395::f1395(($l4 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t1)[1], 0, 0, 12, $l1);
$t2 = $l4 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C2734::f2734($l2, 6, unpack('V', $__astroCompiler_M, $t2)[1]);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
