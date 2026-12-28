<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6197 {
public static function f6197($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 4; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 2; } else { break 4; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$s0 = unpack('V', $__astroCompiler_M, $t2)[1];
return $s0;
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l0 = ((unpack('V', $__astroCompiler_M, $t3)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
