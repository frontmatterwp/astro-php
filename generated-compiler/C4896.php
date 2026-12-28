<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4896 {
public static function f4896($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = C4838::f4838($l1, $l0);
$t1 = (($t0 & 255) === 96);
if ($t1) { break 1; }
C4839::f4839($l1, $l0);
C5201::f5201(($l0 + 160) & 0xFFFFFFFF, 1141134, 2);
return;
} while (false);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l1; $t4 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + 1) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
