<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C864 {
public static function f864($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
C772::f772($l0, ($l1 + 8) & 0xFFFFFFFF);
$l2 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l2, 1083720, 3);
C917::f917($l0, ($l1 + 16) & 0xFFFFFFFF);
C11382::f11382($l2, 1083723, 3);
C917::f917($l0, ($l1 + 24) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
