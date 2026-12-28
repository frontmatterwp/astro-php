<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2504 {
public static function f2504($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l2 = 0;
$l3 = 0;
$l2 = 7;
do {
$t0 = C2496::f2496(($l0 + 16) & 0xFFFFFFFF, $l1);
$l3 = $t0 & 255;
$t1 = C5959::f5959($l3);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = C2496::f2496(($l0 + 24) & 0xFFFFFFFF, $l1);
$l2 = (($l3 === ($t3 & 255))) ? $l3 : 7;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
