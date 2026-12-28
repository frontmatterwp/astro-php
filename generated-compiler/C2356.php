<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2356 {
public static function f2356($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = ($l1 + 4) & 0xFFFFFFFF;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 1; } elseif ($t1 === 4) { break 3; } else { break 3; }
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$l2 = ($l1 + 12) & 0xFFFFFFFF;
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ord($__astroCompiler_M[$t3]);
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { continue 1; } elseif ($t4 === 2) { break 3; } else { break 2; }
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C2325::f2325($l0, unpack('V', $__astroCompiler_M, $t5)[1]);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
