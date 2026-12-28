<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3481 {
public static function f3481($l0, $l1) {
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
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = $l2;
if ($t1 === 0) { break 9; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } else { break 1; }
} while (false);
$t2 = ($l2 + 4294967248) & 0xFFFFFFFF;
if ($t2 === 0) { break 5; } elseif ($t2 === 1) { break 6; } elseif ($t2 === 2) { break 7; } else { break 5; }
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C3483::f3483($l0, unpack('V', $__astroCompiler_M, $t3)[1]);
return;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C3483::f3483($l0, unpack('V', $__astroCompiler_M, $t4)[1]);
return;
} while (false);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C3409::f3409($l0, ((unpack('V', $__astroCompiler_M, $t5)[1]) + 8) & 0xFFFFFFFF);
return;
} while (false);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C3484::f3484($l0, unpack('V', $__astroCompiler_M, $t6)[1]);
return;
} while (false);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C3475::f3475($l0, unpack('V', $__astroCompiler_M, $t7)[1]);
return;
} while (false);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C3409::f3409($l0, ((unpack('V', $__astroCompiler_M, $t8)[1]) + 8) & 0xFFFFFFFF);
return;
} while (false);
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C3409::f3409($l0, ((unpack('V', $__astroCompiler_M, $t9)[1]) + 8) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
