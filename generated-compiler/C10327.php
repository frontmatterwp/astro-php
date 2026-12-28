<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10327 {
public static function f10327($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ((((__s32($l3) > __s32(15))) ? $l3 : 15) + 4294967281) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } else { break 1; }
} while (false);
$t2 = $l0; $t3 = 4294967294; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
break 3;
} while (false);
do {
$t4 = ($l3 !== 15);
if ($t4) { break 1; }
C10755::f10755(($l2 + 116) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
$t5 = $l1 + 60; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l3 = ord($__astroCompiler_M[$t5]);
C10756::f10756(((($l2 + 12) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t6 = $l2 + 124; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l2 + 68; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 116; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l2 + 60; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l2 + 12; $t13 = 15; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2 + 72; $t15 = __shru64(4328719360, ((($l3 << (3 & 31)) & 0xFFFFFFFF))); if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
__copy($__astroCompiler_M, $l0, ($l2 + 12) & 0xFFFFFFFF, 104);
break 3;
} while (false);
$t16 = $l0; $t17 = 4294967294; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 2;
} while (false);
$t18 = $l1 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C10523::f10523($l0, unpack('V', $__astroCompiler_M, $t18)[1]);
} while (false);
$__astroCompiler_G0 = ($l2 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
