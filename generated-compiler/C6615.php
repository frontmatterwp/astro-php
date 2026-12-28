<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6615 {
public static function f6615($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = C6410::f6410(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = C6276::f6276(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 28; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 28; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t4])) !== (ord($__astroCompiler_M[$t5])));
if ($t6) { break 1; }
$t7 = $l0 + 29; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 29; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l2 = (int)(((ord($__astroCompiler_M[$t7])) === (ord($__astroCompiler_M[$t8]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
