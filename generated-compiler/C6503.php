<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6503 {
public static function f6503($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l2 = 0;
$l2 = 0;
do {
$t0 = C6282::f6282(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = C6279::f6279(($l0 + 12) & 0xFFFFFFFF, ($l1 + 12) & 0xFFFFFFFF);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = C6467::f6467(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = C6281::f6281(($l0 + 20) & 0xFFFFFFFF, ($l1 + 20) & 0xFFFFFFFF);
$l2 = $t6;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
