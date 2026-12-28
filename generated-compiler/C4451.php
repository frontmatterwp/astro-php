<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4451 {
public static function f4451($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = C4239::f4239($l2, 2);
$l4 = $t0;
C3552::f3552($l0, 22);
C4458::f4458(($l3 + 4) & 0xFFFFFFFF, $l0, 6, $l4, 0);
$t1 = C4459::f4459($l0, $l1, ($l3 + 4) & 0xFFFFFFFF, $l4, 0, 6, 0, $l2);
$l0 = $t1;
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
