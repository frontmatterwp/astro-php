<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4031 {
public static function f4031($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
$t0 = C3601::f3601($l0, 134);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = C4015::f4015($l0);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = $l0 + 548; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C7109::f7109(($l1 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t4)[1]);
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = C4032::f4032(unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1]);
C3536::f3536($l0, $t7);
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
