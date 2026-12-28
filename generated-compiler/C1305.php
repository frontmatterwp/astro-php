<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1305 {
public static function f1305($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
$t0 = $l0 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t2 = C1464::f1464($l0);
$l1 = $t2;
$t3 = $l0 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 24; $t5 = ((unpack('V', $__astroCompiler_M, $t3)[1]) + 4294967295) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
