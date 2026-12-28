<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6129 {
public static function f6129($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l2 = 0;
do {
do {
$l2 = $l0 & 255;
$l0 = ($l2 + 4294967213) & 0xFFFFFFFF;
$t0 = ($l0 > 8);
if ($t0) { break 1; }
$t1 = ((1 << ($l0 & 31)) & 0xFFFFFFFF) & 449;
if ($t1) { break 2; }
} while (false);
$t2 = ((($l2 + 4294967114) & 0xFFFFFFFF) < 2);
if ($t2) { break 1; }
$s0 = 0;
return $s0;
} while (false);
return 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
