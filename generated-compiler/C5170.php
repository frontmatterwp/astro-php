<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5170 {
public static function f5170($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l5 + 402; if ($t1 < 0 || $t1 + 2 > $__astroCompiler_N) __oob($t1);
$l6 = (ord($__astroCompiler_M[$t1]) | (ord($__astroCompiler_M[$t1 + 1]) << 8));
$l7 = ($l6 + 1) & 0xFFFFFFFF;
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l8 = unpack('V', $__astroCompiler_M, $t2)[1];
C5191::f5191(($l5 + 268) & 0xFFFFFFFF, $l7, $l8, $l1);
C5192::f5192($l5, $l7, $l8, $l2);
$l1 = ($l6 + 2) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
C5190::f5190(($l5 + 408) & 0xFFFFFFFF, $l1, $l8, $l3);
$t3 = $l5 + 402; $t4 = $l7; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255);
C5183::f5183($l0, $l8, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
