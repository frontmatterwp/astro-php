<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C918 {
public static function f918($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
C772::f772($l0, ($l1 + 8) & 0xFFFFFFFF);
$l2 = ($l0 + 144) & 0xFFFFFFFF;
$t2 = $l1 + 28; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = (((ord($__astroCompiler_M[$t2])) << (2 & 31)) & 0xFFFFFFFF) + 1094332; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C11382::f11382($l2, unpack('V', $__astroCompiler_M, $t3)[1], 4);
do {
$t4 = $l1 + 16; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) !== 24);
if ($t5) { break 1; }
C11382::f11382($l2, 1083705, 1);
$t6 = $l1 + 20; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C917::f917($l0, ((unpack('V', $__astroCompiler_M, $t6)[1]) + 8) & 0xFFFFFFFF);
C11382::f11382($l2, 1080236, 1);
return;
} while (false);
C917::f917($l0, ($l1 + 16) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
