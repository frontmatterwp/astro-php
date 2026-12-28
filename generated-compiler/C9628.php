<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9628 {
public static function f9628($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ((__s32($l1) > __s32(2))) ? (($l1 + 4294967293) & 0xFFFFFFFF) : 1;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } else { break 1; }
} while (false);
C7468::f7468(($l0 + 4) & 0xFFFFFFFF);
} while (false);
return;
} while (false);
C9471::f9471($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
