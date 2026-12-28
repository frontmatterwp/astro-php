<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3553 {
public static function f3553($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l5 = ((unpack('P', $__astroCompiler_M, $t0)[1]) & 0xFFFFFFFF);
$t1 = (($l1 & 255) === ($l5 & 255));
if ($t1) { break 1; }
C3562::f3562(($l4 + 8) & 0xFFFFFFFF, $l1);
C3562::f3562($l4, $l5);
$t2 = $l4 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l4 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l4 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 288; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('P', $__astroCompiler_M, $t6)[1];
$t7 = C4003::f4003(unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1], ($l6 & 0xFFFFFFFF), ((__shru64($l6, 32)) & 0xFFFFFFFF), $l2, $l3);
C3536::f3536($l0, $t7);
} while (false);
C3564::f3564($l0, $l1);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
