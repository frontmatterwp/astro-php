<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8989 {
public static function f8989($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$l0 = ($l2 + 8) & 0xFFFFFFFF;
$t3 = $l2; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l3 = ((unpack('P', $__astroCompiler_M, $t3)[1]) ^ -1) & -9187201950435737472;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = ($l1 === 0);
if ($t4) { break 2; }
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = ($l3 !== 0);
if ($t5) { break 2; }
$l2 = ($l2 + 4294967104) & 0xFFFFFFFF;
$t6 = $l0; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l3 = ((unpack('P', $__astroCompiler_M, $t6)[1]) ^ -1) & -9187201950435737472;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C8990::f8990(((($l2 + (__mul32(((((__ctz64($l3)) & 0xFFFFFFFF)) >> (3 & 31)), 4294967272))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l3 = (__add64($l3, -1)) & $l3;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
