<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3057 {
public static function f3057($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 352; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C1069::f1069(($l1 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t2)[1], $l2);
$t3 = $l1 + 28; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l0 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 352; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C2471::f2471(($l1 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t4)[1], 0, 0);
$t5 = $l1 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C1394::f1394(($l1 + 8) & 0xFFFFFFFF, $l3, 0, 0, 0, $l0, 27, unpack('V', $__astroCompiler_M, $t5)[1]);
$t6 = $l1 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l0 = unpack('V', $__astroCompiler_M, $t6)[1];
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
