<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3601 {
public static function f3601($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
$l2 = $l1 & 255;
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = ($l2 !== $l3);
if ($t1) { break 1; }
C3564::f3564($l0, $l1);
} while (false);
return (int)(($l2 === $l3));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
