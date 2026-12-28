<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10148 {
public static function f10148($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
$t1 = (($l1 << (2 & 31)) & 0xFFFFFFFF) + 1220272; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l1 + 1220232; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
C8874::f8874($l0, $l2, unpack('V', $__astroCompiler_M, $t1)[1], ord($__astroCompiler_M[$t2]));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
