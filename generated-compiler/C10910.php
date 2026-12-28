<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10910 {
public static function f10910($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0.0;
do {
$l1 = abs($l0);
$t0 = ($l1 > (0.0031308000907301903));
if ($t0) { break 1; }
$s0 = __f32($l0 * (12.920000076293945));
return $s0;
} while (false);
$t1 = C11696::f11696($l1, 0.4166666567325592);
$l1 = __f32((__f32($t1 * (1.0549999475479126))) + (-0.054999999701976776));
return (($l0 < (0.0))) ? (-$l1) : $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
