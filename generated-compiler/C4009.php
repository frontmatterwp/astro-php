<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4009 {
public static function f4009($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$l2 = 0;
do {
$t0 = $l0 + 312; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1) { break 1; }
$l2 = 1;
do {
do {
do {
$t2 = $l0 + 296; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l3 = ord($__astroCompiler_M[$t2]);
$t3 = ($l3 + 4294967159) & 0xFFFFFFFF;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 3; } else { break 2; }
} while (false);
C4010::f4010($l1, $l0, 2);
$t4 = $l1; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('P', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 296; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l0 + 288; $t9 = $l4; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
break 3;
} while (false);
$t10 = ($l3 === 130);
if ($t10) { break 2; }
$l2 = 0;
break 2;
} while (false);
C4010::f4010($l1, $l0, 3);
$t11 = $l1; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('P', $__astroCompiler_M, $t11)[1];
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 296; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l0 + 288; $t16 = $l4; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
