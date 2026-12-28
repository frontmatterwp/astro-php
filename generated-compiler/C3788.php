<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3788 {
public static function f3788($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 48; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C7109::f7109(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t0)[1]) - (unpack('V', $__astroCompiler_M, $t1)[1])) & 0xFFFFFFFF);
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ($l0 + 152) & 0xFFFFFFFF;
$l0 = ord($__astroCompiler_M[$t4]);
$t6 = $l0;
$l0 = (int)(($l0 === 125));
$t7 = C3789::f3789(unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1], $t6, ($l0) ? 1114540 : 1114546, ($l0) ? 6 : 2);
C3573::f3573($t5, $t7);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
