<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3493 {
public static function f3493($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = $l2;
if ($t1 === 0) { break 13; } elseif ($t1 === 1) { break 4; } elseif ($t1 === 2) { break 5; } elseif ($t1 === 3) { break 6; } elseif ($t1 === 4) { break 7; } elseif ($t1 === 5) { break 2; } elseif ($t1 === 6) { break 2; } elseif ($t1 === 7) { break 2; } elseif ($t1 === 8) { break 11; } elseif ($t1 === 9) { break 12; } elseif ($t1 === 10) { break 2; } elseif ($t1 === 11) { break 2; } elseif ($t1 === 12) { break 2; } elseif ($t1 === 13) { break 2; } elseif ($t1 === 14) { break 2; } elseif ($t1 === 15) { break 2; } elseif ($t1 === 16) { break 3; } else { break 1; }
} while (false);
$t2 = ($l2 + 4294967248) & 0xFFFFFFFF;
if ($t2 === 0) { break 7; } elseif ($t2 === 1) { break 8; } elseif ($t2 === 2) { break 9; } else { break 7; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
C3490::f3490($l0, ($l1 + 8) & 0xFFFFFFFF);
C3409::f3409($l0, ($l1 + 16) & 0xFFFFFFFF);
return;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C3483::f3483($l0, unpack('V', $__astroCompiler_M, $t4)[1]);
return;
} while (false);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C3483::f3483($l0, unpack('V', $__astroCompiler_M, $t5)[1]);
return;
} while (false);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C3409::f3409($l0, ((unpack('V', $__astroCompiler_M, $t6)[1]) + 8) & 0xFFFFFFFF);
return;
} while (false);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C3484::f3484($l0, unpack('V', $__astroCompiler_M, $t7)[1]);
return;
} while (false);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C3475::f3475($l0, unpack('V', $__astroCompiler_M, $t8)[1]);
return;
} while (false);
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C3409::f3409($l0, ((unpack('V', $__astroCompiler_M, $t9)[1]) + 8) & 0xFFFFFFFF);
return;
} while (false);
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C3409::f3409($l0, ((unpack('V', $__astroCompiler_M, $t10)[1]) + 8) & 0xFFFFFFFF);
return;
} while (false);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C3491::f3491($l0, unpack('V', $__astroCompiler_M, $t11)[1]);
return;
} while (false);
$t12 = $l1 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C3492::f3492($l0, unpack('V', $__astroCompiler_M, $t12)[1]);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
