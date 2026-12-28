<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6962 {
public static function f6962($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
do {
do {
$l0 = ((((($l0 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 4294967295 : $l0;
$l1 = ($l0 + 4294967260) & 0xFFFFFFFF;
$t0 = ($l1 > 27);
if ($t0) { break 1; }
$t1 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 134218993;
if ($t1) { break 2; }
} while (false);
$t2 = ((($l0 + 4294967205) & 0xFFFFFFFF) < 4);
if ($t2) { break 1; }
$t3 = ((($l0 + 4294967173) & 0xFFFFFFFF) <= 2);
if ($t3) { break 1; }
$s0 = 0;
return $s0;
} while (false);
return 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
