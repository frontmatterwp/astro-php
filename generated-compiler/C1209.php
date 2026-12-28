<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1209 {
public static function f1209($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = C11418::f11418($l0);
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = $l2 + 12; $t3 = __mul32((($t0 + (ord($__astroCompiler_M[$t1]))) & 0xFFFFFFFF), 2480367069); if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C2614::f2614(($l2 + 12) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t4)[1], unpack('V', $__astroCompiler_M, $t5)[1]);
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return ($l1 ^ (__rotl32($l1, 15)));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
