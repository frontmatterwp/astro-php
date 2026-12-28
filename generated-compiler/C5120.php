<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5120 {
public static function f5120($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
C5099::f5099(($l5 + 8) & 0xFFFFFFFF, $l2);
$t1 = $l5 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l5 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l8 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
$t3 = ($l2 === 0);
if ($t3) { break 1; }
__copy($__astroCompiler_M, ($l7 + 8) & 0xFFFFFFFF, $l1, $l2);
} while (false);
C5119::f5119(($l0 + 12) & 0xFFFFFFFF, $l7, $l8);
C5099::f5099($l5, $l4);
$t4 = $l5; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l5 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('V', $__astroCompiler_M, $t5)[1];
do {
$t6 = ($l4 === 0);
if ($t6) { break 1; }
__copy($__astroCompiler_M, ($l2 + 8) & 0xFFFFFFFF, $l3, $l4);
} while (false);
C5119::f5119(($l0 + 24) & 0xFFFFFFFF, $l2, $l7);
$__astroCompiler_G0 = ($l5 + 16) & 0xFFFFFFFF;
return $l6;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
