<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3989 {
public static function f3989($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 56; $t2 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + 2) & 0xFFFFFFFF; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$l1 = ($l0 + 48) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = C3791::f3791($l1);
$l2 = $t3;
$t4 = ($l2 === 4294967295);
if ($t4) { break 2; }
$t5 = C7077::f7077($l2);
$t6 = $t5;
if ($t6) { break 2; }
$t7 = C3776::f3776($l0);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return 3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
