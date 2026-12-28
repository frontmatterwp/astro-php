<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8683 {
public static function f8683($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]); if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = C10395::f10395(unpack('V', $__astroCompiler_M, $t1)[1], ((((unpack('V', $__astroCompiler_M, $t2)[1]) + (__mul32(((0 - $l2) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF);
return $t3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
