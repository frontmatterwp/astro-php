<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7076 {
public static function f7076($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
do {
do {
$l1 = ($l0 + 4294967287) & 0xFFFFFFFF;
$t0 = ($l1 > 23);
if ($t0) { break 1; }
$t1 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 8388621;
if ($t1) { break 2; }
} while (false);
$t2 = ($l0 === 133);
if ($t2) { break 1; }
$t3 = ($l0 === 160);
if ($t3) { break 1; }
$t4 = ($l0 === 5760);
if ($t4) { break 1; }
$t5 = ($l0 === 8239);
if ($t5) { break 1; }
$t6 = ($l0 === 8287);
if ($t6) { break 1; }
$t7 = ($l0 === 12288);
if ($t7) { break 1; }
$t8 = ($l0 === 65279);
if ($t8) { break 1; }
$s0 = (int)(((($l0 + 4294959104) & 0xFFFFFFFF) < 12));
return $s0;
} while (false);
return 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
