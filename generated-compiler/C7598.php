<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7598 {
public static function f7598($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l2 = 254;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = ($l3 + 4294967248) & 0xFFFFFFFF;
$t1 = (($l4 > $l3)) ? 0 : $l4;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) >= 49);
if ($t3) { break 2; }
$t4 = C11241::f11241($l0, $l1);
$l2 = $t4;
break 2;
} while (false);
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) !== 49);
if ($t6) { break 1; }
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('g', $__astroCompiler_M, $t7)[1];
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l6 = unpack('g', $__astroCompiler_M, $t8)[1];
$l0 = (int)(($l5 >= $l6));
$s0 = (($l5 <= $l6)) ? (($l0) ? 0 : 4294967295) : (($l0) ? 1 : 4294967294);
return $s0;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
