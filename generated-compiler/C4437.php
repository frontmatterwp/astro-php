<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4437 {
public static function f4437($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = 0;
do {
do {
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('P', $__astroCompiler_M, $t0)[1];
$l2 = (($l3 & 0xFFFFFFFF)) & 255;
$t1 = ($l2 + 4294967189) & 0xFFFFFFFF;
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 2; } elseif ($t1 === 5) { break 4; } else { break 1; }
} while (false);
$t2 = ((($l2 + 4294967134) & 0xFFFFFFFF) < 2);
if ($t2) { break 2; }
$t3 = ($l2 === 123);
if ($t3) { break 3; }
$t4 = ($l2 === 130);
if ($t4) { break 3; }
} while (false);
$l1 = 1;
$t5 = (((int)((($l3 & 256) === 0))) === 0);
if ($t5) { break 2; }
$t6 = C4391::f4391($l0);
$t7 = $t6;
if ($t7) { break 2; }
$t8 = C4420::f4420($l0);
$s0 = $t8 ^ 1;
return $s0;
} while (false);
$l1 = 1;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
