<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5436 {
public static function f5436($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ord($__astroCompiler_M[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } else { break 1; }
} while (false);
C5506::f5506($l0, $l2);
return;
} while (false);
C5507::f5507($l0, $l2);
return;
} while (false);
C5508::f5508($l0, $l2);
return;
} while (false);
C5509::f5509($l0, $l2);
return;
} while (false);
C5510::f5510($l0, $l2);
return;
} while (false);
C5528::f5528($l0, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
