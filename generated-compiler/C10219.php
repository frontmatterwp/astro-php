<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10219 {
public static function f10219($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = (($l3 > 50)) ? (($l3 + 4294967245) & 0xFFFFFFFF) : 1;
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l4 !== ((($l3 > 50)) ? (($l3 + 4294967245) & 0xFFFFFFFF) : 1));
if ($t2) { break 1; }
$l2 = 1;
do {
do {
$t3 = $l4;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 3; } else { break 1; }
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$s0 = (int)(((unpack('g', $__astroCompiler_M, $t4)[1]) == (unpack('g', $__astroCompiler_M, $t5)[1])));
return $s0;
} while (false);
$t6 = C10103::f10103($l0, $l1);
$l2 = $t6;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
