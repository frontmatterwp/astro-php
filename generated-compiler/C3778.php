<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3778 {
public static function f3778($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 48; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C7109::f7109(($l1 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t0)[1]) - (unpack('V', $__astroCompiler_M, $t1)[1])) & 0xFFFFFFFF);
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C3779::f3779(unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1]);
C3573::f3573(($l0 + 152) & 0xFFFFFFFF, $t4);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
