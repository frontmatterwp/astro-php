<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9028 {
public static function f9028($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$t0 = $l0 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
$t1 = $l0 + 5; $t2 = 255; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l0 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
$t4 = ($l1 === 255);
if ($t4) { break 1; }
C11463::f11463($l1, $l0);
} while (false);
C11455::f11455($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
