<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6834 {
public static function f6834($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = $l0 + 32; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 32; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t0])) !== (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
$t3 = C6276::f6276(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = C6280::f6280(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = C6286::f6286(($l0 + 20) & 0xFFFFFFFF, ($l1 + 20) & 0xFFFFFFFF);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = $l0 + 33; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = $l1 + 33; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l2 = (int)(((ord($__astroCompiler_M[$t9])) === (ord($__astroCompiler_M[$t10]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
