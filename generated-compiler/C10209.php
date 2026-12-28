<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10209 {
public static function f10209($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ($l2 === (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 1;
do {
do {
$t3 = ($l2 + 4294967293) & 0xFFFFFFFF;
if ($t3 === 0) { break 2; } elseif ($t3 === 1) { break 1; } else { break 3; }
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
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
