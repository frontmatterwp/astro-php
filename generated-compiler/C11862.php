<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11862 {
public static function f11862($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = C11849::f11849(unpack('V', $__astroCompiler_M, $t0)[1], ((unpack('V', $__astroCompiler_M, $t1)[1]) + 4294967295) & 0xFFFFFFFF, $l1);
return $t2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
