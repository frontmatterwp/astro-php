<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6737 {
public static function f6737($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l2 = ($l0 + 4) & 0xFFFFFFFF;
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
do {
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) !== 1);
if ($t2) { break 1; }
$t3 = $l3 & 1;
if ($t3) { break 2; }
break 3;
} while (false);
$t4 = $l3 & 1;
if ($t4) { break 2; }
$t5 = C6351::f6351($l2, ($l1 + 4) & 0xFFFFFFFF);
$s0 = $t5;
return $s0;
} while (false);
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C6739::f6739(unpack('V', $__astroCompiler_M, $t6)[1], unpack('V', $__astroCompiler_M, $t7)[1]);
$s0 = $t8;
return $s0;
} while (false);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
