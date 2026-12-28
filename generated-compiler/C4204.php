<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4204 {
public static function f4204($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$l2 = 0;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$t1 = (((((unpack('P', $__astroCompiler_M, $t0)[1]) & 0xFFFFFFFF)) & 255) !== 99);
if ($t1) { break 1; }
$t2 = $l0 + 288; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('P', $__astroCompiler_M, $t2)[1];
C4389::f4389(($l1 + 8) & 0xFFFFFFFF, $l0);
$t3 = $l0 + 544; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 548; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = C2779::f2779(unpack('V', $__astroCompiler_M, $t3)[1], ($l3 & 0xFFFFFFFF), unpack('V', $__astroCompiler_M, $t4)[1], ord($__astroCompiler_M[$t5]), unpack('V', $__astroCompiler_M, $t6)[1]);
$l2 = $t7;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
