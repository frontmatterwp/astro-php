<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4831 {
public static function f4831($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1 + 168; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 164; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = (int)(($l2 !== 0));
$l2 = ((((unpack('V', $__astroCompiler_M, $t1)[1]) + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l1 = $t2 & ((int)(($l2 !== 0)));
$t3 = ($l1 !== 1);
if ($t3) { break 1; }
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l3 = ord($__astroCompiler_M[$t4]);
} while (false);
$t5 = $l0 + 1; $t6 = $l3; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
$t7 = $l0; $t8 = $l1; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
