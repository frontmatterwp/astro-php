<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3154 {
public static function f3154($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
C2888::f2888(($l0 + 12) & 0xFFFFFFFF, $l1);
} while (false);
C2951::f2951($l0, (int)(($l2 !== 0)));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
