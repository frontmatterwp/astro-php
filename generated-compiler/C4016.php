<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4016 {
public static function f4016($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C3562::f3562(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C3562::f3562($l2, unpack('V', $__astroCompiler_M, $t0)[1]);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 288; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('P', $__astroCompiler_M, $t5)[1];
$t6 = C4017::f4017(unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1], ($l3 & 0xFFFFFFFF), ((__shru64($l3, 32)) & 0xFFFFFFFF));
C3536::f3536($l0, $t6);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
