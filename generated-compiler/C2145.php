<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2145 {
public static function f2145($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1 + 40; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
C2319::f2319($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 44; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l2 = ord($__astroCompiler_M[$t2]);
$t3 = ($l2 === 2);
if ($t3) { break 1; }
$l3 = ($l1 + 44) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = (($l2 & 1) === 0);
if ($t4) { break 2; }
$t5 = $l3 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l2 = unpack('V', $__astroCompiler_M, $t5)[1];
$l3 = ($l2 + 8) & 0xFFFFFFFF;
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l2 = ord($__astroCompiler_M[$t6]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t7 = $l1 + 52; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l2 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l2 === 0);
if ($t8) { break 1; }
C2084::f2084($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
