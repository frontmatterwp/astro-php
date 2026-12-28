<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9611 {
public static function f9611($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l1 = 4;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (__s32((unpack('V', $__astroCompiler_M, $t0)[1])) < __s32(2147483650));
if ($t1) { break 1; }
C7461::f7461($l0);
$l1 = 12;
} while (false);
C7461::f7461(($l0 + $l1) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
