<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C950 {
public static function f950($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$l2 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = ((((($l3 > 29)) ? (($l3 + 4294967266) & 0xFFFFFFFF) : 26) & 255) + 4294967284) & 0xFFFFFFFF;
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 8; } elseif ($t1 === 2) { break 8; } elseif ($t1 === 3) { break 8; } elseif ($t1 === 4) { break 8; } elseif ($t1 === 5) { break 8; } elseif ($t1 === 6) { break 1; } elseif ($t1 === 7) { break 2; } elseif ($t1 === 8) { break 8; } elseif ($t1 === 9) { break 7; } elseif ($t1 === 10) { break 4; } elseif ($t1 === 11) { break 4; } elseif ($t1 === 12) { break 3; } elseif ($t1 === 13) { break 4; } else { break 8; }
} while (false);
$l2 = 0;
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ((((__s32($l3) < __s32(0))) ? ($l3 ^ 2147483648) : 58) + 4294967241) & 0xFFFFFFFF;
if ($t3 === 0) { break 4; } elseif ($t3 === 1) { break 7; } elseif ($t3 === 2) { break 7; } elseif ($t3 === 3) { break 5; } else { break 7; }
} while (false);
$t4 = C668::f668(($l0 + 4) & 0xFFFFFFFF);
$l2 = $t4;
break 6;
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l2 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l1 + 8; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l1 + 12; $t10 = ($l2 + (__mul32((unpack('V', $__astroCompiler_M, $t8)[1]), 20))) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = C667::f667(($l1 + 8) & 0xFFFFFFFF);
$l2 = $t11;
break 5;
} while (false);
$t12 = $l0 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l2 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l1 + 8; $t14 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l1 + 12; $t17 = ($l2 + (__mul32((unpack('V', $__astroCompiler_M, $t15)[1]), 20))) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = C667::f667(($l1 + 8) & 0xFFFFFFFF);
$l2 = $t18;
break 4;
} while (false);
$l2 = 1;
break 3;
} while (false);
C244::f244($l1, ($l0 + 16) & 0xFFFFFFFF);
$t19 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = C686::f686(unpack('V', $__astroCompiler_M, $t19)[1], unpack('V', $__astroCompiler_M, $t20)[1]);
$l2 = $t21;
break 2;
} while (false);
$t22 = $l0 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = ((unpack('V', $__astroCompiler_M, $t22)[1]) === 4294967295);
if ($t23) { break 1; }
$t24 = C668::f668(($l0 + 4) & 0xFFFFFFFF);
$l2 = $t24;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
