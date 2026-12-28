<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3588 {
public static function f3588($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = ($l2 !== 102);
if ($t1) { break 1; }
$t2 = C4057::f4057($l1);
$l1 = $t2;
break 2;
} while (false);
$t3 = C4320::f4320($l1);
$l1 = $t3;
} while (false);
$t4 = $l0 + 4; $t5 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = (int)(($l2 === 102)); if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
