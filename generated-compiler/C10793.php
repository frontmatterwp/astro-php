<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10793 {
public static function f10793() {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l0 = 0;
do {
$t0 = C10794::f10794();
$l0 = $t0;
$t1 = $l0;
if ($t1) { break 1; }
C11732::f11732(4, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
