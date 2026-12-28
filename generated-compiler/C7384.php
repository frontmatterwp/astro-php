<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7384 {
public static function f7384($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
$l1 = 1;
do {
$t0 = ((($l0 + 4294967231) & 0xFFFFFFFF) < 26);
if ($t0) { break 1; }
do {
do {
$t1 = ($l0 < 97);
if ($t1) { break 1; }
$t2 = ((($l0 + 4294967168) & 0xFFFFFFFF) >= 4294967291);
if ($t2) { break 2; }
break 3;
} while (false);
$t3 = ($l0 === 95);
if ($t3) { break 2; }
} while (false);
$l1 = ((int)(($l0 === 45))) | ((int)(((($l0 + 4294967248) & 0xFFFFFFFF) < 10)));
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
