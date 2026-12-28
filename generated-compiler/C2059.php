<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2059 {
public static function f2059($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 4; } else { break 3; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C2288::f2288($l0, unpack('V', $__astroCompiler_M, $t3)[1]);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
