<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4116 {
public static function f4116($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = ($l2 !== 22);
if ($t1) { break 1; }
$l0 = 1;
break 2;
} while (false);
do {
$t2 = ($l2 !== 39);
if ($t2) { break 1; }
C3985::f3985($l1, $l0);
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('P', $__astroCompiler_M, $t3)[1];
$l0 = ((int)((((($l3 & 0xFFFFFFFF)) & 255) === 22))) & ((int)((($l3 & 256) === 0)));
break 2;
} while (false);
$l0 = 0;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
