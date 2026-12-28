<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4149 {
public static function f4149($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
do {
do {
$l1 = $l0 & 255;
$l0 = ($l1 + 4294967204) & 0xFFFFFFFF;
$t0 = ($l0 > 31);
if ($t0) { break 1; }
$t1 = ((1 << ($l0 & 31)) & 0xFFFFFFFF) & 2342055969;
if ($t1) { break 2; }
} while (false);
do {
$l0 = ($l1 + 4294967166) & 0xFFFFFFFF;
$t2 = ($l0 > 14);
if ($t2) { break 1; }
$t3 = ((1 << ($l0 & 31)) & 0xFFFFFFFF) & 27041;
if ($t3) { break 2; }
} while (false);
$t4 = ((($l1 + 4294967271) & 0xFFFFFFFF) < 2);
if ($t4) { break 1; }
$s0 = 0;
return $s0;
} while (false);
return 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
