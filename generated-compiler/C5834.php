<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5834 {
public static function f5834($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l1 + 12; $t1 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$l3 = ($l2 + 12) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l0 = __divu((((unpack('V', $__astroCompiler_M, $t3)[1]) - $l2) & 0xFFFFFFFF), 48);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = ($l0 === 0);
if ($t4) { break 2; }
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
C5359::f5359($l3);
$l3 = ($l3 + 48) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5900::f5900(($l1 + 12) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
