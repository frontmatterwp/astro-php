<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3643 {
public static function f3643($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C3640::f3640($l1, $l0);
$t0 = $l0 + 553; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = C3644::f3644($l0);
$l3 = $t1;
do {
do {
$t2 = $l0 + 312; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 0);
if ($t3) { break 1; }
$t4 = $l0 + 553; $t5 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
C3614::f3614($l0, $l1);
$l3 = 0;
break 2;
} while (false);
C3642::f3642($l1);
} while (false);
$__astroCompiler_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
