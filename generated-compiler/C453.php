<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C453 {
public static function f453($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 40; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l2 = (ord($__astroCompiler_M[$t0])) | (ord($__astroCompiler_M[$t1]));
$t2 = $l0; $t3 = $l2; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
do {
$t4 = $l2 & 1;
if ($t4) { break 1; }
C452::f452($l0, ($l1 + 8) & 0xFFFFFFFF);
C331::f331($l0, ($l1 + 16) & 0xFFFFFFFF);
C451::f451($l0, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
