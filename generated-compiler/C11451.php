<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11451 {
public static function f11451($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((((unpack('V', $__astroCompiler_M, $t0)[1]) + $l1) & 0xFFFFFFFF) >= (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = C11452::f11452($l0, $l1);
$l0 = $t3 & 255;
$t4 = ($l0 > 13);
if ($t4) { break 1; }
$l2 = 13312 >> ($l0 & 31);
} while (false);
return $l2 & 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
