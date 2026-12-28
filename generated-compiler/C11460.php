<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11460 {
public static function f11460($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
$t4 = ($l2 === 255);
if ($t4) { break 1; }
C11463::f11463($l2, $l3);
} while (false);
C11455::f11455($l3);
C11462::f11462($l0, $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
