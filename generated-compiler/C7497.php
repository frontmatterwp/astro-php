<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7497 {
public static function f7497($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C244::f244(($l2 + 8) & 0xFFFFFFFF, $l0);
C244::f244($l2, $l1);
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l2 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C716::f716(unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1]);
$l0 = $t4;
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
