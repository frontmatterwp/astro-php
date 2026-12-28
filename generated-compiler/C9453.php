<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9453 {
public static function f9453($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ((__s32($l1) > __s32(48))) ? (($l1 + 4294967247) & 0xFFFFFFFF) : 9;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 3; } elseif ($t1 === 5) { break 3; } elseif ($t1 === 6) { break 3; } elseif ($t1 === 7) { break 3; } elseif ($t1 === 8) { break 3; } elseif ($t1 === 9) { break 4; } else { break 1; }
} while (false);
C7468::f7468(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C9478::f9478(($l0 + 4) & 0xFFFFFFFF);
} while (false);
return;
} while (false);
C8883::f8883(($l0 + 24) & 0xFFFFFFFF);
C9478::f9478($l0);
C9478::f9478(($l0 + 8) & 0xFFFFFFFF);
C9478::f9478(($l0 + 16) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
