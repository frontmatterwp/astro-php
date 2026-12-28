<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3251 {
public static function f3251($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 0);
if ($t1) { break 1; }
do {
$t2 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l3 = ord($__astroCompiler_M[$t2]);
$t3 = ($l3 === 13);
if ($t3) { break 1; }
$t4 = $l3;
if ($t4) { break 2; }
C2939::f2939($l0, $l1, $l2);
return;
} while (false);
C2941::f2941($l0, $l1, $l2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
