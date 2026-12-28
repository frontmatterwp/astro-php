<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4315 {
public static function f4315($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C3552::f3552($l0, 22);
$t0 = C3601::f3601($l0, 143);
$l5 = $t0;
C4458::f4458($l4, $l0, $l3, $l2, $l5);
$t1 = $l4 + 44; $t2 = 0; if ($t1 < 0 || $t1 + 2 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255);
$t3 = $l4 + 28; $t4 = 0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = C4459::f4459($l0, $l1, $l4, $l2, $l5, $l3, 0, ($l4 + 28) & 0xFFFFFFFF);
$l0 = $t5;
$__astroCompiler_G0 = ($l4 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
