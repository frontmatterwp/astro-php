<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2638 {
public static function f2638($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]); if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = (unpack('V', $__astroCompiler_M, $t1)[1]); if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (unpack('V', $__astroCompiler_M, $t3)[1]); if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = (((((unpack('V', $__astroCompiler_M, $t4)[1]) + (__mul32(((0 - $l1) & 0xFFFFFFFF), 20))) & 0xFFFFFFFF) + 4294967276) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
return (int)(((ord($__astroCompiler_M[$t2])) === (ord($__astroCompiler_M[$t5]))));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
