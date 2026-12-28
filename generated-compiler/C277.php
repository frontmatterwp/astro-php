<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C277 {
public static function f277($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (__s32((unpack('V', $__astroCompiler_M, $t0)[1])) < __s32(0));
if ($t1) { break 1; }
C20::f20(($l0 + 20) & 0xFFFFFFFF);
} while (false);
C140::f140($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
