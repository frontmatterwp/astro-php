<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5637 {
public static function f5637($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2 === 0) { break 5; } elseif ($t2 === 1) { break 1; } elseif ($t2 === 2) { break 2; } elseif ($t2 === 3) { break 3; } else { break 5; }
} while (false);
C5638::f5638($l2, $l1);
return;
} while (false);
C5639::f5639($l2, $l1);
return;
} while (false);
$l0 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5640::f5640($l2, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
