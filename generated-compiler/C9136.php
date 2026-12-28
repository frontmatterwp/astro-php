<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9136 {
public static function f9136($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
$t2 = ($l0 === $l1);
if ($t2) { break 1; }
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = ((unpack('V', $__astroCompiler_M, $t3)[1]) + (($l4 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = (($l1 - $l0) & 0xFFFFFFFF) >> (3 & 31);
$l4 = ($l4 + $l1) & 0xFFFFFFFF;
$t4 = 0 + 1204320; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('P', $__astroCompiler_M, $t4)[1];
$t5 = 0 + 1204312; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('P', $__astroCompiler_M, $t5)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C7491::f7491($l3, 1212628);
$t6 = $l3; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l8 = unpack('P', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 8; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l9 = unpack('P', $__astroCompiler_M, $t7)[1];
$t8 = $l2 + 8; $t9 = $l6; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l2; $t11 = $l7; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = (($l2 + 24) & 0xFFFFFFFF); $t13 = $l9; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = (($l2 + 16) & 0xFFFFFFFF); $t15 = $l8; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$l2 = ($l2 + 32) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t16 = $l1;
if ($t16) { continue 1; }
break;
}
} while (false);
$t17 = $l5; $t18 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
