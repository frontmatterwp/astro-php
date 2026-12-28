<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11854 {
public static function f11854($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$l3 = $l2 & 2097152;
$t1 = $l0; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('e', $__astroCompiler_M, $t1)[1];
do {
$t2 = $l2 & 268435456;
if ($t2) { break 1; }
$t3 = C11762::f11762($l1, $l4, (int)(($l3 !== 0)), 0);
$s0 = $t3;
return $s0;
} while (false);
$t4 = $l1 + 14; if ($t4 < 0 || $t4 + 2 > $__astroCompiler_N) __oob($t4);
$t5 = C11758::f11758($l1, $l4, (int)(($l3 !== 0)), (ord($__astroCompiler_M[$t4]) | (ord($__astroCompiler_M[$t4 + 1]) << 8)));
return $t5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
