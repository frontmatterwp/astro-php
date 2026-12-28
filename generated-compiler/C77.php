<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C77 {
public static function f77($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C235::f235(($l3 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l3 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l2 + 224; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C237::f237($l0, $l1, ($l1 + (__mul32((unpack('V', $__astroCompiler_M, $t1)[1]), 20))) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t2)[1], 0);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
