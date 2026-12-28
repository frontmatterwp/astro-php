<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2757 {
public static function f2757($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = C3444::f3444(($l1 + 224) & 0xFFFFFFFF, $l0, 17);
$l3 = $t0;
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 352; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
C1137::f1137(($l2 + 16) & 0xFFFFFFFF, $l0, $l1);
C1439::f1439(($l2 + 16) & 0xFFFFFFFF, $l4, ($l4 + (($l0 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l2);
C2758::f2758(($l2 + 8) & 0xFFFFFFFF, $l1, ($l2 + 16) & 0xFFFFFFFF, $l3);
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l0 = unpack('V', $__astroCompiler_M, $t4)[1];
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
