<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2249 {
public static function f2249($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = __mul32((unpack('V', $__astroCompiler_M, $t0)[1]), 36);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = ((unpack('V', $__astroCompiler_M, $t1)[1]) + 20) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t2 = ($l2 === 0);
if ($t2) { break 1; }
C2250::f2250($l0, ($l1 + 4294967284) & 0xFFFFFFFF);
do {
$t3 = (($l1 + 4294967292) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l3 === 0);
if ($t4) { break 1; }
C2138::f2138($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$t5 = $l1; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) === 255);
if ($t6) { break 2; }
C2083::f2083($l0, $l1);
break 2;
} while (false);
return;
} while (false);
$l2 = ($l2 + 4294967260) & 0xFFFFFFFF;
$l1 = ($l1 + 36) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
