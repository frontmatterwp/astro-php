<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3948 {
public static function f3948($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1;
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t2 = $l0 + 8; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = (((unpack('V', $__astroCompiler_M, $t4)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
return unpack('V', $__astroCompiler_M, $t5)[1];
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
