<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7265 {
public static function f7265($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0 + 976; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
C7317::f7317(($l1 + 8) & 0xFFFFFFFF, $l0, ord($__astroCompiler_M[$t0]), 1198260);
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = ((unpack('V', $__astroCompiler_M, $t1)[1]) << (2 & 31)) & 0xFFFFFFFF;
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = ($l0 === 0);
if ($t3) { break 2; }
$l0 = ($l0 + 4294967292) & 0xFFFFFFFF;
C7259::f7259($l2);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
