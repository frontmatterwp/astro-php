<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10917 {
public static function f10917($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0.0;
do {
$l1 = abs($l0);
$t0 = ($l1 > (0.018053969368338585));
if ($t0) { break 1; }
$s0 = __f32($l0 * (4.5));
return $s0;
} while (false);
$t1 = C11696::f11696($l1, 0.44999998807907104);
$l1 = __f32((__f32($t1 * (1.0992968082427979))) + (-0.09929680824279785));
return (($l0 < (0.0))) ? (-$l1) : $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
