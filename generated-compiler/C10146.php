<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10146 {
public static function f10146($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l4 = ord($__astroCompiler_M[$t1]);
$t2 = ((int)(($l3 !== 255))) ^ ((int)(($l4 !== 255)));
if ($t2) { break 1; }
$l2 = 1;
$t3 = ($l3 === 255);
if ($t3) { break 1; }
$t4 = ($l4 === 255);
if ($t4) { break 1; }
$t5 = C9829::f9829($l0, $l1);
$l2 = $t5;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
