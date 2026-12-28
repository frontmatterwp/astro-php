<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5408 {
public static function f5408($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 4; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 4; } elseif ($t1 === 6) { break 4; } elseif ($t1 === 7) { break 4; } elseif ($t1 === 8) { break 4; } elseif ($t1 === 9) { break 4; } elseif ($t1 === 10) { break 4; } elseif ($t1 === 11) { break 4; } elseif ($t1 === 12) { break 4; } elseif ($t1 === 13) { break 4; } elseif ($t1 === 14) { break 4; } elseif ($t1 === 15) { break 4; } elseif ($t1 === 16) { break 4; } elseif ($t1 === 17) { break 4; } elseif ($t1 === 18) { break 4; } elseif ($t1 === 19) { break 4; } elseif ($t1 === 20) { break 4; } elseif ($t1 === 21) { break 4; } elseif ($t1 === 22) { break 4; } elseif ($t1 === 23) { break 4; } elseif ($t1 === 24) { break 4; } elseif ($t1 === 25) { break 4; } elseif ($t1 === 26) { break 4; } elseif ($t1 === 27) { break 4; } elseif ($t1 === 28) { break 4; } elseif ($t1 === 29) { break 4; } elseif ($t1 === 30) { break 4; } elseif ($t1 === 31) { break 4; } elseif ($t1 === 32) { break 4; } elseif ($t1 === 33) { break 4; } elseif ($t1 === 34) { break 4; } elseif ($t1 === 35) { break 4; } elseif ($t1 === 36) { break 4; } elseif ($t1 === 37) { break 4; } elseif ($t1 === 38) { break 4; } elseif ($t1 === 39) { break 4; } elseif ($t1 === 40) { break 1; } elseif ($t1 === 41) { break 1; } elseif ($t1 === 42) { break 1; } elseif ($t1 === 43) { break 1; } elseif ($t1 === 44) { break 1; } elseif ($t1 === 45) { break 1; } elseif ($t1 === 46) { break 1; } elseif ($t1 === 47) { break 1; } elseif ($t1 === 48) { break 4; } elseif ($t1 === 49) { break 4; } elseif ($t1 === 50) { break 4; } elseif ($t1 === 51) { break 1; } elseif ($t1 === 52) { break 1; } elseif ($t1 === 53) { break 1; } elseif ($t1 === 54) { break 1; } elseif ($t1 === 55) { break 1; } elseif ($t1 === 56) { break 1; } elseif ($t1 === 57) { break 1; } elseif ($t1 === 58) { break 1; } elseif ($t1 === 59) { break 1; } elseif ($t1 === 60) { break 1; } elseif ($t1 === 61) { break 1; } elseif ($t1 === 62) { break 1; } elseif ($t1 === 63) { break 1; } elseif ($t1 === 64) { break 2; } elseif ($t1 === 65) { break 3; } else { break 4; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0; $t4 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + 1) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
return;
} while (false);
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l0; $t7 = ((unpack('V', $__astroCompiler_M, $t5)[1]) + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
return;
} while (false);
$t8 = C5552::f5552($l1);
C5404::f5404($l0, $t8);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
