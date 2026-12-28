<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2162 {
public static function f2162($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 1; } elseif ($t1 === 5) { break 2; } else { break 3; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C2334::f2334($l0, ((unpack('V', $__astroCompiler_M, $t2)[1]) + 24) & 0xFFFFFFFF);
return;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C2091::f2091($l0, ((unpack('V', $__astroCompiler_M, $t3)[1]) + 8) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
