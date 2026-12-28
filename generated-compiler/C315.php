<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C315 {
public static function f315($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 1;
$t3 = $l1; $t4 = ($l2 + 1) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l4 = ord($__astroCompiler_M[$t5]);
$t6 = (__s32((__s8_32($l4 & 255))) > __s32(4294967295));
if ($t6) { break 1; }
$t7 = $l1; $t8 = ($l2 + 2) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 1; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l5 = (ord($__astroCompiler_M[$t9])) & 63;
$l6 = $l4 & 31;
do {
$t10 = ($l4 > 223);
if ($t10) { break 1; }
$l4 = (($l6 << (6 & 31)) & 0xFFFFFFFF) | $l5;
break 2;
} while (false);
$t11 = $l1; $t12 = ($l2 + 3) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 2; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l5 = (($l5 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroCompiler_M[$t13])) & 63);
do {
$t14 = ($l4 >= 240);
if ($t14) { break 1; }
$l4 = $l5 | (($l6 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$t15 = $l1; $t16 = ($l2 + 4) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 3; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l4 = ((($l5 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroCompiler_M[$t17])) & 63)) | ((($l6 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$t18 = $l0 + 4; $t19 = $l4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0; $t21 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
