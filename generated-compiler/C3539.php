<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3539 {
public static function f3539($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C3536::f3536($l0, $l1);
$t0 = $l0 + 544; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C3516::f3516(unpack('V', $__astroCompiler_M, $t0)[1]);
return $t1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
