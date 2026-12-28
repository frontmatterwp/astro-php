<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3858 {
public static function f3858($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$t0 = C3776::f3776($l0);
$l1 = 117;
do {
$t1 = $l0 + 56; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ($l2 === (unpack('V', $__astroCompiler_M, $t2)[1]));
if ($t3) { break 1; }
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) !== 61);
if ($t5) { break 1; }
$t6 = $l0 + 56; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l1 = 118;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
