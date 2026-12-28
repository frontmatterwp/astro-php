<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10912 {
public static function f10912($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0.0;
do {
$l1 = abs($l0);
$t0 = ($l1 < (0.040449999272823334));
if ($t0) { break 1; }
$t1 = C11696::f11696(__f32(__fdiv((__f32($l1 + (0.054999999701976776))), (1.0549999475479126))), 2.4000000953674316);
$l1 = $t1;
$s0 = (($l0 < (0.0))) ? (-$l1) : $l1;
return $s0;
} while (false);
return __f32(__fdiv($l0, (12.920000076293945)));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
