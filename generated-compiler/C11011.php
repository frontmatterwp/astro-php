<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11011 {
public static function f11011($l0, $l1) {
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
$l4 = ($l3 + 4294967293) & 0xFFFFFFFF;
$l5 = (($l4 > $l3)) ? 0 : $l4;
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$l4 = ($l3 + 4294967293) & 0xFFFFFFFF;
$t2 = ($l5 !== ((($l4 > $l3)) ? 0 : $l4));
if ($t2) { break 1; }
do {
do {
do {
$t3 = $l5;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 3; } else { break 1; }
} while (false);
$t4 = C11112::f11112($l0, $l1);
$s0 = $t4;
return $s0;
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$s0 = (int)(((unpack('g', $__astroCompiler_M, $t5)[1]) == (unpack('g', $__astroCompiler_M, $t6)[1])));
return $s0;
} while (false);
$t7 = C11249::f11249(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$l2 = $t7;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
