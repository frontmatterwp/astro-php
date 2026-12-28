<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10913 {
public static function f10913($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l3 = 0.0;
do {
$l2 = (($l2 < (0.0))) ? (__f32($l2 + (3.0))) : $l2;
$l2 = (($l2 > (3.0))) ? (__f32($l2 + (-3.0))) : $l2;
$l3 = __f32($l2 + $l2);
$t0 = ($l3 < (1.0));
if ($t0) { break 1; }
do {
$t1 = ($l3 < (3.0));
if ($t1) { break 1; }
do {
$t2 = ($l2 < (2.0));
if ($t2) { break 1; }
$s0 = $l0;
return $s0;
} while (false);
$l2 = __f32((__f32($l1 - $l0)) * (__f32((2.0) - $l2)));
$l1 = __f32($l0 + (__f32($l2 + $l2)));
} while (false);
$s0 = $l1;
return $s0;
} while (false);
$l2 = __f32((__f32($l1 - $l0)) * $l2);
return __f32($l0 + (__f32($l2 + $l2)));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
