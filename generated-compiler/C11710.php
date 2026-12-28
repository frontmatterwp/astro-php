<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11710 {
public static function f11710($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
do {
$t0 = C11709::f11709($l0);
$l3 = $t0;
$t1 = C11711::f11711($l3);
$l0 = $t1;
$t2 = ($l0 < $l2);
if ($t2) { break 1; }
$l0 = 68;
$t3 = ($l2 === 0);
if ($t3) { break 2; }
do {
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t4 = ($l2 === 0);
if ($t4) { break 1; }
__copy($__astroCompiler_M, $l1, $l3, $l2);
} while (false);
$t5 = (($l1 + $l2) & 0xFFFFFFFF); $t6 = 0; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
$s0 = 68;
return $s0;
} while (false);
do {
$l2 = ($l0 + 1) & 0xFFFFFFFF;
$t7 = ($l2 === 0);
if ($t7) { break 1; }
__copy($__astroCompiler_M, $l1, $l3, $l2);
} while (false);
$l0 = 0;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
