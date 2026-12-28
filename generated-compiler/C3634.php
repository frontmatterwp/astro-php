<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3634 {
public static function f3634($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
C3604::f3604($l0);
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
$t1 = ($l1 === 102);
if ($t1) { break 1; }
$t2 = ($l1 === 108);
if ($t2) { break 1; }
do {
do {
do {
$t3 = C4207::f4207($l1);
$t4 = $t3;
if ($t4) { break 1; }
$l2 = 0;
$t5 = C4097::f4097($l1);
$t6 = $t5;
if ($t6) { break 2; }
break 5;
} while (false);
C3604::f3604($l0);
$t7 = $l0 + 296; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l1 = ord($__astroCompiler_M[$t7]);
$t8 = C4097::f4097($l1);
$t9 = ($t8 === 0);
if ($t9) { break 2; }
break 3;
} while (false);
C3604::f3604($l0);
$t10 = $l0 + 296; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l1 = ord($__astroCompiler_M[$t10]);
} while (false);
$t11 = (((($l1 + 4294967197) & 0xFFFFFFFF) & 255) < 2);
if ($t11) { break 1; }
$l2 = 0;
$t12 = (($l1 & 255) !== 126);
if ($t12) { break 2; }
C3604::f3604($l0);
$t13 = $l0 + 296; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l0 = ord($__astroCompiler_M[$t13]);
$t14 = ((($l0 + 4294967197) & 0xFFFFFFFF) < 2);
if ($t14) { break 1; }
$t15 = ($l0 !== 131);
if ($t15) { break 2; }
} while (false);
$s0 = 1;
return $s0;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
