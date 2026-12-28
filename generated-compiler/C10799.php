<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10799 {
public static function f10799($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + (unpack('V', $__astroCompiler_M, $t1)[1])) & 0xFFFFFFFF;
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = (((($l3 < 89478485)) ? $l3 : 89478485) - (unpack('V', $__astroCompiler_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = ($l3 <= $l1);
if ($t3) { break 1; }
C10778::f10778(($l2 + 8) & 0xFFFFFFFF, $l0, $l3);
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) === 4294967295);
if ($t5) { break 2; }
} while (false);
C10777::f10777($l0, $l1);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
