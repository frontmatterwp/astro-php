<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2252 {
public static function f2252($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) + 4294967232) & 0xFFFFFFFF;
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 4; } elseif ($t1 === 2) { break 1; } elseif ($t1 === 3) { break 2; } elseif ($t1 === 4) { break 3; } elseif ($t1 === 5) { break 4; } else { break 4; }
} while (false);
do {
do {
do {
do {
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ord($__astroCompiler_M[$t3]);
if ($t4 === 0) { break 4; } elseif ($t4 === 1) { break 4; } elseif ($t4 === 2) { break 4; } elseif ($t4 === 3) { break 4; } elseif ($t4 === 4) { break 4; } elseif ($t4 === 5) { break 4; } elseif ($t4 === 6) { break 4; } elseif ($t4 === 7) { break 4; } elseif ($t4 === 8) { break 4; } elseif ($t4 === 9) { break 4; } elseif ($t4 === 10) { break 4; } elseif ($t4 === 11) { break 4; } elseif ($t4 === 12) { break 4; } elseif ($t4 === 13) { break 4; } elseif ($t4 === 14) { break 4; } elseif ($t4 === 15) { break 4; } elseif ($t4 === 16) { break 4; } elseif ($t4 === 17) { break 4; } elseif ($t4 === 18) { break 4; } elseif ($t4 === 19) { break 4; } elseif ($t4 === 20) { break 4; } elseif ($t4 === 21) { break 4; } elseif ($t4 === 22) { break 4; } elseif ($t4 === 23) { break 4; } elseif ($t4 === 24) { break 4; } elseif ($t4 === 25) { break 4; } elseif ($t4 === 26) { break 4; } elseif ($t4 === 27) { break 4; } elseif ($t4 === 28) { break 4; } elseif ($t4 === 29) { break 4; } elseif ($t4 === 30) { break 4; } elseif ($t4 === 31) { break 4; } elseif ($t4 === 32) { break 4; } elseif ($t4 === 33) { break 4; } elseif ($t4 === 34) { break 4; } elseif ($t4 === 35) { break 4; } elseif ($t4 === 36) { break 4; } elseif ($t4 === 37) { break 4; } elseif ($t4 === 38) { break 4; } elseif ($t4 === 39) { break 4; } elseif ($t4 === 40) { break 1; } elseif ($t4 === 41) { break 1; } elseif ($t4 === 42) { break 1; } elseif ($t4 === 43) { break 1; } elseif ($t4 === 44) { break 1; } elseif ($t4 === 45) { break 1; } elseif ($t4 === 46) { break 1; } elseif ($t4 === 47) { break 1; } elseif ($t4 === 48) { break 4; } elseif ($t4 === 49) { break 4; } elseif ($t4 === 50) { break 4; } elseif ($t4 === 51) { break 1; } elseif ($t4 === 52) { break 1; } elseif ($t4 === 53) { break 1; } elseif ($t4 === 54) { break 1; } elseif ($t4 === 55) { break 1; } elseif ($t4 === 56) { break 1; } elseif ($t4 === 57) { break 1; } elseif ($t4 === 58) { break 1; } elseif ($t4 === 59) { break 1; } elseif ($t4 === 60) { break 1; } elseif ($t4 === 61) { break 1; } elseif ($t4 === 62) { break 1; } elseif ($t4 === 63) { break 1; } elseif ($t4 === 64) { break 7; } elseif ($t4 === 65) { break 2; } elseif ($t4 === 66) { break 3; } else { break 4; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C2080::f2080($l0, unpack('V', $__astroCompiler_M, $t5)[1]);
return;
} while (false);
$t6 = $l1 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C2350::f2350($l0, unpack('V', $__astroCompiler_M, $t6)[1]);
return;
} while (false);
$t7 = C2038::f2038(($l1 + 8) & 0xFFFFFFFF);
C2083::f2083($l0, $t7);
return;
} while (false);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) === 31);
if ($t10) { break 2; }
C2251::f2251($l0, ($l1 + 8) & 0xFFFFFFFF);
return;
} while (false);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C2083::f2083($l0, ((unpack('V', $__astroCompiler_M, $t11)[1]) + 8) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
