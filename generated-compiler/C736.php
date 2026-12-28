<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C736 {
public static function f736($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = C11418::f11418($l0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = __mul32((($t0 + (unpack('V', $__astroCompiler_M, $t1)[1])) & 0xFFFFFFFF), 2480367069);
return ((__rotl32($l1, 15)) ^ $l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
