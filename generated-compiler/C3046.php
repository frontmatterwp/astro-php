<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3046 {
public static function f3046($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = C2650::f2650($l0);
$l2 = $t0;
do {
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$l4 = ($l3 + 24) & 0xFFFFFFFF;
$t3 = $l0 + 44; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l0 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t4)[1]), 48);
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l0 = ((unpack('V', $__astroCompiler_M, $t5)[1]) + 24) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = ($l3 === 0);
if ($t6) { break 2; }
do {
$t7 = C3044::f3044($l0);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
C3045::f3045(0, $l0, $l4, $l2, $l1);
} while (false);
$l3 = ($l3 + 4294967248) & 0xFFFFFFFF;
$l0 = ($l0 + 48) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
