<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7083 {
public static function f7083($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l2; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
C11867::f11867($l4, unpack('P', $__astroCompiler_M, $t0)[1], 0, $l1, 0);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$t2 = $l4 + 8; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l1 = __add64((__mul64($l1, (unpack('P', $__astroCompiler_M, $t1)[1]))), (unpack('P', $__astroCompiler_M, $t2)[1]));
$l5 = ((0 - $l3) & 0xFFFFFFFF);
$t3 = $l0; $t4 = (__shru64($l1, $l5)) & 1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255);
$t5 = $l4; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 1; $t7 = (int)(((($l1 << ($l3 & 63)) | (__shru64((unpack('P', $__astroCompiler_M, $t5)[1]), $l5))) === 0)); if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
