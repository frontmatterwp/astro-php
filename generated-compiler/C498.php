<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C498 {
public static function f498($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$t1 = $l2 + 4; $t2 = unpack('P', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
do {
$t3 = C662::f662(($l2 + 4) & 0xFFFFFFFF, 1088168);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = $l0 + 96; $t6 = 1; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
} while (false);
C968::f968(($l2 + 4) & 0xFFFFFFFF, $l1);
$t7 = C835::f835(($l0 + 80) & 0xFFFFFFFF, ($l2 + 4) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
