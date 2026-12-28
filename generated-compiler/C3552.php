<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3552 {
public static function f3552($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = (($l1 & 255) === (ord($__astroCompiler_M[$t0])));
if ($t1) { break 1; }
C4016::f4016($l0, $l1);
} while (false);
C3564::f3564($l0, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
