<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11538 {
public static function f11538($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = (($l0 + 12) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l1 === 0);
if ($t2) { break 1; }
$t3 = (($l0 + 16) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C70::f70(unpack('V', $__astroCompiler_M, $t3)[1], $l1, 1);
} while (false);
do {
$t4 = ($l0 === 4294967295);
if ($t4) { break 1; }
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l0 + 4; $t7 = ($l1 + 4294967295) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = ($l1 !== 1);
if ($t8) { break 1; }
C70::f70($l0, 24, 4);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
