<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4877 {
public static function f4877($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ($l3 !== (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
do {
do {
do {
$t3 = $l3;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 3; } else { break 1; }
} while (false);
$t4 = $l0 + 1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 1; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$s0 = (int)(((ord($__astroCompiler_M[$t4])) === (ord($__astroCompiler_M[$t5]))));
return $s0;
} while (false);
$t6 = $l0 + 1; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 1; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$s0 = (int)(((ord($__astroCompiler_M[$t6])) === (ord($__astroCompiler_M[$t7]))));
return $s0;
} while (false);
$t8 = $l0 + 1; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = $l1 + 1; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l2 = (int)(((ord($__astroCompiler_M[$t8])) === (ord($__astroCompiler_M[$t9]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
