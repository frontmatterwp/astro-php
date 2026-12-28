<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6646 {
public static function f6646($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = ($l1 + 4) & 0xFFFFFFFF;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 3; } elseif ($t1 === 5) { break 3; } elseif ($t1 === 6) { break 3; } elseif ($t1 === 7) { break 3; } elseif ($t1 === 8) { break 3; } elseif ($t1 === 9) { break 3; } elseif ($t1 === 10) { break 3; } elseif ($t1 === 11) { break 3; } elseif ($t1 === 12) { break 3; } elseif ($t1 === 13) { break 3; } elseif ($t1 === 14) { break 3; } elseif ($t1 === 15) { break 3; } elseif ($t1 === 16) { break 3; } elseif ($t1 === 17) { break 3; } elseif ($t1 === 18) { break 3; } elseif ($t1 === 19) { break 3; } elseif ($t1 === 20) { break 3; } elseif ($t1 === 21) { break 3; } elseif ($t1 === 22) { break 3; } elseif ($t1 === 23) { break 3; } elseif ($t1 === 24) { break 3; } elseif ($t1 === 25) { break 3; } elseif ($t1 === 26) { break 3; } elseif ($t1 === 27) { break 3; } elseif ($t1 === 28) { break 3; } elseif ($t1 === 29) { break 3; } elseif ($t1 === 30) { break 3; } elseif ($t1 === 31) { break 3; } elseif ($t1 === 32) { break 3; } elseif ($t1 === 33) { break 3; } elseif ($t1 === 34) { break 3; } elseif ($t1 === 35) { break 3; } elseif ($t1 === 36) { break 3; } elseif ($t1 === 37) { break 3; } elseif ($t1 === 38) { break 3; } elseif ($t1 === 39) { break 3; } elseif ($t1 === 40) { break 1; } elseif ($t1 === 41) { break 1; } elseif ($t1 === 42) { break 1; } elseif ($t1 === 43) { break 1; } elseif ($t1 === 44) { break 1; } elseif ($t1 === 45) { break 1; } elseif ($t1 === 46) { break 1; } elseif ($t1 === 47) { break 1; } elseif ($t1 === 48) { break 3; } elseif ($t1 === 49) { break 3; } elseif ($t1 === 50) { break 3; } elseif ($t1 === 51) { break 1; } elseif ($t1 === 52) { break 1; } elseif ($t1 === 53) { break 1; } elseif ($t1 === 54) { break 1; } elseif ($t1 === 55) { break 1; } elseif ($t1 === 56) { break 1; } elseif ($t1 === 57) { break 1; } elseif ($t1 === 58) { break 1; } elseif ($t1 === 59) { break 1; } elseif ($t1 === 60) { break 1; } elseif ($t1 === 61) { break 1; } elseif ($t1 === 62) { break 1; } elseif ($t1 === 63) { break 1; } elseif ($t1 === 64) { break 2; } else { break 3; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
break 2;
} while (false);
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$l1 = ($l2 + 4) & 0xFFFFFFFF;
} while (false);
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 4; $t5 = unpack('V', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l0; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
