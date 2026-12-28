<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3790 {
public static function f3790($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
$l2 = 0;
$l1 = ($l0 + 48) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t0 = C3791::f3791($l1);
$l2 = $t0;
$t1 = ($l2 === 45);
if ($t1) { break 1; }
do {
$t2 = ($l2 === 4294967295);
if ($t2) { break 1; }
$t3 = C3510::f3510($l2);
$t4 = $t3;
if ($t4) { break 2; }
} while (false);
return;
} while (false);
$t5 = C3776::f3776($l0);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
