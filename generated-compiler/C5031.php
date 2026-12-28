<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5031 {
public static function f5031($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$l2 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l2, 1141875, 8);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4887::f4887($l1, ((unpack('V', $__astroCompiler_M, $t2)[1]) + 8) & 0xFFFFFFFF, 0);
C4747::f4747($l2, 41);
return;
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C4933::f4933(unpack('V', $__astroCompiler_M, $t3)[1], $l1, $l0);
return;
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C5048::f5048(unpack('V', $__astroCompiler_M, $t4)[1], $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
