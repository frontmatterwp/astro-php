<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C779 {
public static function f779($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
C772::f772($l0, ($l1 + 8) & 0xFFFFFFFF);
$l0 = ($l0 + 144) & 0xFFFFFFFF;
$t0 = $l1 + 44; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
C11382::f11382($l0, ($l2) ? 1083850 : 1083849, ($l2) ? 2 : 1);
$t1 = $l1 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l1 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C11382::f11382($l0, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
