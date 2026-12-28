<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5192 {
public static function f5192($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
do {
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t0 = ($l1 <= $l4);
if ($t0) { break 1; }
$l1 = __mul32((($l1 + ($l2 ^ 4294967295)) & 0xFFFFFFFF), 24);
$t1 = ($l1 === 0);
if ($t1) { break 1; }
__copy($__astroCompiler_M, ($l0 + (__mul32($l4, 24))) & 0xFFFFFFFF, ($l0 + (__mul32($l2, 24))) & 0xFFFFFFFF, $l1);
} while (false);
$l2 = ($l0 + (__mul32($l2, 24))) & 0xFFFFFFFF;
$t2 = $l3 + 16; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$t3 = $l2 + 16; $t4 = unpack('P', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l2 + 8; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l3; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l2; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
