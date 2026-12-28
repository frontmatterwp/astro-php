<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3896 {
public static function f3896($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$t0 = C3771::f3771(1123527, 4, 1123531, 57);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = C6877::f6877($t0, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
$t4 = C4635::f4635($t3, $l1, $l2);
return $t4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
