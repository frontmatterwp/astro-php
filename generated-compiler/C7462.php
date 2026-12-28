<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7462 {
public static function f7462($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l6 = 0;
$l7 = 0;
$l6 = (0 - $l3) & 0xFFFFFFFF;
$l7 = ($l4 - $l5) & 0xFFFFFFFF;
$l1 = ((($l0 + $l1) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l3 >= $l5);
if ($t0) { break 2; }
$t1 = ((($l2 + $l6) & 0xFFFFFFFF) < $l4);
if ($t1) { break 2; }
do {
$l0 = ($l3 + $l4) & 0xFFFFFFFF;
$t2 = ($l0 < $l5);
if ($t2) { break 1; }
$t3 = ((($l5 + $l6) & 0xFFFFFFFF) <= (($l7 + $l3) & 0xFFFFFFFF));
if ($t3) { break 3; }
} while (false);
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = $l1; $t6 = ((ord($__astroCompiler_M[$t4])) + 4294967295) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
$l6 = ($l6 - $l4) & 0xFFFFFFFF;
$l3 = $l0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
