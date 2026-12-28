<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2503 {
public static function f2503($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 2;
do {
do {
do {
do {
do {
$t0 = $l0 + 28; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 3; } elseif ($t1 === 5) { break 3; } elseif ($t1 === 6) { break 3; } elseif ($t1 === 7) { break 3; } elseif ($t1 === 8) { break 3; } elseif ($t1 === 9) { break 5; } elseif ($t1 === 10) { break 3; } elseif ($t1 === 11) { break 3; } elseif ($t1 === 12) { break 3; } elseif ($t1 === 13) { break 4; } elseif ($t1 === 14) { break 4; } elseif ($t1 === 15) { break 4; } else { break 1; }
} while (false);
$t2 = C2496::f2496(($l0 + 16) & 0xFFFFFFFF, $l1);
$s0 = $t2 & 255;
return $s0;
} while (false);
$t3 = C2496::f2496(($l0 + 16) & 0xFFFFFFFF, $l1);
$t4 = C5962::f5962($t3 & 255);
$s0 = ($t4) ? 4 : 7;
return $s0;
} while (false);
do {
$t5 = C2496::f2496(($l0 + 16) & 0xFFFFFFFF, $l1);
$l0 = $t5 & 255;
$t6 = C5960::f5960($l0);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$s0 = 3;
return $s0;
} while (false);
$t8 = C5961::f5961($l0);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = C5959::f5959($l0);
$s0 = ($t10) ? 7 : 2;
return $s0;
} while (false);
$l2 = 7;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
