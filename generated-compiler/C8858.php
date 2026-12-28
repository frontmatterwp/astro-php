<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8858 {
public static function f8858($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = C8735::f8735(($l1 + 4) & 0xFFFFFFFF, $l2);
$t3 = $l0; $t4 = 4294967294; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
return;
} while (false);
C8874::f8874($l0, $l2, 1206194, 4);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
