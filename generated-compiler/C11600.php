<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11600 {
public static function f11600($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l4 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 8; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l8 = unpack('P', $__astroCompiler_M, $t2)[1];
$l6 = ($l5 - ((((__ltu64($l8, 4294967295)) ? $l8 : 4294967295) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = (($l6 > $l5)) ? 0 : $l6;
$l7 = (($l2 < $l6)) ? $l2 : $l6;
$t3 = ($l7 === 0);
if ($t3) { break 1; }
$t4 = $l4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l9 = $l5;
__copy($__astroCompiler_M, ((unpack('V', $__astroCompiler_M, $t4)[1]) + ((((__ltu64($l8, $l9)) ? $l8 : $l9) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, $l7);
} while (false);
$t5 = $l4 + 8; $t6 = __add64($l8, $l7); if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
do {
$t7 = ($l6 >= $l2);
if ($t7) { break 1; }
$l3 = 0;
$t8 = 0 + 1235424; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l8 = unpack('P', $__astroCompiler_M, $t8)[1];
$t9 = (($l8 & 255) === 255);
if ($t9) { break 1; }
do {
$t10 = $l0; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) !== 3);
if ($t11) { break 1; }
C11860::f11860(($l0 + 4) & 0xFFFFFFFF);
} while (false);
$t12 = $l0; $t13 = $l8; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$l3 = 1;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
