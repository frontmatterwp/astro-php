<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4450 {
public static function f4450($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = C4239::f4239($l3, 2);
$l5 = $t0;
C3552::f3552($l0, 22);
$t1 = C3601::f3601($l0, 143);
$l6 = $t1;
C4458::f4458(($l4 + 4) & 0xFFFFFFFF, $l0, $l2, $l5, $l6);
$t2 = C4459::f4459($l0, $l1, ($l4 + 4) & 0xFFFFFFFF, $l5, $l6, $l2, 0, $l3);
$l0 = $t2;
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
