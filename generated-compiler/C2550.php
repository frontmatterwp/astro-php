<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2550 {
public static function f2550($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } else { break 1; }
} while (false);
C2480::f2480($l2, $l1);
return;
} while (false);
C2480::f2480($l2, $l1);
return;
} while (false);
C2560::f2560($l2, $l1);
return;
} while (false);
C2481::f2481($l2, $l1);
return;
} while (false);
C2482::f2482($l0, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
