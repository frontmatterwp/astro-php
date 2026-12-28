<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10993 {
public static function f10993($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l0 = ord($__astroCompiler_M[$t0]);
$l3 = (int)(($l0 === 255));
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l1 = ord($__astroCompiler_M[$t1]);
$l4 = (int)(($l1 === 255));
$t2 = $l3 ^ $l4;
if ($t2) { break 1; }
$l2 = ($l4 | ((int)(($l0 === $l1)))) | $l3;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
