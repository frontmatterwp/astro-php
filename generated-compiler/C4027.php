<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4027 {
public static function f4027($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 132);
if ($t1) { break 1; }
C4028::f4028($l1, $l0);
$t2 = $l1; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('P', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 296; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l0 + 288; $t7 = $l2; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
