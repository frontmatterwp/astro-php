<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10425 {
public static function f10425($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l1 = 0;
do {
$t0 = $l0 + 116; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 2);
if ($t1) { break 1; }
$t2 = C10520::f10520($l0, 1207844);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = C10521::f10521(($l0 + 12) & 0xFFFFFFFF, 1214300);
$l1 = $t4;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
