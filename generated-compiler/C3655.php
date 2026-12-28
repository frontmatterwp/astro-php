<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3655 {
public static function f3655($l0) {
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
C3656::f3656($l0);
do {
do {
$t1 = $l0 + 312; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 553; $t4 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255);
C3614::f3614($l0, $l1);
break 2;
} while (false);
C3642::f3642($l1);
} while (false);
$__astroCompiler_G0 = ($l1 + 80) & 0xFFFFFFFF;
return (int)(($l3 === 0));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
