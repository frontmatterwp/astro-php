<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5651 {
public static function f5651($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
$l2 = $l2 ^ 4294967295;
$t0 = ($l1 > $l2);
if ($t0) { break 1; }
C11779::f11779($l2, $l1, 1153848);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return ($l0 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
