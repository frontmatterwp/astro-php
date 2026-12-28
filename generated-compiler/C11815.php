<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11815 {
public static function f11815($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('P', $__astroCompiler_M, $t1)[1];
$l0 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ((($l4 & 0xFFFFFFFF)) & 15) + 1257632; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = (((($l2 + $l0) & 0xFFFFFFFF) + 31) & 0xFFFFFFFF); $t4 = ord($__astroCompiler_M[$t2]); if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l4 = (__shru64($l4, 4)) | ($l3 << (60 & 63));
$l3 = __shru64($l3, 4);
$t5 = (($l4 | $l3) !== 0);
if ($t5) { continue 1; }
break;
}
$t6 = C11790::f11790($l1, 1, 1280096, 2, ((($l2 + $l0) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF, (0 - $l0) & 0xFFFFFFFF);
$l0 = $t6;
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
