<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4137 {
public static function f4137($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = C4138::f4138($l3, 0, 0);
$t2 = $t1;
if ($t2) { break 1; }
C3524::f3524($l0, $l1);
break 2;
} while (false);
$l4 = ($l2 + 20) & 0xFFFFFFFF;
$t3 = $l1 + 553; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l5 = ord($__astroCompiler_M[$t3]);
do {
$t4 = (($l3 & 255) !== 5);
if ($t4) { break 1; }
$t5 = $l5 & 4;
if ($t5) { break 1; }
$t6 = $l1 + 284; $t7 = 1; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
} while (false);
C4053::f4053($l1, $l3, $l5);
C4081::f4081(($l2 + 12) & 0xFFFFFFFF, $l1, 4);
$t8 = $l0 + 20; $t9 = 4294967295; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l2 + 12; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l4; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l4 + 8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 16; $t18 = unpack('V', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
