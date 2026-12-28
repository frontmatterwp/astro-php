<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9405 {
public static function f9405($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = __s8_32(ord($__astroCompiler_M[$t0]));
$t1 = ((((__s32($l1) > __s32(6))) ? $l1 : 6) + 4294967290) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } else { break 3; }
} while (false);
C7468::f7468(($l0 + 12) & 0xFFFFFFFF);
C9294::f9294($l0);
return;
} while (false);
C8883::f8883(($l0 + 4) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
