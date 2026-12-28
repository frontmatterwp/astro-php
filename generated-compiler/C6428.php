<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6428 {
public static function f6428($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ($l3 !== (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
do {
do {
do {
$t3 = $l3;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 3; } else { break 1; }
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = C6433::f6433(unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
$s0 = $t6;
return $s0;
} while (false);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C6289::f6289(((unpack('V', $__astroCompiler_M, $t7)[1]) + 16) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t8)[1]) + 16) & 0xFFFFFFFF);
$s0 = $t9;
return $s0;
} while (false);
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = C6289::f6289(((unpack('V', $__astroCompiler_M, $t10)[1]) + 16) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t11)[1]) + 16) & 0xFFFFFFFF);
$l2 = $t12;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
