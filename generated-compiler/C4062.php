<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4062 {
public static function f4062($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
do {
do {
do {
$l1 = $l0 & 255;
$l0 = ($l1 + 4294967200) & 0xFFFFFFFF;
$t0 = ($l0 > 27);
if ($t0) { break 1; }
$t1 = ((1 << ($l0 & 31)) & 0xFFFFFFFF) & 134283265;
if ($t1) { break 2; }
} while (false);
$l0 = 0;
do {
$t2 = ($l1 + 4294967262) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 2; } else { break 1; }
} while (false);
$t3 = ($l1 === 147);
if ($t3) { break 1; }
$t4 = ($l1 !== 14);
if ($t4) { break 2; }
} while (false);
$l0 = 1;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
