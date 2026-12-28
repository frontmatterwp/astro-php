<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8920 {
public static function f8920($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l3 = 1205796;
$l4 = 3;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } else { break 3; }
} while (false);
$l3 = 1205799;
$l4 = 4;
break 2;
} while (false);
$t2 = C10106::f10106(($l2 + 44) & 0xFFFFFFFF, 225);
$l4 = $t2;
$l3 = ($l4) ? 1205807 : 1205803;
$l4 = ($l4) ? 1 : 4;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C9007::f9007($l0, unpack('g', $__astroCompiler_M, $t3)[1], $l3, $l4, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
