<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2765 {
public static function f2765($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
do {
do {
do {
$l0 = $l0 & 65535;
$l1 = ($l0 + 4294967232) & 0xFFFFFFFF;
$t0 = ($l1 > 26);
if ($t0) { break 1; }
$t1 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 84972071;
if ($t1) { break 2; }
} while (false);
$t2 = ($l0 === 3);
if ($t2) { break 1; }
$t3 = ($l0 === 57);
if ($t3) { break 1; }
$t4 = ($l0 === 124);
if ($t4) { break 1; }
$t5 = ($l0 === 261);
if ($t5) { break 1; }
$l1 = 0;
$t6 = ($l0 !== 145);
if ($t6) { break 2; }
} while (false);
$l1 = 1;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
