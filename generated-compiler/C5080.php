<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5080 {
public static function f5080($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = C5107::f5107(unpack('V', $__astroCompiler_M, $t0)[1], ((((unpack('V', $__astroCompiler_M, $t1)[1]) + (__mul32(((0 - $l2) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF);
return $t2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
