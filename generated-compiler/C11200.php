<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11200 {
public static function f11200($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 52; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t1])) !== (ord($__astroCompiler_M[$t3])));
if ($t4) { break 1; }
$t5 = C10244::f10244($l0, $l1);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = C10931::f10931(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = C10949::f10949(($l0 + 40) & 0xFFFFFFFF, ($l1 + 40) & 0xFFFFFFFF);
$l2 = $t9;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
