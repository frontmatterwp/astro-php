<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6920 {
public static function f6920($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C7009::f7009(($l2 + 8) & 0xFFFFFFFF, $l0, 0);
do {
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = (unpack('V', $__astroCompiler_M, $t0)[1]) & ((int)(((unpack('V', $__astroCompiler_M, $t1)[1]) === $l1)));
$t2 = ($l1 !== 1);
if ($t2) { break 1; }
C6938::f6938($l0);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
