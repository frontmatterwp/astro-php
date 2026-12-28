<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6061 {
public static function f6061($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
$t0 = ($l1 === $l3);
if ($t0) { break 1; }
$s0 = (((int)(($l1 > $l3))) - ((int)(($l1 < $l3)))) & 0xFFFFFFFF;
return $s0;
} while (false);
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t1 = C6008::f6008($l0, ($l0 + $l1) & 0xFFFFFFFF, $l2, ($l2 + $l1) & 0xFFFFFFFF);
return $t1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
