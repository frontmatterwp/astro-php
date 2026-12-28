<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9208 {
public static function f9208($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C9250::f9250(($l2 + 4) & 0xFFFFFFFF, $l0, $l1);
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return (((((($l0 < 1023)) ? $l0 : 1023) << (10 & 31)) & 0xFFFFFFFF) | ((((($l1 < 1023)) ? $l1 : 1023) << (20 & 31)) & 0xFFFFFFFF)) | ((($l3 < 1023)) ? $l3 : 1023);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
