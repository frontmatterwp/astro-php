<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4126 {
public static function f4126($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
$l2 = $l0 & 255;
$t0 = ((($l2 + 4294967207) & 0xFFFFFFFF) < 3);
if ($t0) { break 1; }
$t1 = ((($l2 + 4294967136) & 0xFFFFFFFF) < 2);
if ($t1) { break 1; }
$l1 = (int)((((($l0 + 107) & 0xFFFFFFFF) & 255) < 11));
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
