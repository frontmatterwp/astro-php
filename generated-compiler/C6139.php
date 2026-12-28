<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6139 {
public static function f6139($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l1 = 0;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 2; } elseif ($t1 === 4) { break 3; } else { break 3; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$s0 = unpack('V', $__astroCompiler_M, $t2)[1];
return $s0;
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C6138::f6138(((unpack('V', $__astroCompiler_M, $t3)[1]) + 8) & 0xFFFFFFFF);
$l1 = $t4;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
