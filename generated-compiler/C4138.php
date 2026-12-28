<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4138 {
public static function f4138($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
$t0 = C4097::f4097($l0);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
do {
do {
$t2 = $l1;
if ($t2) { break 1; }
$l1 = (int)((($l0 & 255) === 88));
$t3 = $l1;
if ($t3) { break 2; }
$t4 = $l2;
if ($t4) { break 2; }
break 3;
} while (false);
$t5 = ($l2 === 0);
if ($t5) { break 2; }
$l1 = 0;
} while (false);
$s0 = $l1;
return $s0;
} while (false);
return (int)((($l0 & 255) === 5));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
