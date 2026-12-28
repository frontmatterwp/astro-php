<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7284 {
public static function f7284($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = (int)(((unpack('V', $__astroCompiler_M, $t0)[1]) > 4));
$l2 = ($l0 + (($l1) ? 4 : 16)) & 0xFFFFFFFF;
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l3;
if ($t2) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t3 = $l2; $t4 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (((($l1) ? (unpack('V', $__astroCompiler_M, $t5)[1]) : $l0) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
return unpack('V', $__astroCompiler_M, $t6)[1];
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
