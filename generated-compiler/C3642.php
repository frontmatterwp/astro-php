<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3642 {
public static function f3642($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (__s32((unpack('V', $__astroCompiler_M, $t0)[1])) < __s32(2147483650));
if ($t1) { break 1; }
C3763::f3763(($l0 + 16) & 0xFFFFFFFF);
} while (false);
C3760::f3760(($l0 + 64) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
