<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4421 {
public static function f4421($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$l2 = 1;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = C4126::f4126($l3);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = (($l3 & 254) === 162);
if ($t3) { break 1; }
do {
$l3 = $l3 & 255;
$t4 = ($l3 > 31);
if ($t4) { break 1; }
$t5 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 2822767104;
if ($t5) { break 2; }
$t6 = ($l3 !== 24);
if ($t6) { break 1; }
C3985::f3985($l1, $l0);
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l3 = (((ord($__astroCompiler_M[$t7])) + 4294967195) & 0xFFFFFFFF) & 255;
$l2 = ((int)(($l3 < 10))) & (577 >> ($l3 & 31));
break 2;
} while (false);
$t8 = ((($l3 + 4294967188) & 0xFFFFFFFF) < 3);
if ($t8) { break 1; }
$t9 = ((($l3 + 4294967155) & 0xFFFFFFFF) <= 1);
if ($t9) { break 1; }
$l2 = 0;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
