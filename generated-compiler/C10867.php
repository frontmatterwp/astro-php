<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10867 {
public static function f10867($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C9761::f9761(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2 & ((int)((__s32($l0) > __s32(4294967295))));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
