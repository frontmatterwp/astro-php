<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C942 {
public static function f942($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = (($l0 + $l1) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = (__s32((__s8_32(ord($__astroCompiler_M[$t1])))) < __s32(0));
if ($t2) { break 1; }
$t3 = $l0; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l1 = (((__ctz64(((unpack('P', $__astroCompiler_M, $t3)[1]) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
