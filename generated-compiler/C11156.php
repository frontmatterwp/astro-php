<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11156 {
public static function f11156($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l2 = 0;
$l2 = 0;
do {
$t0 = C10103::f10103($l0, $l1);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = C10103::f10103(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$l2 = $t2;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
