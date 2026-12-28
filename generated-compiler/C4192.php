<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4192 {
public static function f4192($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
do {
$l1 = $l0 & 255;
$t0 = ((($l1 + 4294967271) & 0xFFFFFFFF) >= 2);
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$t1 = ((($l1 + 4294967188) & 0xFFFFFFFF) < 2);
if ($t1) { break 1; }
$t2 = ($l1 === 4);
if ($t2) { break 1; }
$s0 = (int)((((($l0 + 4294967291) & 0xFFFFFFFF) & 255) < 87));
return $s0;
} while (false);
return 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
