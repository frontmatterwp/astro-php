<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11782 {
public static function f11782($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
$l2 = $l1;
do {
$t1 = $l0 + 5; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) === 0);
if ($t2) { break 1; }
$l2 = 1;
do {
$t3 = $l1 & 1;
if ($t3) { break 1; }
do {
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l2 + 10; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = (ord($__astroCompiler_M[$t5])) & 128;
if ($t6) { break 1; }
$t7 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l2 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = (unpack('V', $__astroCompiler_M, $t8)[1]) + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = (__indirect(unpack('V', $__astroCompiler_M, $t9)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t7)[1], 1257957, 2);
$l2 = $t10;
break 2;
} while (false);
$t11 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l2 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = (unpack('V', $__astroCompiler_M, $t12)[1]) + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = (__indirect(unpack('V', $__astroCompiler_M, $t13)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t11)[1], 1257867, 1);
$l2 = $t14;
} while (false);
$t15 = $l0 + 4; $t16 = $l2; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
} while (false);
return $l2 & 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
