<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6560 {
public static function f6560($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('P', $__astroCompiler_M, $t0)[1];
C6856::f6856(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, $l2);
$t1 = $l0 + 24; $t2 = 4294967295; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l3; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
$t5 = $l1 + 28; if ($t5 < 0 || $t5 + 2 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 28; $t7 = (ord($__astroCompiler_M[$t5]) | (ord($__astroCompiler_M[$t5 + 1]) << 8)); if ($t6 < 0 || $t6 + 2 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
