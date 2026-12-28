<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9508 {
public static function f9508($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$l2 = $l1;
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$l0 = $l3;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l2 === 0);
if ($t2) { break 2; }
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
C7468::f7468($l0);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t3 = ($l1 === 0);
if ($t3) { break 1; }
C157::f157($l3, 4, ($l1 << (3 & 31)) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
