<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3840 {
public static function f3840($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C3823::f3823(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = C716::f716(unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1], 1114115, 2);
$l0 = $t2;
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return ($l0) ? 82 : 4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
