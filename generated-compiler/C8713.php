<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8713 {
public static function f8713($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ((__s32($l3) > __s32(48))) ? (($l3 + 4294967247) & 0xFFFFFFFF) : 3;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } else { break 1; }
} while (false);
C8874::f8874($l0, $l2, 1209763, 4);
return;
} while (false);
C8874::f8874($l0, $l2, 1209767, 6);
return;
} while (false);
C8874::f8874($l0, $l2, 1209773, 5);
return;
} while (false);
C10136::f10136($l0, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
