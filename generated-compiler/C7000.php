<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7000 {
public static function f7000($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
do {
do {
$t0 = C6999::f6999($l0);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = ((($l0 + 4294967248) & 0xFFFFFFFF) < 10);
if ($t2) { break 1; }
do {
$t3 = ($l0 + 4294967179) & 0xFFFFFFFF;
if ($t3 === 0) { break 2; } elseif ($t3 === 1) { break 1; } elseif ($t3 === 2) { break 1; } elseif ($t3 === 3) { break 2; } else { break 1; }
} while (false);
$l1 = 1;
$t4 = C6997::f6997($l0);
$t5 = ($t4 === 0);
if ($t5) { break 2; }
} while (false);
$l1 = 0;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
