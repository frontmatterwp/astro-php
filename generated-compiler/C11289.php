<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11289 {
public static function f11289($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = ($l3 + 4294967294) & 0xFFFFFFFF;
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = (($l4 > $l3)) ? 0 : $l4;
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$l5 = ($l4 + 4294967294) & 0xFFFFFFFF;
$t3 = ($t2 !== ((($l5 > $l4)) ? 0 : $l5));
if ($t3) { break 1; }
do {
$t4 = ($l3 <= 2);
if ($t4) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t5 = ($l3 !== $l4);
if ($t5) { break 1; }
$l2 = 1;
$t6 = $l3;
if ($t6) { break 1; }
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l2 = (int)(((unpack('g', $__astroCompiler_M, $t7)[1]) == (unpack('g', $__astroCompiler_M, $t8)[1])));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
