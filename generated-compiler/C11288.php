<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11288 {
public static function f11288($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$l4 = (int)((($l2 & $l3) === 4294967295));
do {
$t2 = ($l2 === 4294967295);
if ($t2) { break 1; }
$t3 = ($l3 === 4294967295);
if ($t3) { break 1; }
do {
$t4 = ($l2 === $l3);
if ($t4) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l4 = 1;
do {
do {
$t5 = $l2;
if ($t5 === 0) { break 3; } elseif ($t5 === 1) { break 1; } elseif ($t5 === 2) { break 2; } else { break 3; }
} while (false);
$t6 = C7497::f7497(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$s0 = $t6;
return $s0;
} while (false);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = (int)(((unpack('V', $__astroCompiler_M, $t7)[1]) === (unpack('V', $__astroCompiler_M, $t8)[1])));
} while (false);
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
