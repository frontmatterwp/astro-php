<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2520 {
public static function f2520($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = ((($l2 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t1) { break 1; }
$t2 = $l2;
if ($t2) { break 2; }
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C2480::f2480(unpack('V', $__astroCompiler_M, $t3)[1], $l1);
return;
} while (false);
$t4 = C2040::f2040($l0);
C2527::f2527($t4, $l1);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
