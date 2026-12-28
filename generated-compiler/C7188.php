<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7188 {
public static function f7188($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l4 = 0;
$l4 = 0;
do {
$t0 = ($l1 < $l3);
if ($t0) { break 1; }
$t1 = C11702::f11702($l2, ($l0 + (($l1 - $l3) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l3);
$l4 = (int)(($t1 === 0));
} while (false);
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
