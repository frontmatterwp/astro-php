<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10217 {
public static function f10217($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = (int)(((unpack('V', $__astroCompiler_M, $t0)[1]) !== 4294967294));
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l3 === ((int)(((unpack('V', $__astroCompiler_M, $t1)[1]) === 4294967294))));
if ($t2) { break 1; }
do {
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$t4 = C11093::f11093($l0, $l1);
$s0 = $t4;
return $s0;
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l2 = (int)(((unpack('g', $__astroCompiler_M, $t5)[1]) == (unpack('g', $__astroCompiler_M, $t6)[1])));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
