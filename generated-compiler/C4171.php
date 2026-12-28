<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4171 {
public static function f4171($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
do {
do {
do {
$l1 = $l0 & 255;
$l0 = ($l1 + 4294967202) & 0xFFFFFFFF;
$t0 = ($l0 > 31);
if ($t0) { break 1; }
$t1 = ((1 << ($l0 & 31)) & 0xFFFFFFFF) & 2567963155;
if ($t1) { break 2; }
} while (false);
$l0 = 0;
$l1 = ($l1 + 4294967168) & 0xFFFFFFFF;
$t2 = ($l1 > 18);
if ($t2) { break 2; }
$t3 = ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 416001) === 0);
if ($t3) { break 2; }
} while (false);
$l0 = 1;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
