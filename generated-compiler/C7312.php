<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7312 {
public static function f7312($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
do {
$t0 = $l0;
if ($t0) { break 1; }
$l0 = 0;
break 2;
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$t1 = C7325::f7325($l0, $l1, $l2);
$t2 = ($t1 === 0);
if ($t2) { continue 1; }
break;
}
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
