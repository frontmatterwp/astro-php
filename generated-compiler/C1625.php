<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1625 {
public static function f1625($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) + 4294967232) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } else { break 1; }
} while (false);
C1764::f1764($l0, $l3, $l2);
return;
} while (false);
C1769::f1769($l0, $l3, $l2);
return;
} while (false);
C1770::f1770($l0, $l3, $l2);
return;
} while (false);
C1771::f1771($l0, $l3, $l2);
return;
} while (false);
C1772::f1772($l0, $l3, $l2);
return;
} while (false);
C1773::f1773($l1, $l3, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
