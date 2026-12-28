<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11359 {
public static function f11359($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l5 = 0;
$l6 = 0;
$l5 = 0;
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l2 === 0);
if ($t0) { break 2; }
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l5 = ((ord($__astroCompiler_M[$t1])) << ((($l6 & 56)) & 63)) | $l5;
$l6 = ($l6 + 56) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 0;
$l1 = (0 - $l4) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l1 === $l2);
if ($t2) { break 2; }
$t3 = C11351::f11351(4);
$t4 = (($l0 + ((((__shru64($l5, ((((((($t3 + $l2) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)))) & 0xFFFFFFFF)) & 255)) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = $l3; $t6 = ord($__astroCompiler_M[$t4]); if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
