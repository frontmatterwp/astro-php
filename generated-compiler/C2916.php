<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2916 {
public static function f2916($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 16);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + 8) & 0xFFFFFFFF;
break 2;
} while (false);
$t3 = C2041::f2041($l0);
$l0 = $t3;
} while (false);
C2909::f2909($l0, $l1, $l2, $l3);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
