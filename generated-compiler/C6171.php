<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6171 {
public static function f6171($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l1 = 40;
$l2 = 0;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 1; } elseif ($t1 === 3) { break 1; } elseif ($t1 === 4) { break 3; } else { break 3; }
} while (false);
$l1 = 48;
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (((unpack('V', $__astroCompiler_M, $t2)[1]) + $l1) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l2 = ord($__astroCompiler_M[$t3]);
} while (false);
return $l2 & 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
