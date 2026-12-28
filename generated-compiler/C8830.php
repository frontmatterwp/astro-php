<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8830 {
public static function f8830($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = (($l3 > 2147483649)) ? (($l3 + 2147483646) & 0xFFFFFFFF) : 2;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
C8874::f8874($l0, $l2, 1204436, 4);
return;
} while (false);
C10303::f10303($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
return;
} while (false);
C10167::f10167($l0, $l1, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
