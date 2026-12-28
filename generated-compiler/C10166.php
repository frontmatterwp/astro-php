<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10166 {
public static function f10166($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
C7489::f7489($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
return;
} while (false);
$t2 = $l2 + 228; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l1 = ord($__astroCompiler_M[$t2]);
C8874::f8874($l0, $l2, ($l1) ? 1206429 : 1204329, ($l1) ? 3 : 6);
return;
} while (false);
$t3 = $l2 + 228; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l1 = ord($__astroCompiler_M[$t3]);
C8874::f8874($l0, $l2, ($l1) ? 1206436 : 1206432, ($l1) ? 3 : 4);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
