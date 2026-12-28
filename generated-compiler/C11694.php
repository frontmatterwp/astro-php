<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11694 {
public static function f11694($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = 0;
do {
$l2 = (((__shru64($l0, 52)) & 0xFFFFFFFF)) & 2047;
$t0 = ($l2 < 1023);
if ($t0) { break 1; }
$l1 = 2;
$t1 = ($l2 > 1075);
if ($t1) { break 1; }
$l1 = 0;
$l3 = 1 << ((((1075 - $l2) & 0xFFFFFFFF)) & 63);
$t2 = (((__add64($l3, -1)) & $l0) !== 0);
if ($t2) { break 1; }
$l1 = ((($l3 & $l0) === 0)) ? 2 : 1;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
