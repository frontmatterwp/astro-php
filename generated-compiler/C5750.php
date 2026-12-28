<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5750 {
public static function f5750($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (((unpack('V', $__astroCompiler_M, $t0)[1]) + $l2) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
C3957::f3957($l0, $l2, ord($__astroCompiler_M[$t1]), (($l1 & 0xFFFFFFFF)) >> (25 & 31));
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + (__mul32(((0 - $l2) & 0xFFFFFFFF), 48))) & 0xFFFFFFFF;
__copy($__astroCompiler_M, ($l0 + 4294967248) & 0xFFFFFFFF, $l3, 48);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
