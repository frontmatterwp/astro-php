<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2505 {
public static function f2505($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = $l0 + 28; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = C2496::f2496(($l0 + 8) & 0xFFFFFFFF, $l1);
$l3 = $t1 & 255;
do {
do {
$t2 = ($l2 === 2);
if ($t2) { break 1; }
$l2 = 7;
$t3 = C5959::f5959($l3);
$t4 = $t3;
if ($t4) { break 2; }
$t5 = C2496::f2496(($l0 + 16) & 0xFFFFFFFF, $l1);
$l2 = (($l3 === ($t5 & 255))) ? $l3 : 7;
break 2;
} while (false);
$l2 = $l3;
$t6 = ($l3 >= 2);
if ($t6) { break 1; }
$t7 = C2496::f2496(($l0 + 16) & 0xFFFFFFFF, $l1);
$s0 = $t7 & 255;
return $s0;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
