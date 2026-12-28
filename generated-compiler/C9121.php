<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9121 {
public static function f9121($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ((int)(($l2 !== 4294967295))) ^ ((int)(($l3 !== 4294967295)));
if ($t2) { break 1; }
$l4 = 1;
do {
$t3 = ($l2 === 4294967295);
if ($t3) { break 1; }
$t4 = ($l3 === 4294967295);
if ($t4) { break 1; }
$t5 = C10947::f10947($l0, $l1);
$t6 = ($t5 === 0);
if ($t6) { break 2; }
$l4 = 0;
$t7 = $l0 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l2 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l1 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ($l2 !== (unpack('V', $__astroCompiler_M, $t8)[1]));
if ($t9) { break 1; }
$t10 = $l0 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 16; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = C11128::f11128(unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t11)[1], $l2);
$l4 = $t12;
} while (false);
$s0 = $l4;
return $s0;
} while (false);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
