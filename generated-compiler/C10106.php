<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10106 {
public static function f10106($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 7; $t1 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$l1 = 1;
do {
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 2);
if ($t3) { break 1; }
__copy($__astroCompiler_M, ($l2 + 8) & 0xFFFFFFFF, $l0, 72);
$t4 = C10432::f10432(($l2 + 7) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
$l1 = $t4;
} while (false);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
