<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4825 {
public static function f4825($l0, $l1) {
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
$l4 = (int)((($l2 | $l3) === 0));
do {
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$l4 = 0;
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l0 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ($l0 !== (unpack('V', $__astroCompiler_M, $t5)[1]));
if ($t6) { break 1; }
$t7 = C906::f906($l2, $l3, $l0);
$l4 = $t7;
} while (false);
return $l4 ^ 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
