<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5706 {
public static function f5706($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = C5760::f5760(($l0 + 12) & 0xFFFFFFFF, $l1);
$t1 = $t0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
return unpack('V', $__astroCompiler_M, $t1)[1];
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
