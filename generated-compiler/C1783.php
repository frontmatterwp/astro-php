<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1783 {
public static function f1783($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l3 = ($l0 + 852) & 0xFFFFFFFF;
C1803::f1803($l3, $l1, $l2);
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C1640::f1640($l3, unpack('V', $__astroCompiler_M, $t2)[1], $l2);
return;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C1747::f1747($l0, unpack('V', $__astroCompiler_M, $t3)[1], $l2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
