<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5060 {
public static function f5060($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = ($l3 + 4294967232) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } else { break 1; }
} while (false);
$t2 = $l1 + 168; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l1 + 388; $t4 = unpack('V', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
do {
$t5 = $l3;
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 2; } elseif ($t5 === 3) { break 2; } elseif ($t5 === 4) { break 2; } elseif ($t5 === 5) { break 2; } elseif ($t5 === 6) { break 2; } elseif ($t5 === 7) { break 2; } elseif ($t5 === 8) { break 2; } elseif ($t5 === 9) { break 2; } elseif ($t5 === 10) { break 2; } elseif ($t5 === 11) { break 2; } elseif ($t5 === 12) { break 2; } elseif ($t5 === 13) { break 2; } elseif ($t5 === 14) { break 2; } elseif ($t5 === 15) { break 2; } elseif ($t5 === 16) { break 2; } elseif ($t5 === 17) { break 2; } elseif ($t5 === 18) { break 2; } elseif ($t5 === 19) { break 2; } elseif ($t5 === 20) { break 2; } elseif ($t5 === 21) { break 2; } elseif ($t5 === 22) { break 2; } elseif ($t5 === 23) { break 2; } elseif ($t5 === 24) { break 2; } elseif ($t5 === 25) { break 2; } elseif ($t5 === 26) { break 2; } elseif ($t5 === 27) { break 2; } elseif ($t5 === 28) { break 2; } elseif ($t5 === 29) { break 2; } elseif ($t5 === 30) { break 2; } elseif ($t5 === 31) { break 2; } elseif ($t5 === 32) { break 2; } elseif ($t5 === 33) { break 2; } elseif ($t5 === 34) { break 2; } elseif ($t5 === 35) { break 2; } elseif ($t5 === 36) { break 2; } elseif ($t5 === 37) { break 2; } elseif ($t5 === 38) { break 2; } elseif ($t5 === 39) { break 2; } elseif ($t5 === 40) { break 1; } elseif ($t5 === 41) { break 1; } elseif ($t5 === 42) { break 1; } elseif ($t5 === 43) { break 1; } elseif ($t5 === 44) { break 1; } elseif ($t5 === 45) { break 1; } elseif ($t5 === 46) { break 1; } elseif ($t5 === 47) { break 1; } elseif ($t5 === 48) { break 2; } elseif ($t5 === 49) { break 2; } elseif ($t5 === 50) { break 2; } else { break 1; }
} while (false);
C11809::f11809(1140772);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4759::f4759($l0, $l1, 1, 0);
C4880::f4880($l1);
return;
} while (false);
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C4984::f4984(unpack('V', $__astroCompiler_M, $t6)[1], $l1, $l2);
C4749::f4749($l1);
return;
} while (false);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C4925::f4925(unpack('V', $__astroCompiler_M, $t7)[1], $l1, $l2);
C4749::f4749($l1);
return;
} while (false);
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C4973::f4973(unpack('V', $__astroCompiler_M, $t8)[1], $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
