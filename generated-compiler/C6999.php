<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6999 {
public static function f6999($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
do {
do {
do {
$l1 = ($l0 + 4294967186) & 0xFFFFFFFF;
$t0 = ($l1 > 8);
if ($t0) { break 1; }
$t1 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 337;
if ($t1) { break 2; }
} while (false);
$l1 = 0;
do {
$t2 = ($l0 + 4294967198) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 3; } elseif ($t2 === 4) { break 2; } else { break 1; }
} while (false);
$t3 = ($l0 === 34);
if ($t3) { break 1; }
$t4 = ($l0 === 92);
if ($t4) { break 1; }
$t5 = ($l0 !== 39);
if ($t5) { break 2; }
} while (false);
$l1 = 1;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
