<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2615 {
public static function f2615($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = C11418::f11418($l0);
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l1 = __mul32((($t0 + (ord($__astroCompiler_M[$t1]))) & 0xFFFFFFFF), 2480367069);
return ((__rotl32($l1, 15)) ^ $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
