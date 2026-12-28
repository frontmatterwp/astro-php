<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C23 {
public static function f23($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = unpack('V', $__astroCompiler_M, $t1)[1];
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } else { break 3; }
} while (false);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C70::f70(unpack('V', $__astroCompiler_M, $t5)[1], $l1, 1);
break 2;
} while (false);
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) !== 3);
if ($t7) { break 1; }
C11860::f11860(($l0 + 8) & 0xFFFFFFFF);
} while (false);
C70::f70($l0, 20, 4);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
