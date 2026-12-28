<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11709 {
public static function f11709($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
$t0 = 0 + 1281832; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1;
if ($t1) { break 1; }
$l1 = 1281808;
$t2 = 0 + 1281832; $t3 = 1281808; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
} while (false);
$t4 = ((((($l0 > 76)) ? 0 : $l0) << (1 & 31)) & 0xFFFFFFFF) + 1253280; if ($t4 < 0 || $t4 + 2 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C11708::f11708((((ord($__astroCompiler_M[$t4]) | (ord($__astroCompiler_M[$t4 + 1]) << 8))) + 1251720) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t5)[1]);
return $t6;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
