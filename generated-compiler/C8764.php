<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8764 {
public static function f8764($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = ($l3 + 4294967294) & 0xFFFFFFFF;
$t1 = (($l4 > $l3)) ? 0 : $l4;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
C10166::f10166($l0, $l1, $l2);
return;
} while (false);
C8874::f8874($l0, $l2, 1208579, 6);
return;
} while (false);
C8874::f8874($l0, $l2, 1208585, 7);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
