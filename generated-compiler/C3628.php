<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3628 {
public static function f3628($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
C3604::f3604($l0);
$l1 = 65;
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = ($l2 === 112);
if ($t1) { break 1; }
$t2 = ($l2 === 123);
if ($t2) { break 1; }
C3618::f3618($l0, 65);
$l1 = 25;
$t3 = C3601::f3601($l0, 108);
$t4 = $t3;
if ($t4) { break 1; }
$l2 = 0;
$t5 = $l0 + 296; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = (((((ord($__astroCompiler_M[$t5])) + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t6) { break 2; }
} while (false);
C3604::f3604($l0);
$t7 = $l0 + 296; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l2 = (int)(($l1 === (ord($__astroCompiler_M[$t7]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
