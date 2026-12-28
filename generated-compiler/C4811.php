<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4811 {
public static function f4811($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]); if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('P', $__astroCompiler_M, $t1)[1]) < 0);
if ($t2) { break 1; }
C4754::f4754($l1);
break 2;
} while (false);
C4762::f4762($l1, 1, 1);
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 45);
} while (false);
$l0 = ($l1 + 160) & 0xFFFFFFFF;
do {
$t3 = $l1 + 217; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ord($__astroCompiler_M[$t3]);
if ($t4) { break 1; }
C5201::f5201($l0, 1139894, 8);
return;
} while (false);
C5201::f5201($l0, 1139902, 3);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
