<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5190 {
public static function f5190($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
do {
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t0 = ($l1 <= $l4);
if ($t0) { break 1; }
$l1 = ((($l1 + ($l2 ^ 4294967295)) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
__copy($__astroCompiler_M, ($l0 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l0 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l1);
} while (false);
$t2 = (($l0 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t3 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
