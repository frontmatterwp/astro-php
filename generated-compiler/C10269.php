<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10269 {
public static function f10269($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = (($l3 > 2147483649)) ? (($l3 + 2147483646) & 0xFFFFFFFF) : 2;
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l4 === ((($l5 > 2147483649)) ? (($l5 + 2147483646) & 0xFFFFFFFF) : 2));
if ($t2) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 1;
do {
do {
$t3 = $l4;
if ($t3 === 0) { break 3; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 1; } else { break 3; }
} while (false);
$l6 = 0;
$l3 = ((__s32($l3) < __s32(0))) ? ($l3 ^ 2147483648) : 2;
$t4 = ($l3 !== (((__s32($l5) < __s32(0))) ? ($l5 ^ 2147483648) : 2));
if ($t4) { break 2; }
do {
do {
do {
$t5 = $l3;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } else { break 1; }
} while (false);
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l6 = (int)(((ord($__astroCompiler_M[$t6])) === (ord($__astroCompiler_M[$t7]))));
break 4;
} while (false);
$t8 = C7497::f7497(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$l6 = $t8;
break 3;
} while (false);
$t9 = $l0 + 12; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = $l1 + 12; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t9])) !== (ord($__astroCompiler_M[$t10])));
if ($t11) { break 2; }
$t12 = $l0 + 8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l3 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l1 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ($l3 !== (unpack('V', $__astroCompiler_M, $t13)[1]));
if ($t14) { break 2; }
$t15 = $l0 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = C11130::f11130(unpack('V', $__astroCompiler_M, $t15)[1], unpack('V', $__astroCompiler_M, $t16)[1], $l3);
$l6 = $t17;
break 2;
} while (false);
$t18 = $l2 + 8; $t19 = ($l0 + 4) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l2 + 12; $t21 = ($l1 + 4) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = C11016::f11016(($l2 + 8) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF);
$l6 = $t22;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l6;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
