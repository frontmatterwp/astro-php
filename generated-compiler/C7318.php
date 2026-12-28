<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7318 {
public static function f7318($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
$t0 = ($l0 === $l2);
if ($t0) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l0 = ($l0 + 1) & 0xFFFFFFFF;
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
