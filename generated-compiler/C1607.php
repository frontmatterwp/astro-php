<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1607 {
public static function f1607($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 848; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 844; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 1);
if ($t3) { break 1; }
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) !== 37);
if ($t5) { break 1; }
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C2963::f2963(($l0 + 720) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t6)[1], $l2);
} while (false);
do {
$t7 = $l0 + 476; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) === 4294967295);
if ($t8) { break 1; }
C3249::f3249(($l0 + 476) & 0xFFFFFFFF, $l1, $l2);
} while (false);
C3250::f3250(($l0 + 456) & 0xFFFFFFFF, $l1, $l2);
C3251::f3251(($l0 + 968) & 0xFFFFFFFF, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
