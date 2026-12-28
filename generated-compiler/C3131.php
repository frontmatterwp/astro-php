<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3131 {
public static function f3131($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
do {
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + (unpack('V', $__astroCompiler_M, $t1)[1])) & 0xFFFFFFFF;
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = (((($l2 < 89478485)) ? $l2 : 89478485) - (unpack('V', $__astroCompiler_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = ($l2 <= 1);
if ($t3) { break 1; }
C3120::f3120(($l1 + 8) & 0xFFFFFFFF, $l0, $l2);
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) === 4294967295);
if ($t5) { break 2; }
} while (false);
C3119::f3119($l0, 1);
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
