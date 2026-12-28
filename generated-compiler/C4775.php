<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4775 {
public static function f4775($l0, $l1, $l2) {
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
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } else { break 1; }
} while (false);
C4926::f4926($l3, $l1, $l2);
C4749::f4749($l1);
return;
} while (false);
C4927::f4927($l3, $l1, $l2);
C4749::f4749($l1);
return;
} while (false);
C4928::f4928($l3, $l1, $l2);
break 3;
} while (false);
C4929::f4929($l3, $l1, $l2);
break 2;
} while (false);
C4930::f4930($l3, $l1, $l2);
} while (false);
C4880::f4880($l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
