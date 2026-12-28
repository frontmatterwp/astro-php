<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9791 {
public static function f9791($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C11090::f11090(($l3 + 40) & 0xFFFFFFFF, $l1, $l2);
$t0 = $l3 + 40; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
__copy($__astroCompiler_M, ($l3 + 4) & 0xFFFFFFFF, ((($l3 + 40) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
do {
$t1 = ($l2 === 4294967294);
if ($t1) { break 1; }
__copy($__astroCompiler_M, ($l0 + 40) & 0xFFFFFFFF, ((($l3 + 40) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, 64);
} while (false);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l3 + 4) & 0xFFFFFFFF, 36);
$t2 = $l0; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
