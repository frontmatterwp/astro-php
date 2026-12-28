<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10900 {
public static function f10900($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
$t0 = ($l0 !== 1);
if ($t0) { break 1; }
$t1 = C11697::f11697(__f32($l1 * (255.0)));
$l1 = $t1;
$l1 = (($l1 < (0.0))) ? (0.0) : $l1;
$s0 = (($l1 > (255.0))) ? (255.0) : $l1;
return $s0;
} while (false);
do {
$t2 = ($l1 != $l1);
if ($t2) { break 1; }
$t3 = C11697::f11697($l1);
$l1 = $t3;
$l1 = (($l1 < (0.0))) ? (0.0) : $l1;
$l1 = (($l1 > (255.0))) ? (255.0) : $l1;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
