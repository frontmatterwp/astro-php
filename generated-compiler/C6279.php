<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6279 {
public static function f6279($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$l1 = (int)((($l0 | $l2) === 0));
do {
$t2 = ($l0 === 0);
if ($t2) { break 1; }
$t3 = ($l2 === 0);
if ($t3) { break 1; }
$t4 = C6280::f6280(($l0 + 16) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
$l1 = $t4;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
