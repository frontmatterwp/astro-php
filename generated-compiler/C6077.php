<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6077 {
public static function f6077($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = C5990::f5990($l1, 1);
$l3 = $t0;
C6014::f6014(($l2 + 4) & 0xFFFFFFFF, $l1);
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
C6106::f6106(($l2 + 4) & 0xFFFFFFFF, 1);
} while (false);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l2 + 24; $t4 = unpack('V', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l2 + 16; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
C6059::f6059($l0, ord($__astroCompiler_M[$t8]), ($l2 + 16) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
