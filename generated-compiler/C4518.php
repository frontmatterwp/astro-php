<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4518 {
public static function f4518($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
$l1 = 1;
do {
$t0 = ((($l0 + 4294967285) & 0xFFFFFFFF) < 2);
if ($t0) { break 1; }
$t1 = ($l0 === 133);
if ($t1) { break 1; }
$t2 = ($l0 === 160);
if ($t2) { break 1; }
$t3 = ($l0 === 5760);
if ($t3) { break 1; }
$t4 = ($l0 === 8239);
if ($t4) { break 1; }
$t5 = ($l0 === 8287);
if ($t5) { break 1; }
$t6 = ($l0 === 12288);
if ($t6) { break 1; }
$t7 = ($l0 === 65279);
if ($t7) { break 1; }
$l1 = (int)(((($l0 + 4294959104) & 0xFFFFFFFF) < 12));
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
