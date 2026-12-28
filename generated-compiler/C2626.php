<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2626 {
public static function f2626($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 0;
do {
$l4 = ($l1 + 224) & 0xFFFFFFFF;
$t0 = C1091::f1091($l0);
$t1 = C1092::f1092($l4, $t0);
$l1 = $t1;
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l0 === 0);
if ($t3) { break 1; }
$l3 = 1;
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = (ord($__astroCompiler_M[$t4])) & 4;
if ($t5) { break 1; }
$l3 = 0;
$t6 = C2567::f2567($l4, $l0);
$t7 = (($t6 & 65536) === 0);
if ($t7) { break 1; }
C2857::f2857(($l2 + 8) & 0xFFFFFFFF, $l4, $l0);
$t8 = $l2 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = ((unpack('V', $__astroCompiler_M, $t8)[1]) << (4 & 31)) & 0xFFFFFFFF;
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l0 = unpack('V', $__astroCompiler_M, $t9)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = (int)(($l1 === 0));
$t10 = ($l1 === 0);
if ($t10) { break 2; }
$l1 = ($l1 + 4294967280) & 0xFFFFFFFF;
$t11 = $l0 + 14; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l4 = ord($__astroCompiler_M[$t11]);
$l0 = ($l0 + 16) & 0xFFFFFFFF;
$t12 = $l4 & 1;
if ($t12) { continue 1; }
break;
}
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
