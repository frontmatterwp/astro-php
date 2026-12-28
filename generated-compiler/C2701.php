<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2701 {
public static function f2701($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$l2 = (((((unpack('V', $__astroCompiler_M, $t0)[1]) - $l1) & 0xFFFFFFFF) >> (5 & 31)) + 1) & 0xFFFFFFFF;
$l3 = $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l2 === 0);
if ($t2) { break 2; }
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
C899::f899($l3);
$l3 = ($l3 + 32) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C70::f70($l1, ((unpack('V', $__astroCompiler_M, $t3)[1]) - $l1) & 0xFFFFFFFF, 4);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
