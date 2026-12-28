<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6003 {
public static function f6003($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l3; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = (ord($__astroCompiler_M[$t0])) & 31;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t1 = ($l1 === $l0);
if ($t1) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t2 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l2 = (($l2 << ($l3 & 31)) & 0xFFFFFFFF) | (ord($__astroCompiler_M[$t2]));
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
