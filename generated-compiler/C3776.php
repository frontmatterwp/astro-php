<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3776 {
public static function f3776($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
$t0 = C3979::f3979(($l0 + 48) & 0xFFFFFFFF);
$l0 = $t0;
$t1 = ($l0 !== 4294967295);
if ($t1) { break 1; }
C11809::f11809(1115044);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
