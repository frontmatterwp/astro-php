<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2461 {
public static function f2461($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l1 !== (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$s0 = 255;
return $s0;
} while (false);
$t3 = $l0; $t4 = ($l1 + 8) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
return ord($__astroCompiler_M[$t5]);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
