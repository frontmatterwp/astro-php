<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10342 {
public static function f10342($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 4; }
} while (false);
$t2 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l2 = (int)(((ord($__astroCompiler_M[$t2])) === 0));
break 3;
} while (false);
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l2 = (int)(((ord($__astroCompiler_M[$t3])) === 1));
break 2;
} while (false);
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l2 = (int)(((ord($__astroCompiler_M[$t4])) === 2));
} while (false);
return $l2 ^ 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
