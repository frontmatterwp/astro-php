<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8735 {
public static function f8735($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C4691::f4691($l2, ($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t0)[1]);
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l2 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = C7378::f7378($l1, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
