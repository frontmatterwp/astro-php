<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10916 {
public static function f10916($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0.0;
do {
$l1 = abs($l0);
$t0 = ($l1 < (0.08124285936355591));
if ($t0) { break 1; }
$t1 = C11696::f11696(__f32(__fdiv((__f32((__f32($l1 + (1.0992968082427979))) + (-1.0))), (1.0992968082427979))), 2.222222328186035);
$l1 = $t1;
$s0 = (($l0 < (0.0))) ? (-$l1) : $l1;
return $s0;
} while (false);
return __f32(__fdiv($l0, (4.5)));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
