<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3477 {
public static function f3477($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$l3 = ($l2 + 4294967248) & 0xFFFFFFFF;
$t1 = ($l3 < 3);
if ($t1) { break 1; }
do {
do {
$t2 = $l2;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } else { break 1; }
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C3476::f3476($l0, unpack('V', $__astroCompiler_M, $t3)[1]);
return;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C3409::f3409($l0, ((unpack('V', $__astroCompiler_M, $t4)[1]) + 8) & 0xFFFFFFFF);
return;
} while (false);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
do {
do {
do {
$t6 = $l3;
if ($t6 === 0) { break 1; } elseif ($t6 === 1) { break 2; } elseif ($t6 === 2) { break 3; } else { break 1; }
} while (false);
C3475::f3475($l0, $l1);
return;
} while (false);
C3409::f3409($l0, ($l1 + 8) & 0xFFFFFFFF);
return;
} while (false);
C3409::f3409($l0, ($l1 + 8) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
