<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11137 {
public static function f11137($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l2 === (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$t3 = ($l2 === 0);
if ($t3) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
return (int)(((unpack('g', $__astroCompiler_M, $t4)[1]) == (unpack('g', $__astroCompiler_M, $t5)[1])));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
