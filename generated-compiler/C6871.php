<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6871 {
public static function f6871($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = C11418::f11418($l0);
$t1 = $l3 + 12; $t2 = $t0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
C6913::f6913($l1, $l2, ($l3 + 12) & 0xFFFFFFFF);
$t3 = $l3 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l0 = unpack('V', $__astroCompiler_M, $t3)[1];
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return ($l0 ^ (__rotl32($l0, 15)));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
