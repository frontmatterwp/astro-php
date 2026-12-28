<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10362 {
public static function f10362($l0, $l1) {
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
$t5 = $l0 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t5)[1]) !== (unpack('V', $__astroCompiler_M, $t6)[1]));
if ($t7) { break 2; }
$l4 = 0;
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l2 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ($l2 !== (unpack('V', $__astroCompiler_M, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l0 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l1 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = C11105::f11105(unpack('V', $__astroCompiler_M, $t11)[1], unpack('V', $__astroCompiler_M, $t12)[1], $l2);
$l4 = $t13;
} while (false);
$s0 = $l4;
return $s0;
} while (false);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
