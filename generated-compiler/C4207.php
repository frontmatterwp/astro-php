<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4207 {
public static function f4207($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
do {
do {
do {
$l1 = $l0 & 255;
$l0 = ($l1 + 4294967240) & 0xFFFFFFFF;
$t0 = ($l0 > 31);
if ($t0) { break 1; }
$t1 = ((1 << ($l0 & 31)) & 0xFFFFFFFF) & 4034921217;
if ($t1) { break 2; }
} while (false);
$l0 = 0;
do {
$t2 = ($l1 + 4294967286) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 2; } else { break 1; }
} while (false);
do {
$t3 = ($l1 + 4294967250) & 0xFFFFFFFF;
if ($t3 === 0) { break 2; } elseif ($t3 === 1) { break 3; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 2; } else { break 1; }
} while (false);
$t4 = ($l1 === 18);
if ($t4) { break 1; }
$t5 = ($l1 === 39);
if ($t5) { break 1; }
$t6 = ($l1 !== 25);
if ($t6) { break 2; }
} while (false);
$l0 = 1;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
