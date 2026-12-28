<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11702 {
public static function f11702($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l4 = ord($__astroCompiler_M[$t1]);
$t2 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l5 = ord($__astroCompiler_M[$t2]);
$t3 = ($l4 !== $l5);
if ($t3) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t4 = $l2;
if ($t4) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l4 - $l5) & 0xFFFFFFFF;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
