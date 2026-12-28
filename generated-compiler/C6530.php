<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6530 {
public static function f6530($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$t0 = C6443::f6443(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = $l1 + 44; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l3 = ord($__astroCompiler_M[$t2]);
do {
do {
$t3 = $l0 + 44; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 2);
if ($t4) { break 1; }
$t5 = (($l3 & 255) === 2);
if ($t5) { break 3; }
$t6 = C6782::f6782(($l0 + 44) & 0xFFFFFFFF, ($l1 + 44) & 0xFFFFFFFF);
$t7 = $t6;
if ($t7) { break 2; }
break 3;
} while (false);
$t8 = (($l3 & 255) !== 2);
if ($t8) { break 2; }
} while (false);
$t9 = $l0 + 60; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = $l1 + 60; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t9])) !== (ord($__astroCompiler_M[$t10])));
if ($t11) { break 1; }
$t12 = $l0 + 61; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = $l1 + 61; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l2 = (int)(((ord($__astroCompiler_M[$t12])) === (ord($__astroCompiler_M[$t13]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
