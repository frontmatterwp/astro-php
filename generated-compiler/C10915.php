<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10915 {
public static function f10915($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0.0;
do {
$l1 = abs($l0);
$t0 = ($l1 >= (0.001953125));
if ($t0) { break 1; }
$s0 = __f32($l0 * (16.0));
return $s0;
} while (false);
$t1 = C11696::f11696($l1, 0.5555555820465088);
$l1 = $t1;
return (($l0 < (0.0))) ? (-$l1) : $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
