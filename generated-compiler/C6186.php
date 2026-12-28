<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6186 {
public static function f6186($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
$t0 = C6160::f6160($l0);
$t1 = $t0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l2 = ord($__astroCompiler_M[$t1]);
$t2 = ($l2 === 7);
if ($t2) { break 1; }
$t3 = ($l2 === 27);
if ($t3) { break 1; }
$t4 = C6187::f6187($l0);
$l1 = $t4;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
