<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11839 {
public static function f11839($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 0);
if ($t4) { break 1; }
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (__indirect(unpack('V', $__astroCompiler_M, $t5)[1], 'I32,I32,I32->I32'))($l3, 1279797, 4);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t8 = $l0; $t9 = (int)(($l1 === 10)); if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
$t10 = $l2 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = (__indirect(unpack('V', $__astroCompiler_M, $t10)[1], 'I32,I32->I32'))($l3, $l1);
return $t11;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
