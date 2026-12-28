<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4545 {
public static function f4545($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l2 = 0;
$t0 = C6175::f6175($l0);
$l2 = ($t0) ? 65 : 1;
$t1 = C7115::f7115($l0);
$l2 = ($t1) ? ($l2 | 4) : $l2;
do {
do {
$t2 = $l1 & 256;
if ($t2) { break 1; }
$t3 = C7112::f7112($l0);
$t4 = ($t3 === 0);
if ($t4) { break 2; }
} while (false);
$l2 = $l2 | 8;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
