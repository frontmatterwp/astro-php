<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11141 {
public static function f11141($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$l3 = (($l2 > 50)) ? (($l2 + 4294967245) & 0xFFFFFFFF) : 2;
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l3 === ((($l2 > 50)) ? (($l2 + 4294967245) & 0xFFFFFFFF) : 2));
if ($t2) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 1;
do {
do {
$t3 = $l3;
if ($t3 === 0) { break 3; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 1; } else { break 3; }
} while (false);
$t4 = C10103::f10103($l0, $l1);
$s0 = $t4;
return $s0;
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$s0 = (int)(((unpack('g', $__astroCompiler_M, $t5)[1]) == (unpack('g', $__astroCompiler_M, $t6)[1])));
return $s0;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
