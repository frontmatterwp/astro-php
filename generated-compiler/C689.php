<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C689 {
public static function f689($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l4 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C11448::f11448(($l4 + 12) & 0xFFFFFFFF, $l1, $l2);
$t0 = $l4 + 108; $t1 = 65280; if ($t0 < 0 || $t0 + 2 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255);
$t2 = $l4 + 104; $t3 = ($l4 + 12) & 0xFFFFFFFF; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
C11290::f11290($l0, ($l4 + 104) & 0xFFFFFFFF, $l3);
C312::f312(($l4 + 12) & 0xFFFFFFFF);
C307::f307($l3);
$__astroCompiler_G0 = ($l4 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
