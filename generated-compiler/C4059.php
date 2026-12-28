<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4059 {
public static function f4059($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C3985::f3985($l1, $l0);
$l0 = 0;
do {
$t0 = $l1 + 9; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l2 = ord($__astroCompiler_M[$t2]);
$t3 = ($l2 === 43);
if ($t3) { break 1; }
$t4 = ($l2 === 75);
if ($t4) { break 1; }
$t5 = C4060::f4060($l2);
$l0 = $t5;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
