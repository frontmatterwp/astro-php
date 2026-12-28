<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5269 {
public static function f5269($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
$l2 = $l2 ^ 4294967295;
$t0 = ($l1 > $l2);
if ($t0) { break 1; }
C11779::f11779($l2, $l1, 1153864);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return ($l0 + (__mul32($l2, 20))) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
