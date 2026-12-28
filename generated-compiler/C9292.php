<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9292 {
public static function f9292($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (__s32((unpack('V', $__astroCompiler_M, $t0)[1])) > __s32(50));
if ($t1) { break 1; }
C9278::f9278($l0);
C9278::f9278(($l0 + 8) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
