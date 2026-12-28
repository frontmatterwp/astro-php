<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2724 {
public static function f2724($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = 0;
$l4 = 0;
do {
$l5 = ($l1 + 340) & 0xFFFFFFFF;
$t0 = C2725::f2725($l5);
$l6 = ($t0 + 4294967295) & 0xFFFFFFFF;
$t1 = ($l6 <= $l2);
if ($t1) { break 1; }
$t2 = $l1 + 344; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = C2725::f2725($l5);
$l1 = ($l1 + (((($l6 - $l2) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1; if ($t5 < 0 || $t5 + 2 > $__astroCompiler_N) __oob($t5);
$l4 = (ord($__astroCompiler_M[$t5]) | (ord($__astroCompiler_M[$t5 + 1]) << 8));
} while (false);
$t6 = $l0 + 4; $t7 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = $l4; if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
