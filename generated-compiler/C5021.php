<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5021 {
public static function f5021($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } else { break 1; }
} while (false);
C4933::f4933($l3, $l1, $l0);
return;
} while (false);
C5021::f5021(($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 46);
C4808::f4808(($l3 + 16) & 0xFFFFFFFF, $l1, $l0);
return;
} while (false);
C4935::f4935($l3, $l1, $l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
