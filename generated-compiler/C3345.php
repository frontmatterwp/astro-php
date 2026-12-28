<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3345 {
public static function f3345($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l3 = 0;
$l0 = ((0 - $l0) & 0xFFFFFFFF) & 3;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l0 === $l3);
if ($t0) { break 2; }
do {
$t1 = ($l2 === $l3);
if ($t1) { break 1; }
$t2 = (($l1 + $l3) & 0xFFFFFFFF); $t3 = 61; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C11779::f11779($l2, $l2, 1111916);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
