<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6601 {
public static function f6601($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
do {
do {
do {
$t1 = $l0 + 16; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) === 255);
if ($t2) { break 1; }
$l3 = 0;
$t3 = (($l2 & 255) === 255);
if ($t3) { break 3; }
$t4 = C6603::f6603(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t5 = $t4;
if ($t5) { break 2; }
break 3;
} while (false);
$l3 = 0;
$t6 = (($l2 & 255) !== 255);
if ($t6) { break 2; }
} while (false);
$t7 = C6459::f6459(($l0 + 32) & 0xFFFFFFFF, ($l1 + 32) & 0xFFFFFFFF);
$l3 = $t7;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
