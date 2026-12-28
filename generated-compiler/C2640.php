<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2640 {
public static function f2640($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 1;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 1; } elseif ($t1 === 3) { break 1; } elseif ($t1 === 4) { break 1; } elseif ($t1 === 5) { break 1; } elseif ($t1 === 6) { break 2; } elseif ($t1 === 7) { break 3; } else { break 4; }
} while (false);
$s0 = 0;
return $s0;
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]) + 28; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$s0 = (int)(((unpack('V', $__astroCompiler_M, $t3)[1]) !== 0));
return $s0;
} while (false);
$l1 = ($l1 + 224) & 0xFFFFFFFF;
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C1091::f1091(unpack('V', $__astroCompiler_M, $t4)[1]);
$t6 = C1092::f1092($l1, $t5);
$t7 = $t6 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l0 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l0 === 0);
if ($t8) { break 1; }
$t9 = C5759::f5759($l1, $l0);
$l2 = $t9;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
