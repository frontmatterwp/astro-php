<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3638 {
public static function f3638($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
C3604::f3604($l0);
do {
do {
do {
$l2 = ($l1 + 4294967255) & 0xFFFFFFFF;
$t1 = ($l2 > 5);
if ($t1) { break 1; }
$t2 = ((1 << ($l2 & 31)) & 0xFFFFFFFF) & 41;
if ($t2) { break 2; }
} while (false);
do {
$t3 = ($l1 === 10);
if ($t3) { break 1; }
$t4 = ($l1 === 87);
if ($t4) { break 2; }
$l1 = 0;
$t5 = C4566::f4566($l0);
$t6 = ($t5 === 0);
if ($t6) { break 3; }
$t7 = $l0 + 297; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$s0 = (int)((((ord($__astroCompiler_M[$t7])) & 1) === 0));
return $s0;
} while (false);
$t8 = $l0 + 296; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$s0 = (int)(((ord($__astroCompiler_M[$t8])) === 17));
return $s0;
} while (false);
$t9 = C4566::f4566($l0);
$l1 = $t9;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
