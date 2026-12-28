<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11838 {
public static function f11838($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 2 > $__astroCompiler_N) __oob($t0);
$l3 = (ord($__astroCompiler_M[$t0]) | (ord($__astroCompiler_M[$t0 + 1]) << 8));
$l0 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t1 = ((($l3 & 15) + 1280098) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = (((((($l2 + 12) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 3) & 0xFFFFFFFF); $t3 = ord($__astroCompiler_M[$t1]); if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 >> (4 & 31)) & 4095;
$t4 = $l3;
if ($t4) { continue 1; }
break;
}
$t5 = C11790::f11790($l1, 1, 1280096, 2, ((((($l2 + 12) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, (0 - $l0) & 0xFFFFFFFF);
$l0 = $t5;
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
