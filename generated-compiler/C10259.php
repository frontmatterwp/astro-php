<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10259 {
public static function f10259($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l0 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l1 = ord($__astroCompiler_M[$t1]);
$t2 = ((int)(($l0 !== 255))) ^ ((int)(($l1 !== 255)));
if ($t2) { break 1; }
$l2 = ((int)(($l0 === $l1))) | (((int)(($l0 === 255))) | ((int)(($l1 === 255))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
