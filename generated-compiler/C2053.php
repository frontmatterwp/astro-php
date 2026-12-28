<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2053 {
public static function f2053($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = __mul32((unpack('V', $__astroCompiler_M, $t0)[1]), 24);
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l2 === 0);
if ($t2) { break 2; }
$t3 = $l3 + 16; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C2052::f2052($l0, ((unpack('V', $__astroCompiler_M, $t3)[1]) + 8) & 0xFFFFFFFF);
$l2 = ($l2 + 4294967272) & 0xFFFFFFFF;
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = $l1 + 24; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C2052::f2052($l0, ((unpack('V', $__astroCompiler_M, $t4)[1]) + 8) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
