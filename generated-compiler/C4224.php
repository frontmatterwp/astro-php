<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4224 {
public static function f4224($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = C4225::f4225($l1, $l2, $l4, $l5);
$l5 = $t0;
do {
$t1 = (($l3 & 255) === 0);
if ($t1) { break 1; }
$t2 = $l5; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l5 + 84; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (unpack('V', $__astroCompiler_M, $t3)[1]); if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C4226::f4226(unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t4)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t5);
} while (false);
$t6 = $l0 + 4; $t7 = $l5; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = 34; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
