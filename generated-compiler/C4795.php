<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4795 {
public static function f4795($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
$t0 = $l3 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
C5931::f5931($l3, ($l0 + 24) & 0xFFFFFFFF);
$t2 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l3 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
C4796::f4796($l2, $l5, $l4, unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1], ord($__astroCompiler_M[$t4]));
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
