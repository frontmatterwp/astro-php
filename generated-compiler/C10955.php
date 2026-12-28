<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10955 {
public static function f10955($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C10956::f10956(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t0)[1], $l1, $l2);
do {
$t1 = $l3 + 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l2 = ord($__astroCompiler_M[$t1]);
$t2 = ($l2 === 255);
if ($t2) { break 1; }
C9492::f9492($l0);
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l0; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return (int)(($l2 !== 255));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
