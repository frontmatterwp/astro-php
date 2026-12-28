<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5009 {
public static function f5009($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } else { break 1; }
} while (false);
C4770::f4770($l3, $l1, $l0);
return;
} while (false);
C5010::f5010($l3, $l1, $l2);
return;
} while (false);
C5011::f5011($l3, $l1, $l2);
return;
} while (false);
C5012::f5012($l3, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
