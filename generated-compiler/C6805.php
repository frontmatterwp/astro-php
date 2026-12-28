<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6805 {
public static function f6805($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l2 = 0;
$l2 = 0;
do {
$t0 = C6289::f6289(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = C6286::f6286(($l0 + 36) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF);
$l2 = $t2;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
