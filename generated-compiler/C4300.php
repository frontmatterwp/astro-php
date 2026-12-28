<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4300 {
public static function f4300($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$l2 = 0;
do {
$t0 = $l0 + 552; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 296; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 72);
if ($t3) { break 1; }
C3985::f3985($l1, $l0);
do {
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l3 = ord($__astroCompiler_M[$t4]);
$t5 = ($l3 === 4);
if ($t5) { break 1; }
$t6 = ($l3 === 109);
if ($t6) { break 1; }
$t7 = ($l3 === 143);
if ($t7) { break 1; }
$t8 = (((($l3 + 4294967257) & 0xFFFFFFFF) & 255) > 40);
if ($t8) { break 2; }
$t9 = ($l3 !== 40);
if ($t9) { break 1; }
$t10 = C3620::f3620($l0);
$t11 = ($t10 === 0);
if ($t11) { break 2; }
} while (false);
C3604::f3604($l0);
$l2 = 1;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
