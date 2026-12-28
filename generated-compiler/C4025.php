<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4025 {
public static function f4025($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l4 = ((unpack('P', $__astroCompiler_M, $t0)[1]) & 0xFFFFFFFF);
$t1 = (($l4 & 255) === 99);
if ($t1) { break 1; }
C3562::f3562(($l3 + 8) & 0xFFFFFFFF, $l4);
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l3 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 288; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('P', $__astroCompiler_M, $t4)[1];
$t5 = C4026::f4026(unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1], ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF), $l1, $l2);
C3536::f3536($l0, $t5);
} while (false);
C3604::f3604($l0);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
