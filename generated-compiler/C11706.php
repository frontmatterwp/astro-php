<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11706 {
public static function f11706($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
do {
$t0 = C11711::f11711($l0);
$l1 = ($t0 + 1) & 0xFFFFFFFF;
$t1 = C11716::f11716($l1);
$l2 = $t1;
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = ($l1 === 0);
if ($t3) { break 1; }
__copy($__astroCompiler_M, $l2, $l0, $l1);
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
