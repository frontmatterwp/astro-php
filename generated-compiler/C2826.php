<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2826 {
public static function f2826($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = C6161::f6161($l2);
$l5 = $t0;
$t1 = C6157::f6157($l2);
$t2 = C6182::f6182($t1);
$l6 = $t2;
C2825::f2825(($l4 + 24) & 0xFFFFFFFF, $l1, $l6, $l3);
$t3 = $l4 + 28; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l4 + 24; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l2 = ord($__astroCompiler_M[$t4]);
do {
$t5 = ($l5 === 0);
if ($t5) { break 1; }
$t6 = (($l2 & 255) === 255);
if ($t6) { break 1; }
$t7 = $l6; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) === 7);
if ($t8) { break 1; }
$t9 = $l3 + 352; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C2616::f2616(($l4 + 16) & 0xFFFFFFFF, $l6, unpack('V', $__astroCompiler_M, $t9)[1]);
$t10 = $l4 + 16; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = $l4 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C2809::f2809(($l4 + 8) & 0xFFFFFFFF, $l2, $l1, ord($__astroCompiler_M[$t10]), unpack('V', $__astroCompiler_M, $t11)[1], $l3);
$t12 = $l4 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l6 + 4; $t14 = unpack('V', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l6; $t16 = 18; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
$l2 = 255;
$l1 = 0;
} while (false);
$t17 = $l0 + 4; $t18 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l2; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
