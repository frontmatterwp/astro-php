<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4321 {
public static function f4321($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l5 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
C3552::f3552($l0, 99);
C3583::f3583(($l5 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l0 + 544; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 548; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l5 + 8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = $l5 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C4319::f4319(unpack('V', $__astroCompiler_M, $t0)[1], $l1, unpack('V', $__astroCompiler_M, $t1)[1], 0, $l2, $l3, ord($__astroCompiler_M[$t2]), unpack('V', $__astroCompiler_M, $t3)[1], 0, 0, $l4);
$l0 = $t4;
$__astroCompiler_G0 = ($l5 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
