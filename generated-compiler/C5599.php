<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5599 {
public static function f5599($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 25);
if ($t1) { break 1; }
C6646::f6646(($l2 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = C5396::f5396(1152696, 5, 1152701, 46);
$t5 = C6882::f6882($t4, 1152747, 31);
$t6 = C6877::f6877($t5, $l3, $l0);
C5648::f5648($l1, $t6);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
