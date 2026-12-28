<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C104 {
public static function f104($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
$l3 = 4;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = (($l1 + $l3) & 0xFFFFFFFF); if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$l2 = ($l4 + $l2) & 0xFFFFFFFF;
$t1 = ($l2 < $l4);
if ($t1) { break 2; }
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t2 = ($l3 !== 28);
if ($t2) { continue 1; }
break;
}
C105::f105(($l0 + 144) & 0xFFFFFFFF, $l1, $l2);
return;
} while (false);
C11809::f11809(1083200);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
