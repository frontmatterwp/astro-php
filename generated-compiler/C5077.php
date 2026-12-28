<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5077 {
public static function f5077($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l2 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (unpack('V', $__astroCompiler_M, $t3)[1]); if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C5110::f5110(unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1], ((((unpack('V', $__astroCompiler_M, $t4)[1]) + (__mul32(((0 - $l1) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF);
return $t5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
