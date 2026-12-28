<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3969 {
public static function f3969($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0 + 304; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 288; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('P', $__astroCompiler_M, $t1)[1];
C3999::f3999(($l1 + 8) & 0xFFFFFFFF, $l0);
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
C4006::f4006($l0);
$t4 = $l0 + 544; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l0 = ($l6 & 0xFFFFFFFF);
$l5 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
$t5 = C3666::f3666(unpack('V', $__astroCompiler_M, $t4)[1], $l0, $l5, $l4, $l3, ($l2 + $l0) & 0xFFFFFFFF, ($l5 - $l0) & 0xFFFFFFFF);
$l0 = $t5;
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
