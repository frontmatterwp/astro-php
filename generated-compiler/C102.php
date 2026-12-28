<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C102 {
public static function f102($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = (($l1 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = ($l2 + $l4) & 0xFFFFFFFF;
$t1 = ($l4 < $l2);
if ($t1) { break 2; }
$l2 = 1;
$l5 = $l3 & 1;
$l3 = 1;
$t2 = ($l5 === 0);
if ($t2) { continue 1; }
break;
}
C103::f103(($l0 + 144) & 0xFFFFFFFF, $l1, $l4);
return;
} while (false);
C11809::f11809(1083200);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
