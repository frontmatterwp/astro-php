<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C795 {
public static function f795($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 832) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 16);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
C4846::f4846(($l2 + 24) & 0xFFFFFFFF);
C4971::f4971($l1, ($l2 + 24) & 0xFFFFFFFF, 4);
__copy($__astroCompiler_M, ($l2 + 428) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, 404);
C4843::f4843(($l2 + 12) & 0xFFFFFFFF, ($l2 + 428) & 0xFFFFFFFF);
$t3 = $l2 + 16; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l2 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C11382::f11382(($l0 + 144) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1]);
C20::f20(($l2 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
C6306::f6306($l2, $l1);
$t5 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l2 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C788::f788($l0, unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1]);
} while (false);
$__astroCompiler_G0 = ($l2 + 832) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
