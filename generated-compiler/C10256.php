<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10256 {
public static function f10256($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = C11196::f11196($l0, $l1);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 20; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = $l1 + 20; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t2])) !== (ord($__astroCompiler_M[$t3])));
if ($t4) { break 1; }
$t5 = C9829::f9829(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$l2 = $t5;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
