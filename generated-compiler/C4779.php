<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4779 {
public static function f4779($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l2 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l0 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l0; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
C4780::f4780(($l2 + 8) & 0xFFFFFFFF, $l1, ord($__astroCompiler_M[$t4]));
C4748::f4748($l1);
$t5 = $l2 + 28; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l3 = ord($__astroCompiler_M[$t5]);
$t6 = (($l3 << (2 & 31)) & 0xFFFFFFFF) + 1142316; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l3 + 1142300; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t6)[1], ord($__astroCompiler_M[$t7]));
C4748::f4748($l1);
$t8 = $l0; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
C4759::f4759(($l2 + 16) & 0xFFFFFFFF, $l1, 1, ord($__astroCompiler_M[$t8]));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
