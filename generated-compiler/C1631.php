<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1631 {
public static function f1631($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) === 4294967295);
if ($t2) { break 1; }
$t3 = (($l3 & 255) !== 26);
if ($t3) { break 1; }
C3075::f3075($l0, $l1, $l2);
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l3 = ord($__astroCompiler_M[$t4]);
} while (false);
do {
$t5 = $l0 + 100; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) !== 1);
if ($t6) { break 1; }
$t7 = (($l3 & 255) !== 26);
if ($t7) { break 1; }
C3151::f3151($l0, $l1, $l2);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
