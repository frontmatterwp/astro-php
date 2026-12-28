<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5355 {
public static function f5355($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
C5375::f5375($l0, $l1);
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
$l3 = ((unpack('V', $__astroCompiler_M, $t1)[1]) + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t3 = 0 + 1148448; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('P', $__astroCompiler_M, $t3)[1];
$t4 = 0 + 1148440; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('P', $__astroCompiler_M, $t4)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = $l3 + 8; $t6 = $l4; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l3; $t8 = $l5; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t9 = $l1;
if ($t9) { continue 1; }
break;
}
$t10 = $l0 + 8; $t11 = $l2; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
