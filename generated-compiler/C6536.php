<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6536 {
public static function f6536($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = C6289::f6289(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = C6282::f6282(($l0 + 36) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = C6291::f6291(($l0 + 40) & 0xFFFFFFFF, ($l1 + 40) & 0xFFFFFFFF);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = $l0 + 56; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 56; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l2 = (int)(((ord($__astroCompiler_M[$t6])) === (ord($__astroCompiler_M[$t7]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
