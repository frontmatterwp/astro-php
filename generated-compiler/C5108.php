<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5108 {
public static function f5108($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]); if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C5109::f5109(unpack('V', $__astroCompiler_M, $t1)[1], ((((unpack('V', $__astroCompiler_M, $t3)[1]) + (__mul32(((0 - $l1) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF);
return $t4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
