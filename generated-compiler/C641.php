<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C641 {
public static function f641($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C630::f630(($l2 + 4) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t3)[1]) + 8) & 0xFFFFFFFF);
$l3 = 0;
do {
$t4 = C631::f631(($l2 + 4) & 0xFFFFFFFF, 1084248);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = $l0 + 450; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = (ord($__astroCompiler_M[$t6])) & 1;
if ($t7) { break 1; }
$t8 = $l0 + 451; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = (ord($__astroCompiler_M[$t8])) & 1;
if ($t9) { break 1; }
$t10 = C882::f882($l1);
$l3 = $t10;
} while (false);
C140::f140(($l2 + 4) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
