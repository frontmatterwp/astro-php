<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6496 {
public static function f6496($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = C6289::f6289(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = C6291::f6291(($l0 + 36) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = C6290::f6290(($l0 + 44) & 0xFFFFFFFF, ($l1 + 44) & 0xFFFFFFFF);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = C6290::f6290(($l0 + 52) & 0xFFFFFFFF, ($l1 + 52) & 0xFFFFFFFF);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = $l1 + 68; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 68; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t8])) !== (ord($__astroCompiler_M[$t9])));
if ($t10) { break 1; }
$t11 = $l1 + 69; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 69; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l2 = (int)(((ord($__astroCompiler_M[$t11])) === (ord($__astroCompiler_M[$t12]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
