<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5715 {
public static function f5715($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l2 = $l2 + (1.0);
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = $l2 * ((float)(unpack('V', $__astroCompiler_M, $t0)[1]));
$l4 = (int)(($l3 != $l3));
do {
do {
$l3 = __fmin((__fmax($l3, (0.0))), (4294967295.0));
$t1 = ((((int)(($l3 < (4294967296.0)))) & ((int)(($l3 >= (0.0))))) === 0);
if ($t1) { break 1; }
$l5 = __trunc_u32($l3);
break 2;
} while (false);
$l5 = 0;
} while (false);
$t2 = $l1 + 4; $t3 = ($l4) ? 0 : $l5; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = $l2 * ((float)(unpack('V', $__astroCompiler_M, $t4)[1]));
$l4 = (int)(($l3 != $l3));
do {
do {
$l3 = __fmin((__fmax($l3, (0.0))), (4294967295.0));
$t5 = ((((int)(($l3 < (4294967296.0)))) & ((int)(($l3 >= (0.0))))) === 0);
if ($t5) { break 1; }
$l5 = __trunc_u32($l3);
break 2;
} while (false);
$l5 = 0;
} while (false);
$t6 = $l1 + 8; $t7 = ($l4) ? 0 : $l5; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l2 = $l2 * ((float)(unpack('V', $__astroCompiler_M, $t8)[1]));
$l4 = (int)(($l2 != $l2));
do {
do {
$l2 = __fmin((__fmax($l2, (0.0))), (4294967295.0));
$t9 = ((((int)(($l2 < (4294967296.0)))) & ((int)(($l2 >= (0.0))))) === 0);
if ($t9) { break 1; }
$l5 = __trunc_u32($l2);
break 2;
} while (false);
$l5 = 0;
} while (false);
$t10 = $l1 + 12; $t11 = ($l4) ? 0 : $l5; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l0; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l1 + 8; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 8; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
