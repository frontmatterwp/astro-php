<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10914 {
public static function f10914($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0.0;
do {
$t0 = ((abs($l0)) <= (0.03125));
if ($t0) { break 1; }
$t1 = C11696::f11696($l0, 1.7999999523162842);
$l1 = $t1;
$s0 = (($l0 < (0.0))) ? (-$l1) : $l1;
return $s0;
} while (false);
return __f32($l0 * (0.0625));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
