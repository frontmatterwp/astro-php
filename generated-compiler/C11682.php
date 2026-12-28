<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11682 {
public static function f11682($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0;
do {
do {
$l1 = ((unpack('V', pack('g', $l0))[1]) >> (20 & 31)) & 2047;
$t0 = ($l1 < 1067);
if ($t0) { break 1; }
$l2 = 0.0;
$t1 = ($l0 == (-INF));
if ($t1) { break 2; }
do {
$t2 = ($l1 < 2040);
if ($t2) { break 1; }
$s0 = __f32($l0 + $l0);
return $s0;
} while (false);
do {
$t3 = (((int)(($l0 > (88.72283172607422)))) === 0);
if ($t3) { break 1; }
$t4 = C11680::f11680(0);
$s0 = $t4;
return $s0;
} while (false);
$t5 = (((int)(($l0 < (-103.97207641601562)))) === 0);
if ($t5) { break 1; }
$t6 = C11681::f11681(0);
$s0 = $t6;
return $s0;
} while (false);
$t7 = 0 + 1244752; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = 0 + 1244744; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l3 = (unpack('e', $__astroCompiler_M, $t8)[1]) * $l0;
$t9 = 0 + 1244736; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('e', $__astroCompiler_M, $t9)[1];
$l5 = $l3 + $l4;
$l3 = $l3 - ($l5 - $l4);
$t10 = 0 + 1244760; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = 0 + 1244768; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('q', pack('e', $l5))[1];
$t12 = ((((($l6 & 0xFFFFFFFF)) & 31) << (3 & 31)) & 0xFFFFFFFF) + 1244448; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$l2 = __f32(((((((unpack('e', $__astroCompiler_M, $t7)[1]) * $l3) + (unpack('e', $__astroCompiler_M, $t10)[1])) * ($l3 * $l3)) + (((unpack('e', $__astroCompiler_M, $t11)[1]) * $l3) + (1.0))) * (unpack('e', pack('q', (__add64(($l6 << (47 & 63)), (unpack('P', $__astroCompiler_M, $t12)[1])))))[1])));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
